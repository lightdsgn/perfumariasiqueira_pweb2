@extends('layouts.app')

@section('content')

<div class="container mt-4" style="font-family:Degular; max-width:700px;">

<div class="card shadow-lg border-0">

<div class="card-header text-white fw-bold"
style="background-color:#A57529;">
Novo Produto
</div>

<div class="card-body">

<form action="{{ route('produtos.store') }}" method="POST">

@csrf

<div class="mb-3">
<label class="form-label">Nome</label>
<input type="text" name="nome" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Marca</label>
<input type="text" name="marca" class="form-control">
</div>

<div class="mb-3">
<label class="form-label">Descrição</label>
<textarea name="descricao" class="form-control"></textarea>
</div>

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label">Preço</label>
<input type="number" step="0.01" name="preco" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Estoque</label>
<input type="number" name="estoque" class="form-control">
</div>

</div>

<div class="mb-3">
<label class="form-label">Imagem (URL)</label>
<input type="text" name="imagem" class="form-control" placeholder="https://site.com/imagem.jpg">
</div>

<div class="mb-3">
<label class="form-label">Categoria</label>
<input type="text" name="categoria" class="form-control">
</div>

<div class="d-flex justify-content-between">

<a href="{{ route('produtos.index') }}" class="btn btn-secondary">
Voltar
</a>

<button type="submit" class="btn text-white"
style="background-color:#652682;">
Salvar Produto
</button>

</div>

</form>

</div>
</div>
</div>

@endsection