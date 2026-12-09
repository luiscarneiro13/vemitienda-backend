<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use App\Core\Companies\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegisterApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_normal_user_can_register_via_api_without_sending_email(): void
    {
        Mail::fake();
        Notification::fake();

        $response = $this->postJson('/api/v1/auth/register', [
            'account_type' => 'user',
            'name' => 'Carlos Cliente',
            'email' => 'carlos@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'device_name' => 'Android Test',
        ]);

        $response->assertCreated()
            ->assertJsonPath('account_type', 'user')
            ->assertJsonPath('requires_approval', false)
            ->assertJsonPath('user.email', 'carlos@example.com')
            ->assertJsonStructure(['access_token', 'token_type', 'user', 'roles']);

        $user = User::query()->where('email', 'carlos@example.com')->firstOrFail();
        $this->assertTrue($user->hasRole('user'));
        $this->assertDatabaseCount('companies', 0);

        Mail::assertNothingSent();
        Notification::assertNothingSent();
    }

    public function test_store_can_register_via_api_as_pending_approval_and_no_email_is_sent(): void
    {
        Mail::fake();
        Notification::fake();

        $response = $this->postJson('/api/v1/auth/register', [
            'account_type' => 'store',
            'name' => 'María Dueña',
            'email' => 'maria@arepas.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'store_name' => 'Arepas Express',
            'whatsapp_number' => '+584129998877',
            'store_category' => 'Comida rápida',
            'store_description' => 'Arepas rellenas al instante',
        ]);

        $response->assertCreated()
            ->assertJsonPath('account_type', 'store')
            ->assertJsonPath('requires_approval', true)
            ->assertJsonPath('approval_status', 'pending')
            ->assertJsonPath('store.name', 'Arepas Express')
            ->assertJsonPath('store.status', 'pending')
            ->assertJsonMissingPath('access_token');

        $company = Company::query()->where('name', 'Arepas Express')->firstOrFail();
        $this->assertFalse((bool) $company->is_active);
        $this->assertSame('pending', $company->status);

        $owner = User::query()->where('email', 'maria@arepas.com')->firstOrFail();
        $this->assertTrue($owner->hasRole('store_owner'));

        // La tienda pendiente NO aparece en el directorio público
        $this->getJson('/api/v1/public/stores')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        // Al intentar iniciar sesión antes de ser aprobada, recibe mensaje claro de aprobación pendiente
        $this->postJson('/api/v1/auth/login', [
            'email' => 'maria@arepas.com',
            'password' => 'Password123!',
        ])->assertStatus(403)
            ->assertJsonFragment([
                'message' => 'Tu tienda está pendiente de verificación y aprobación manual. Te enviaremos un correo electrónico cuando tu cuenta esté activa.',
            ]);

        Mail::assertNothingSent();
        Notification::assertNothingSent();
    }

    public function test_store_registration_requires_store_name_and_whatsapp(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'account_type' => 'store',
            'name' => 'María Dueña',
            'email' => 'maria2@arepas.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['store_name', 'whatsapp_number']);
    }

    public function test_store_can_register_via_web_and_shows_pending_approval_notice(): void
    {
        Mail::fake();
        Notification::fake();

        $response = $this->post('/register', [
            'account_type' => 'store',
            'name' => 'Pedro Dueño',
            'email' => 'pedro@tacos.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'store_name' => 'Tacos del Centro',
            'whatsapp_number' => '+584141112233',
        ]);

        $response->assertRedirect(route('register'))
            ->assertSessionHas('store_registered_notice');

        $this->assertGuest();

        $company = Company::query()->where('name', 'Tacos del Centro')->firstOrFail();
        $this->assertSame('pending', $company->status);
        $this->assertFalse((bool) $company->is_active);

        Mail::assertNothingSent();
        Notification::assertNothingSent();
    }
}
