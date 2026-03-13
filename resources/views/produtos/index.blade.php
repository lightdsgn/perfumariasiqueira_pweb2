@extends('layouts.app')

@section('content')

<div class="container mt-4" style="font-family: Degular;">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Lista de Produtos</h2>

        <a href="{{ route('produtos.create') }}" style="background-color: #652682; border-color: #652682; color: white;" class="btn btn-warning">
            + Novo Produto
        </a>
    </div>

    <div class="card shadow-lg border-0">

        <div class="card-header text-white"
        style="background-color: #A57529; font-family:Degular">

            Produtos cadastrados

        </div>

        <div class="card-body">

            <table class="table table-hover table-striped align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Imagem</th>
                        <th>Nome</th>
                        <th>Marca</th>
                        <th>Descrição</th>
                        <th>Categoria</th>
                        <th>Preço</th>
                        
                        <th>Estoque</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($produtos as $produto)

                    <tr>
                        <td>{{ $produto->id }}</td>
                        <td><img src="{{ $produto->imagem }}" width="60"  height="60" style="object-fit:cover;border-radius:10px;"></td>
                        <td>{{ $produto->nome }}</td>
                        <td>{{ $produto->marca }}</td>
                        <td>{{ $produto->descricao }}</td>
                        <td>{{ $produto->categoria }}</td>
                        <td class="text-success fw-bold">
                            R$ {{ number_format($produto->preco,2,',','.') }}
                        </td>
                        <td>
                            <span class="badge bg-secondary">
                                {{ $produto->estoque }}
                            </span>
                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection