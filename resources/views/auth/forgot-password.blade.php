<x-guest-layout>
    <h2 class="text-3xl font-bold text-center text-red-700 mb-6">Recuperar Senha</h2>

    <p class="text-gray-700 text-sm mb-4">
        Digite seu email e enviaremos um link para redefinir sua senha.
    </p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                          value="{{ old('email') }}" required autofocus />
            <x-input-error :messages=\"$errors->get('email')\" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <x-primary-button class="bg-red-700 hover:bg-red-800">
                {{ __('Enviar link') }}
            </x-primary-button>
        </div>

        <p class="text-center text-sm text-gray-600 mt-4">
            <a href="{{ route('login') }}" class="text-red-700 hover:underline">Voltar ao login</a>
        </p>
    </form>
</x-guest-layout>
