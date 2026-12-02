<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

new class extends Component {
    public $email = '';
    public $password = '';

    public function ingresar()
    {
        $this->validate(['email' => 'required|email', 'password' => 'required']);

        // Reto: frena la fuerza bruta (5 intentos, bloqueo de 60 segundos)
        $clave = 'login:' . $this->email;
        if (RateLimiter::tooManyAttempts($clave, 5)) {
            $this->addError('email', 'Demasiados intentos. Espera '
                . RateLimiter::availableIn($clave) . ' segundos.');
            return;
        }

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            RateLimiter::clear($clave);
            // Contra la fijación de sesión: el ID de sesión cambia al entrar
            session()->regenerate();
            return redirect()->route('productos.index');
        }

        RateLimiter::hit($clave, 60);
        $this->addError('email', 'Correo o contraseña incorrectos.');
    }
};
?>

<div class="mx-auto max-w-sm bg-white rounded-xl shadow p-6">
    <h2 class="text-xl font-semibold mb-4 text-center">Ingresar al almacén</h2>

    <form wire:submit="ingresar" class="space-y-4">
        <div>
            <input type="email" wire:model="email" placeholder="Correo" class="border rounded px-3 py-2 w-full">
            @error('email') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <input type="password" wire:model="password" placeholder="Contraseña" class="border rounded px-3 py-2 w-full">
            @error('password') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="w-full rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-800">Ingresar</button>
    </form>
</div>
