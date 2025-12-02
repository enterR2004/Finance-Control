<x-app-layout>
    <div class="max-w-md mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-4">Nova Saída</h1>

        <form method="POST" action="{{ route('expenses.store') }}">
            @csrf

            <label class="block mb-2 font-semibold">Descrição</label>
            <input type="text" name="description" class="w-full border p-2 rounded" required>

            <label class="block mt-4 mb-2 font-semibold">Valor</label>
            <input type="number" step="0.01" name="amount" class="w-full border p-2 rounded" required>

            <label class="block mt-4 mb-2 font-semibold">Data</label>
            <input type="date" name="date" class="w-full border p-2 rounded" required>

            <label class="block mt-4 mb-2 font-semibold">Categoria</label>
            <select name="category_id" class="w-full border p-2 rounded">
                @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>

            <button class="mt-4 bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Salvar
            </button>
        </form>
    </div>
</x-app-layout>
