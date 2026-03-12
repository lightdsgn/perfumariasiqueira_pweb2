@extends('layouts.app')

@section('content')

<h1>Lista de Pedidos</h1>

<a href="{{ route('pedidos.create') }}">Novo Pedido</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Cliente</th>
    <th>Valor Total</th>
</tr>

@foreach($pedidos as $pedido)
<tr>
    <td>{{ $pedido->id }}</td>
    <td>{{ $pedido->cliente_id }}</td>
    <td>{{ $pedido->valor_total }}</td>
</tr>
@endforeach

</table>