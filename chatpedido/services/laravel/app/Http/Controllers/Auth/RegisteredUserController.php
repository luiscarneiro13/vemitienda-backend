<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountRegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function __construct(
        private readonly AccountRegistrationService $registrationService
    ) {}

    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request (usuario normal o tienda).
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'account_type' => ['nullable', 'string', 'in:user,store'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'store_name' => ['required_if:account_type,store', 'nullable', 'string', 'max:150'],
            'whatsapp_number' => ['required_if:account_type,store', 'nullable', 'string', 'max:30'],
            'store_category' => ['nullable', 'string', 'max:100'],
            'store_description' => ['nullable', 'string', 'max:500'],
        ], [
            'store_name.required_if' => 'El nombre de la tienda es obligatorio.',
            'whatsapp_number.required_if' => 'El número de WhatsApp de la tienda es obligatorio.',
        ]);

        $result = $this->registrationService->register($validated);

        if ($result['requires_approval']) {
            return redirect()
                ->route('register')
                ->with('store_registered_notice', $result['message'])
                ->with('registered_store_name', $result['company']?->name);
        }

        Auth::login($result['user']);

        return redirect(route('dashboard', absolute: false));
    }
}
