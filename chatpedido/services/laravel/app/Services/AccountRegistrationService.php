<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Branches\Models\Branch;
use App\Core\Companies\Models\Company;
use App\Domain\Catalog\Models\Catalog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class AccountRegistrationService
{
    public const STORE_PENDING_MESSAGE = 'Tu tienda fue registrada correctamente. Nuestro equipo realizará una verificación manual y aprobación de la cuenta, y te enviaremos un correo electrónico cuando esté activa.';

    /**
     * Registra un usuario normal o una tienda (pendiente de aprobación manual).
     * Por requerimiento actual, no envía correos electrónicos todavía.
     *
     * @param  array<string, mixed>  $data
     * @return array{user: User, company: ?Company, branch: ?Branch, account_type: string, requires_approval: bool, message: string}
     */
    public function register(array $data): array
    {
        $accountType = ($data['account_type'] ?? 'user') === 'store' ? 'store' : 'user';

        return DB::transaction(function () use ($data, $accountType): array {
            $user = User::query()->create([
                'name' => trim((string) $data['name']),
                'email' => Str::lower(trim((string) $data['email'])),
                'password' => Hash::make((string) $data['password']),
            ]);

            if ($accountType === 'user') {
                Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
                $user->assignRole('user');

                return [
                    'user' => $user,
                    'company' => null,
                    'branch' => null,
                    'account_type' => 'user',
                    'requires_approval' => false,
                    'message' => 'Cuenta creada exitosamente.',
                ];
            }

            Role::firstOrCreate(['name' => 'store_owner', 'guard_name' => 'web']);
            $user->assignRole('store_owner');

            $storeName = trim((string) $data['store_name']);
            $whatsapp = trim((string) $data['whatsapp_number']);
            $slug = $this->generateUniqueSlug($storeName);

            $company = Company::query()->create([
                'uuid' => (string) Str::uuid(),
                'name' => $storeName,
                'slug' => $slug,
                'email' => $user->email,
                'phone' => $whatsapp,
                'store_category' => isset($data['store_category']) && trim((string) $data['store_category']) !== ''
                    ? trim((string) $data['store_category'])
                    : null,
                'store_description' => isset($data['store_description']) && trim((string) $data['store_description']) !== ''
                    ? trim((string) $data['store_description'])
                    : null,
                'status' => 'pending',
                'is_active' => false,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            $company->users()->syncWithoutDetaching([
                $user->id => ['role' => 'owner'],
            ]);

            $branch = Branch::query()->create([
                'company_id' => $company->id,
                'uuid' => (string) Str::uuid(),
                'name' => 'Sede Principal',
                'phone' => $whatsapp,
                'whatsapp_number' => $whatsapp,
                'email' => $user->email,
                'is_main' => true,
                'status' => 'pending',
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            Catalog::query()->create([
                'company_id' => $company->id,
                'name' => 'Catálogo Principal',
                'slug' => 'principal',
                'is_default' => true,
                'is_active' => false,
            ]);

            $user->forceFill([
                'company_id' => $company->id,
                'current_company_id' => $company->id,
                'current_branch_id' => $branch->id,
            ])->save();

            return [
                'user' => $user,
                'company' => $company,
                'branch' => $branch,
                'account_type' => 'store',
                'requires_approval' => true,
                'message' => self::STORE_PENDING_MESSAGE,
            ];
        });
    }

    private function generateUniqueSlug(string $storeName): string
    {
        $base = Str::slug($storeName) ?: 'tienda';
        $slug = $base;
        $counter = 2;

        while (Company::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
