<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-red-600">
        <div class="w-full max-w-md bg-white/90 backdrop-blur p-8 rounded-2xl shadow-2xl">

            <h1 class="text-2xl font-bold text-center text-red-700 mb-6">
                Acessar Conta
            </h1>

            <!-- Sessão de status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="'Email'" class="text-red-700" />
                    <x-text-input id="email" class="block mt-1 w-full border-red-500 focus:ring-red-600 focus:border-red-600"
                                  type="email" name="email" :value="old('email')" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Senha -->
                <div class="mt-4">
                    <x-input-label for="password" :value="'Senha'" class="text-red-700" />
                    <x-text-input id="password" class="block mt-1 w-full border-red-500 focus:ring-red-600 focus:border-red-600"
                                  type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember -->
                <div class="block mt-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-red-500 text-red-600">
                        <span class="ml-2 text-sm text-red-700">Lembrar de mim</span>
                    </label>
                </div>

                <div class="flex items-center justify-between mt-6">
                    @if (Route::has('password.request'))
                        <a class="underline text-sm text-red-700 hover:text-red-900"
                           href="{{ route('password.request') }}">
                            Esqueceu a senha?
                        </a>
                    @endif

                    <x-primary-button class="bg-red-700 hover:bg-red-800">
                        Entrar
                    </x-primary-button>
                </div>
            </form>

        </div>
    </div>
</x-guest-layout>
