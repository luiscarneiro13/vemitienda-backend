<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Core\Companies\Models\Company;
use App\Core\Tenancy\TenantContext;
use App\Domain\Catalog\Models\PaymentMethod;
use App\Domain\Catalog\Services\PublicCatalogCache;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\PaymentMethodResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PaymentMethodController extends Controller
{
    /**
     * Listar métodos de pago de la tienda activa.
     */
    public function index(): JsonResponse
    {
        Gate::authorize('viewAny', PaymentMethod::class);

        /** @var Company|null $company */
        $company = app(TenantContext::class)->company();

        $paymentMethods = PaymentMethod::query()
            ->when($company, fn ($q) => $q->where('company_id', $company->id))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json([
            'data' => PaymentMethodResource::collection($paymentMethods),
            'meta' => [
                'types' => PaymentMethod::TYPES,
            ],
        ]);
    }

    /**
     * Crear un nuevo método de pago para la tienda activa.
     */
    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', PaymentMethod::class);

        /** @var Company|null $company */
        $company = app(TenantContext::class)->company();

        $validated = $request->validate([
            'type' => ['required', 'string', Rule::in(array_keys(PaymentMethod::TYPES))],
            'label' => ['required', 'string', 'max:120'],
            'currency' => ['nullable', 'string', 'max:12'],
            'details' => ['nullable', 'array'],
            'instructions' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($company) {
            $validated['company_id'] = $company->id;
        }

        $paymentMethod = PaymentMethod::create($validated);

        if ($company) {
            PublicCatalogCache::bumpCompany((int) $company->id);
        }

        return response()->json([
            'message' => 'Método de pago creado exitosamente.',
            'data' => new PaymentMethodResource($paymentMethod),
        ], 201);
    }

    /**
     * Ver un método de pago específico.
     */
    public function show(PaymentMethod $paymentMethod): JsonResponse
    {
        Gate::authorize('view', $paymentMethod);

        return response()->json([
            'data' => new PaymentMethodResource($paymentMethod),
        ]);
    }

    /**
     * Actualizar un método de pago existente.
     */
    public function update(Request $request, PaymentMethod $paymentMethod): JsonResponse
    {
        Gate::authorize('update', $paymentMethod);

        /** @var Company|null $company */
        $company = app(TenantContext::class)->company();

        $validated = $request->validate([
            'type' => ['sometimes', 'required', 'string', Rule::in(array_keys(PaymentMethod::TYPES))],
            'label' => ['sometimes', 'required', 'string', 'max:120'],
            'currency' => ['sometimes', 'nullable', 'string', 'max:12'],
            'details' => ['sometimes', 'nullable', 'array'],
            'instructions' => ['sometimes', 'nullable', 'string', 'max:500'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $paymentMethod->update($validated);

        PublicCatalogCache::bumpCompany((int) ($company?->id ?? $paymentMethod->company_id));

        return response()->json([
            'message' => 'Método de pago actualizado exitosamente.',
            'data' => new PaymentMethodResource($paymentMethod->fresh()),
        ]);
    }

    /**
     * Activar o desactivar rápidamente un método de pago.
     */
    public function toggleActive(Request $request, PaymentMethod $paymentMethod): JsonResponse
    {
        Gate::authorize('update', $paymentMethod);

        $validated = $request->validate([
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $newStatus = array_key_exists('is_active', $validated)
            ? (bool) $validated['is_active']
            : ! $paymentMethod->is_active;

        $paymentMethod->update(['is_active' => $newStatus]);

        PublicCatalogCache::bumpCompany((int) $paymentMethod->company_id);

        return response()->json([
            'message' => 'Estado del método de pago actualizado.',
            'data' => new PaymentMethodResource($paymentMethod->fresh()),
        ]);
    }

    /**
     * Reordenar los métodos de pago de la tienda activa.
     */
    public function reorder(Request $request): JsonResponse
    {
        Gate::authorize('reorder', PaymentMethod::class);

        /** @var Company|null $company */
        $company = app(TenantContext::class)->company();

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => [
                'required',
                'integer',
                $company ? Rule::exists('payment_methods', 'id')->where('company_id', $company->id) : 'exists:payment_methods,id',
            ],
            'items.*.sort_order' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($validated): void {
            foreach ($validated['items'] as $item) {
                PaymentMethod::query()
                    ->where('id', $item['id'])
                    ->update(['sort_order' => $item['sort_order']]);
            }
        });

        if ($company) {
            PublicCatalogCache::bumpCompany((int) $company->id);
        }

        return response()->json([
            'message' => 'Métodos de pago reordenados exitosamente.',
        ]);
    }

    /**
     * Eliminar un método de pago.
     */
    public function destroy(PaymentMethod $paymentMethod): JsonResponse
    {
        Gate::authorize('delete', $paymentMethod);

        $companyId = (int) $paymentMethod->company_id;

        $paymentMethod->delete();

        PublicCatalogCache::bumpCompany($companyId);

        return response()->json([
            'message' => 'Método de pago eliminado exitosamente.',
        ]);
    }
}
