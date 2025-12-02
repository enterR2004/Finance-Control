<x-guest-layout>
    <h2 class="text-3xl font-bold text-center text-red-700 mb-6">Confirmar Senha</h2>

    <p class="text-gray-700 text-sm mb-4">
        Para continuar, confirme sua senha.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Senha')" />
            <x-text-input id="password" type="password" name="password" required
                          class="block mt-1 w-full" />
            <x-input-error :messages=\"$errors->get('password')\" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <x-primary-button class="bg-red-700 hover:bg-red-800">
                {{ __('Confirmar') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
