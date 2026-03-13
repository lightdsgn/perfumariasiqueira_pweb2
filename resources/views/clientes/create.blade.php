@extends('layouts.app')

@section('content')

<div class="container mt-4" style="font-family:Degular; max-width:700px;">

<div class="card shadow-lg border-0">

<div class="card-header text-white fw-bold"
style="background-color:#A57529;">
Cadastrar Cliente
</div>

<div class="card-body">

<form action="{{ route('clientes.store') }}" method="POST">

@csrf

<div class="mb-3">
<label class="form-label">Nome</label>
<input type="text" name="nome" class="form-control">
</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="mb-3">
<label class="form-label">Telefone</label>
<input type="text" name="telefone" class="form-control">
</div>

<div class="mb-3">
<label class="form-label">CPF</label>
<input type="text" name="cpf" class="form-control">
</div>

<div class="mb-3">
<label class="form-label">Endereço</label>
<input type="text" name="endereco" class="form-control">
</div>

<div class="d-flex justify-content-between">

<a href="{{ route('clientes.index') }}" class="btn btn-secondary">
Voltar
</a>

<button type="submit" class="btn text-white"
style="background-color:#652682;">
Salvar Cliente
</button>

</div>

</form>

</div>
</div>
</div>

@endsection