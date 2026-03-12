@extends('layouts.app')

@section('content')


<h1>Lista de Produtos</h1>

<a href="{{ route('produtos.create') }}">Cadastrar Produto</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Marca</th>
        <th>Preço</th>
        <th>Estoque</th>
        <th>Imagem</th>
    </tr>

    @foreach($produtos as $produto)
    <tr>
        <td>{{ $produto->id }}</td>
        <td>{{ $produto->nome }}</td>
        <td>{{ $produto->marca }}</td>
        <td>{{ $produto->preco }}</td>
        <td>{{ $produto->estoque }}</td>
        <td>{{ $produto->imagem }}</td>
    </tr>
    @endforeach
</table>
