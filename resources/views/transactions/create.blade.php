@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Criar Nova Transação</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('transactions.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Descrição</label>
            <input type="text" name="description" class="form-control" value="{{ old('description') }}">
        </div>

        <div class="mb-3">
            <label>Categoria</label>
            <select name="category_id" class="form-control">
                <option value="">-- Nenhuma --</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tipo</label>
            <select name="type" class="form-control">
                <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>Receita</option>
                <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>Despesa</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Valor</label>
            <input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount') }}">
        </div>

        <div class="mb-3">
            <label>Data</label>
            <input type="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}">
        </div>

        <button type="submit" class="btn btn-success">Salvar</button>
    </form>
</div>
@endsection
