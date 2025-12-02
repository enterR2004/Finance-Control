<x-app-layout>
    <div class="max-w-4xl mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-4">Saídas</h1>

        <a href="{{ route('expenses.create') }}"
           class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
            Nova Saída
        </a>

        @if(session('success'))
            <div class="mt-4 p-3 bg-green-200 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full mt-6 bg-white shadow rounded">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Descrição</th>
                    <th class="p-3 text-left">Categoria</th>
                    <th class="p-3 text-left">Valor</th>
                    <th class="p-3 text-left">Data</th>
                    <th class="p-3 text-right">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($expenses as $expense)
                <tr class="border-b">
                    <td class="p-3">{{ $expense->description }}</td>
                    <td class="p-3">{{ $expense->category->name }}</td>
                    <td class="p-3">R$ {{ number_format($expense->amount, 2, ',', '.') }}</td>
                    <td class="p-3">{{ $expense->date }}</td>
                    <td class="p-3 text-right">
                        <a href="{{ route('expenses.edit', $expense) }}"
                           class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Editar
                        </a>

                        <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700"
                                    onclick="return confirm('Tem certeza?')">
                                Excluir
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
