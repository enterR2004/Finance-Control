<x-guest-layout>
    <h2 class="text-3xl font-bold text-center text-red-700 mb-6">Redefinir Senha</h2>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email"
                          value="{{ old('email', $request->email) }}"
                          required autofocus
                          class="block mt-1 w-full" />
            <x-input-error :messages=\"$errors->get('email')\" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Nova Senha')" />
            <x-text-input id="password" type="password" name="password"
                          required class="block mt-1 w-full" />
            <x-input-error :messages=\"$errors->get('password')\" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirmar Nova Senha')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation"
                          required class="block mt-1 w-full" />
            <x-input-error :messages=\"$errors->get('password_confirmation')\" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <x-primary-button class="bg-red-700 hover:bg-red-800">
                {{ __('Redefinir') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
