@extends('layouts.app')

@section('content')


<h1>Novo Pedido</h1>

<form action="{{ route('pedidos.store') }}" method="POST">

@csrf

<label>ID do Cliente:</label>
<input type="number" name="cliente_id"><br><br>

<label>Valor Total:</label>
<input type="text" name="valor_total"><br><br>

<button type="submit">Salvar</button>

</form>

<a href="{{ route('pedidos.index') }}">Voltar</a>