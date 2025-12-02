<x-app-layout>
    <div class="max-w-md mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-4">Nova Categoria</h1>

        <form method="POST" action="{{ route('categories.store') }}">
            @csrf

            <label class="block mb-2 font-semibold">Nome da Categoria</label>
            <input type="text" name="name" class="w-full border p-2 rounded" required>

            <button class="mt-4 bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Salvar
            </button>
        </form>
    </div>
</x-app-layout>

