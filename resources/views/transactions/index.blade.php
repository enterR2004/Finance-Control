@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Transações</h1>

    <a href="{{ route('transactions.create') }}" class="btn btn-primary mb-3">➕ Nova Transação</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th>Categoria</th>
                <th>Tipo</th>
                <th>Valor</th>
                <th>Data</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $t)
            <tr>
                <td>{{ $t->id }}</td>
                <td>{{ $t->description }}</td>
                <td>{{ $t->category->name ?? '-' }}</td>
                <td>{{ $t->type == 'income' ? 'Receita' : 'Despesa' }}</td>
                <td>R$ {{ number_format($t->amount, 2, ',', '.') }}</td>
                <td>{{ \Carbon\Carbon::parse($t->date)->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('transactions.edit', $t) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('transactions.destroy', $t) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Nenhuma transação encontrada</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
