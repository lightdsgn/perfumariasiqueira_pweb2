<h1>Novo Produto</h1>

<form action="{{ route('produtos.store') }}" method="POST">
@csrf

<label>Nome</label>
<input type="text" name="nome">

<label>Marca</label>
<input type="text" name="marca">

<label>Descrição</label>
<textarea name="descricao"></textarea>

<label>Preço</label>
<input type="number" step="0.01" name="preco">

<label>Estoque</label>
<input type="number" name="estoque">

<label>Imagem</label>
<input type="text" name="imagem">

<label>Categoria</label>
<input type="text" name="categoria">

<button type="submit">Salvar</button>

</form>