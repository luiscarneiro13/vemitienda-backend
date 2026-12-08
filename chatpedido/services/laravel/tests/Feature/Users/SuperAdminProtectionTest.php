<?php

declare(strict_types=1);

namespace Tests\Feature\Users;

use App\Core\Companies\Models\Company;
use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class SuperAdminProtectionTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;

    private User $superAdmin;

    private User $otherSuperAdmin;

    private User $storeOwner;

    private User $normalUser;

    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('shield:generate', [
            '--all' => true,
            '--panel' => 'admin',
            '--ignore-existing-policies' => true,
            '--option' => 'permissions',
            '--no-interaction' => true,
        ]);

        $this->seed(PermissionSeeder::class);
        $this->seed(RoleSeeder::class);

        $this->company = Company::factory()->create();

        $this->superAdmin = User::factory()->create([
            'company_id' => $this->company->id,
            'current_company_id' => $this->company->id,
        ]);
        $this->superAdmin->companies()->attach($this->company->id, ['role' => 'owner']);
        $this->superAdmin->assignRole('super_admin');

        $this->otherSuperAdmin = User::factory()->create([
            'company_id' => $this->company->id,
            'current_company_id' => $this->company->id,
        ]);
        $this->otherSuperAdmin->companies()->attach($this->company->id, ['role' => 'owner']);
        $this->otherSuperAdmin->assignRole('super_admin');

        $this->storeOwner = User::factory()->create([
            'company_id' => $this->company->id,
            'current_company_id' => $this->company->id,
        ]);
        $this->storeOwner->companies()->attach($this->company->id, ['role' => 'owner']);
        $this->storeOwner->assignRole('store_owner');

        $this->normalUser = User::factory()->create([
            'company_id' => $this->company->id,
            'current_company_id' => $this->company->id,
        ]);
        $this->normalUser->companies()->attach($this->company->id, ['role' => 'user']);
        $this->normalUser->assignRole('user');
    }

    public function test_user_resource_query_excludes_super_admin_for_all_roles(): void
    {
        foreach ([$this->storeOwner, $this->normalUser, $this->superAdmin] as $actor) {
            $this->actingAs($actor);

            $ids = UserResource::getEloquentQuery()->pluck('id');

            $this->assertFalse($ids->contains($this->superAdmin->id));
            $this->assertFalse($ids->contains($this->otherSuperAdmin->id));
            $this->assertTrue($ids->contains($this->normalUser->id));
        }
    }

    public function test_super_admin_cannot_be_deleted_via_gate_by_anyone(): void
    {
        $this->assertFalse(Gate::forUser($this->superAdmin)->allows('delete', $this->superAdmin));
        $this->assertFalse(Gate::forUser($this->superAdmin)->allows('forceDelete', $this->superAdmin));

        $this->assertFalse(Gate::forUser($this->otherSuperAdmin)->allows('delete', $this->superAdmin));
        $this->assertFalse(Gate::forUser($this->otherSuperAdmin)->allows('forceDelete', $this->superAdmin));

        $this->assertFalse(Gate::forUser($this->storeOwner)->allows('delete', $this->superAdmin));
        $this->assertFalse(Gate::forUser($this->storeOwner)->allows('forceDelete', $this->superAdmin));

        $this->assertFalse(Gate::forUser($this->normalUser)->allows('delete', $this->superAdmin));
    }

    public function test_store_owner_cannot_view_or_update_super_admin(): void
    {
        $this->assertFalse(Gate::forUser($this->storeOwner)->allows('view', $this->superAdmin));
        $this->assertFalse(Gate::forUser($this->storeOwner)->allows('update', $this->superAdmin));
        $this->assertFalse(Gate::forUser($this->normalUser)->allows('view', $this->superAdmin));
        $this->assertFalse(Gate::forUser($this->normalUser)->allows('update', $this->superAdmin));
    }

    public function test_super_admin_cannot_be_deleted_directly_at_model_level(): void
    {
        $result = $this->superAdmin->delete();

        $this->assertFalse($result);
        $this->assertDatabaseHas('users', ['id' => $this->superAdmin->id]);
        $this->assertTrue($this->superAdmin->fresh()->isSuperAdmin());
    }

    public function test_normal_user_can_still_be_deleted_by_authorized_user(): void
    {
        $this->assertTrue(Gate::forUser($this->storeOwner)->allows('delete', $this->normalUser));
        $this->assertTrue(Gate::forUser($this->superAdmin)->allows('delete', $this->normalUser));

        $userId = $this->normalUser->id;
        $deleted = $this->normalUser->delete();

        $this->assertTrue($deleted);
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }
}
