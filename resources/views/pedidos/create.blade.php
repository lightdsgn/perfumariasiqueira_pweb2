@extends('layouts.app')

@section('content')


<h1>Novo Pedido</h1>

<form action="{{ route('pedidos.store') }}" method="POST">

@csrf

<label>ID do Cliente:</label>
<input type="number" name="cliente_id"><br><br>

<label>Valor Total:</label>
<input type="text" name="valor_total"><br><br>

<label>Status:</label>
<select name="status">
    <option value="Pendente">Pendente</option>
    <option value="Pago">Pago</option>
    <option value="Enviado">Enviado</option>
    <option value="Entregue">Entregue</option>
    <option value="Cancelado">Cancelado</option>

<button type="submit">Salvar</button>

</form>

<a href="{{ route('pedidos.index') }}">Voltar</a>