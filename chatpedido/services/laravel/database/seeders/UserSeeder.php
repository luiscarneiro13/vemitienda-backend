<?php

namespace Database\Seeders;

use App\Core\Branches\Models\Branch;
use App\Core\Companies\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Super Admin (global, sin tienda asociada)
        $superAdmin = User::query()->updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Administrador',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'company_id' => null,
                'current_company_id' => null,
                'current_branch_id' => null,
            ]
        );
        $superAdmin->companies()->detach();
        $superAdmin->syncRoles(['super_admin']);

        // 2. Dueño de tienda (asociado a la tienda de muestra)
        $company = Company::query()->where('slug', 'donatellos-pizza')->first()
            ?? Company::query()->first();
        $branch = $company
            ? Branch::query()->withoutTenancy()->where('company_id', $company->id)->where('is_main', true)->first()
            : null;

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Dueño de Tienda',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'company_id' => $company?->id,
                'current_company_id' => $company?->id,
                'current_branch_id' => $branch?->id,
            ]
        );
        if ($company) {
            $company->users()->syncWithoutDetaching([$owner->id => ['role' => 'owner']]);
        }
        $owner->syncRoles(['store_owner']);

        // 3. Usuario común
        $user = User::query()->updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Usuario Común',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'company_id' => null,
                'current_company_id' => null,
                'current_branch_id' => null,
            ]
        );
        $user->companies()->detach();
        $user->syncRoles(['user']);
    }
}
