<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Core\Companies\Models\Company;
use App\Domain\Catalog\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class ApiPaymentMethodAndAuthTest extends TestCase
{
    use RefreshDatabase;

    private function createStoreOwnerWithCompany(string $companyName, string $slug): array
    {
        $permissions = [
            'ViewAny:PaymentMethod',
            'View:PaymentMethod',
            'Create:PaymentMethod',
            'Update:PaymentMethod',
            'Delete:PaymentMethod',
            'Reorder:PaymentMethod',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $role = Role::findOrCreate('store_owner', 'web');
        $role->syncPermissions($permissions);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $company = Company::create([
            'name' => $companyName,
            'slug' => $slug,
            'status' => 'active',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'current_company_id' => $company->id,
        ]);

        $user->assignRole($role);
        $user->companies()->attach($company->id);

        return [$user, $company];
    }

    public function test_store_owner_can_crud_toggle_and_reorder_payment_methods(): void
    {
        [$user, $company] = $this->createStoreOwnerWithCompany('Tienda A', 'tienda-a');

        Sanctum::actingAs($user);

        // Create
        $createResponse = $this->postJson('/api/v1/payment-methods', [
            'type' => 'pago_movil',
            'label' => 'Pago Móvil Banesco',
            'currency' => 'VES',
            'details' => [
                'bank' => 'Banesco',
                'phone' => '04141234567',
                'document_id' => 'V-12345678',
                'holder' => 'Tienda A',
            ],
            'instructions' => 'Enviar captura por WhatsApp.',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('data.company_id', $company->id)
            ->assertJsonPath('data.type', 'pago_movil')
            ->assertJsonPath('data.type_label', 'Pago Móvil')
            ->assertJsonPath('data.label', 'Pago Móvil Banesco')
            ->assertJsonPath('data.is_active', true);

        $firstId = (int) $createResponse->json('data.id');

        $second = PaymentMethod::withoutTenancy()->create([
            'company_id' => $company->id,
            'type' => 'zelle',
            'label' => 'Zelle Principal',
            'currency' => 'USD',
            'details' => ['email_or_phone' => 'pagos@tiendaa.com', 'holder' => 'Tienda A'],
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // Index
        $this->getJson('/api/v1/payment-methods')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.types.pago_movil', 'Pago Móvil');

        // Show
        $this->getJson("/api/v1/payment-methods/{$firstId}")
            ->assertOk()
            ->assertJsonPath('data.id', $firstId)
            ->assertJsonPath('data.formatted_fields.0.label', 'Banco');

        // Update
        $this->putJson("/api/v1/payment-methods/{$firstId}", [
            'label' => 'Pago Móvil Actualizado',
            'currency' => 'BS',
        ])
            ->assertOk()
            ->assertJsonPath('data.label', 'Pago Móvil Actualizado')
            ->assertJsonPath('data.currency', 'BS');

        // Toggle active
        $this->patchJson("/api/v1/payment-methods/{$firstId}/toggle-active")
            ->assertOk()
            ->assertJsonPath('data.is_active', false);

        $this->patchJson("/api/v1/payment-methods/{$firstId}/toggle-active", [
            'is_active' => true,
        ])
            ->assertOk()
            ->assertJsonPath('data.is_active', true);

        // Reorder
        $this->postJson('/api/v1/payment-methods/reorder', [
            'items' => [
                ['id' => $second->id, 'sort_order' => 0],
                ['id' => $firstId, 'sort_order' => 1],
            ],
        ])->assertOk();

        $this->assertDatabaseHas('payment_methods', ['id' => $second->id, 'sort_order' => 0]);
        $this->assertDatabaseHas('payment_methods', ['id' => $firstId, 'sort_order' => 1]);

        // Delete
        $this->deleteJson("/api/v1/payment-methods/{$firstId}")
            ->assertOk();

        $this->assertDatabaseMissing('payment_methods', ['id' => $firstId]);
    }

    public function test_store_owner_cannot_access_or_modify_another_companys_payment_methods(): void
    {
        [$userA, $companyA] = $this->createStoreOwnerWithCompany('Tienda A', 'tienda-a-iso');
        [, $companyB] = $this->createStoreOwnerWithCompany('Tienda B', 'tienda-b-iso');

        $otherPaymentMethod = PaymentMethod::withoutTenancy()->create([
            'company_id' => $companyB->id,
            'type' => 'cash',
            'label' => 'Efectivo B',
            'currency' => 'USD',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        Sanctum::actingAs($userA);

        $this->getJson('/api/v1/payment-methods')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $this->getJson("/api/v1/payment-methods/{$otherPaymentMethod->id}")
            ->assertNotFound();

        $this->putJson("/api/v1/payment-methods/{$otherPaymentMethod->id}", [
            'label' => 'Intento',
        ])->assertNotFound();

        $this->patchJson("/api/v1/payment-methods/{$otherPaymentMethod->id}/toggle-active")
            ->assertNotFound();

        $this->deleteJson("/api/v1/payment-methods/{$otherPaymentMethod->id}")
            ->assertNotFound();

        $this->postJson('/api/v1/payment-methods/reorder', [
            'items' => [
                ['id' => $otherPaymentMethod->id, 'sort_order' => 0],
            ],
        ])->assertUnprocessable();

        $this->assertDatabaseHas('payment_methods', [
            'id' => $otherPaymentMethod->id,
            'company_id' => $companyB->id,
            'label' => 'Efectivo B',
        ]);
    }

    public function test_forgot_password_validates_email_and_returns_generic_success_response(): void
    {
        Notification::fake();

        $this->postJson('/api/v1/auth/forgot-password', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->postJson('/api/v1/auth/forgot-password', [
            'email' => 'correo-invalido',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $user = User::factory()->create([
            'email' => 'owner@chatpedido.test',
        ]);

        $this->postJson('/api/v1/auth/forgot-password', [
            'email' => $user->email,
        ])
            ->assertOk()
            ->assertJson([
                'message' => 'Si el correo está registrado, recibirás un enlace para restablecer tu contraseña.',
            ]);

        $this->postJson('/api/v1/auth/forgot-password', [
            'email' => 'no-existe@chatpedido.test',
        ])
            ->assertOk()
            ->assertJson([
                'message' => 'Si el correo está registrado, recibirás un enlace para restablecer tu contraseña.',
            ]);
    }
}
