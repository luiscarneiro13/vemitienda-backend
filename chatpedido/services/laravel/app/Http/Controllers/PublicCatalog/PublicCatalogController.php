<?php

namespace App\Http\Controllers\PublicCatalog;

use App\Core\Branches\Models\Branch;
use App\Core\Companies\Models\Company;
use App\Domain\Catalog\Models\CatalogEvent;
use App\Domain\Catalog\Services\CatalogResolver;
use App\Domain\Catalog\Services\PublicCatalogCache;
use App\Domain\Catalog\Services\PublicCatalogPresenter;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicCatalogController extends Controller
{
    public function show(string $companySlug, string $branchUuid, CatalogResolver $resolver, PublicCatalogPresenter $presenter, Request $request): Response
    {
        $dirVersion = PublicCatalogCache::directoryVersion();
        $context = Cache::remember(
            "public_catalog:route:{$companySlug}:{$branchUuid}:v{$dirVersion}",
            now()->addMinutes(15),
            function () use ($companySlug, $branchUuid, $resolver): ?array {
                $company = Company::query()
                    ->where('slug', $companySlug)
                    ->where('is_active', true)
                    ->where('status', 'active')
                    ->first();

                $branch = $company
                    ? Branch::withoutTenancy()
                        ->with('cityRecord:id,name')
                        ->where('company_id', $company->id)
                        ->where('uuid', $branchUuid)
                        ->first()
                    : null;

                $catalog = ($branch && $branch->isPubliclyAvailable()) ? $resolver->forBranch($branch) : null;

                if (! $company || ! $branch || ! $catalog) {
                    return null;
                }

                return [$company, $branch, $catalog];
            }
        );

        if (! $context) {
            return $this->unavailable();
        }

        [$company, $branch, $catalog] = $context;

        $sessionKey = "catalog_viewed_{$branch->id}";
        $ipHash = hash('sha256', $request->ip() ?? '');
        $userAgent = substr($request->userAgent() ?? '', 0, 500);

        if (! session()->has($sessionKey)) {
            session()->put($sessionKey, now()->timestamp);
            $recordView = static function () use ($company, $branch, $catalog, $ipHash, $userAgent): void {
                CatalogEvent::create([
                    'company_id' => $company->id,
                    'branch_id' => $branch->id,
                    'catalog_id' => $catalog->id,
                    'event_type' => 'view',
                    'ip_hash' => $ipHash,
                    'user_agent' => $userAgent,
                    'created_at' => now(),
                ]);
            };

            if (app()->environment('testing')) {
                $recordView();
            } else {
                defer($recordView);
            }
        }

        return response()
            ->view('public-catalog.show', ['payload' => $presenter->present($company, $branch, $catalog)])
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function trackOrder(string $companySlug, string $branchUuid, Request $request): JsonResponse
    {
        $company = Company::query()
            ->where('slug', $companySlug)
            ->where('is_active', true)
            ->where('status', 'active')
            ->first();

        $branch = $company
            ? Branch::withoutTenancy()
                ->where('company_id', $company->id)
                ->where('uuid', $branchUuid)
                ->first()
            : null;

        if (! $branch || ! $branch->isPubliclyAvailable()) {
            return response()->json(['error' => 'not_found'], 404);
        }

        $validated = $request->validate([
            'total_cents' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'items_count' => ['nullable', 'integer', 'min:0', 'max:1000'],
        ]);

        $catalog = $company->defaultCatalog;

        CatalogEvent::create([
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'catalog_id' => $catalog?->id,
            'event_type' => 'order_sent',
            'total_cents' => (int) ($validated['total_cents'] ?? 0),
            'items_count' => (int) ($validated['items_count'] ?? 0),
            'ip_hash' => hash('sha256', $request->ip() ?? ''),
            'user_agent' => substr($request->userAgent() ?? '', 0, 500),
            'created_at' => now(),
        ]);

        return response()->json(['status' => 'ok']);
    }

    public function ogLogo(string $companySlug): BinaryFileResponse|RedirectResponse
    {
        $company = Company::query()
            ->where('slug', $companySlug)
            ->where('is_active', true)
            ->where('status', 'active')
            ->first();

        if (! $company || blank($company->logo)) {
            abort(404);
        }

        if (filter_var($company->logo, FILTER_VALIDATE_URL)) {
            if (parse_url($company->logo, PHP_URL_SCHEME) === 'https') {
                return redirect()->away($company->logo);
            }

            abort(404);
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($company->logo)) {
            abort(404);
        }

        $hash = substr(md5($company->logo.'|'.$disk->lastModified($company->logo)), 0, 12);
        $cachePath = "og-logos/{$company->slug}-{$hash}.jpg";

        if (! $disk->exists($cachePath)) {
            $bytes = $disk->get($company->logo);
            if ($bytes === null || $bytes === '') {
                abort(404);
            }

            $src = @imagecreatefromstring($bytes);
            if ($src === false) {
                abort(404);
            }

            $srcW = imagesx($src);
            $srcH = imagesy($src);
            if ($srcW <= 0 || $srcH <= 0) {
                imagedestroy($src);
                abort(404);
            }

            $size = 512;
            $dst = imagecreatetruecolor($size, $size);
            imagealphablending($dst, true);
            $white = imagecolorallocate($dst, 255, 255, 255);
            imagefilledrectangle($dst, 0, 0, $size, $size, $white);

            $ratio = $srcW / $srcH;

            if ($ratio >= 0.95 && $ratio <= 1.05) {
                $cropSide = min($srcW, $srcH);
                $srcX = (int) floor(($srcW - $cropSide) / 2);
                $srcY = (int) floor(($srcH - $cropSide) / 2);
                imagecopyresampled($dst, $src, 0, 0, $srcX, $srcY, $size, $size, $cropSide, $cropSide);
            } else {
                $padding = 24;
                $maxDim = $size - ($padding * 2);
                $scale = min($maxDim / $srcW, $maxDim / $srcH);
                $dstW = max(1, (int) round($srcW * $scale));
                $dstH = max(1, (int) round($srcH * $scale));
                $dstX = (int) floor(($size - $dstW) / 2);
                $dstY = (int) floor(($size - $dstH) / 2);
                imagecopyresampled($dst, $src, $dstX, $dstY, 0, 0, $dstW, $dstH, $srcW, $srcH);
            }

            ob_start();
            imagejpeg($dst, null, 82);
            $jpg = (string) ob_get_clean();

            if (strlen($jpg) > 250_000) {
                ob_start();
                imagejpeg($dst, null, 68);
                $jpg = (string) ob_get_clean();
            }

            imagedestroy($src);
            imagedestroy($dst);

            if ($jpg === '') {
                abort(500);
            }

            $disk->put($cachePath, $jpg);
        }

        return response()->file($disk->path($cachePath), [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    public function invalid(): Response
    {
        return $this->unavailable();
    }

    private function unavailable(): Response
    {
        return response()
            ->view('public-catalog.unavailable', [], 404)
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
