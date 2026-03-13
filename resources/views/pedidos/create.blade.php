@extends('layouts.app')

@section('content')

<div class="container mt-4" style="font-family:Degular; max-width:600px;">

<div class="card shadow-lg border-0">

<div class="card-header text-white fw-bold"
style="background-color:#A57529;">
Novo Pedido
</div>

<div class="card-body">

<form action="{{ route('pedidos.store') }}" method="POST">

@csrf

<div class="mb-3">
<label class="form-label">ID do Cliente</label>
<input type="number" name="cliente_id" class="form-control">
</div>

<div class="mb-3">
<label class="form-label">Valor Total</label>
<input type="text" name="valor_total" class="form-control">
</div>

<div class="mb-3">
<label class="form-label">Status</label>

<select name="status" class="form-select">

<option value="Pendente">Pendente</option>
<option value="Pago">Pago</option>
<option value="Enviado">Enviado</option>
<option value="Entregue">Entregue</option>
<option value="Cancelado">Cancelado</option>

</select>

</div>

<div class="d-flex justify-content-between">

<a href="{{ route('pedidos.index') }}" class="btn btn-secondary">
Voltar
</a>

<button type="submit" class="btn text-white"
style="background-color:#652682;">
Salvar Pedido
</button>

</div>

</form>

</div>
</div>
</div>

@endsection