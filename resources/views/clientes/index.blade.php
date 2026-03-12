@extends('layouts.app')

@section('content')

<h1>Lista de Clientes</h1>

<a href="{{ route('clientes.create') }}">Cadastrar Cliente</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Email</th>
    <th>Telefone</th>
    <th>CPF</th>
    <th>Endereço</th>
</tr>

@foreach($clientes as $cliente)
<tr>
    <td>{{ $cliente->id }}</td>
    <td>{{ $cliente->nome }}</td>
    <td>{{ $cliente->email }}</td>
    <td>{{ $cliente->telefone }}</td>
    <td>{{ $cliente->cpf }}</td>
    <td>{{ $cliente->endereco }}</td>

</tr>
@endforeach

</table>