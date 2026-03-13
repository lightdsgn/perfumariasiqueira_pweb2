@extends('layouts.app')

@section('content')

<div class="container mt-4" style="font-family:Sora">

<div class="text-center mb-5">

    <h2 class="fw-bold">Bem-vindo ao sistema da Perfumaria Siqueira</h2>

    <p class="text-muted">
        Utilize o menu acima ou acesse rapidamente as opções abaixo.
    </p>

</div>

<div class="row text-center">

    <div class="col-md-4 mb-4">

        <div class="card shadow-lg border-0 h-100">

            <div class="card-header text-white"
            style="background-color:#652682">
                Produtos
            </div>

            <div class="card-body">

                <p class="card-text text-muted">
                    Gerencie os perfumes cadastrados no sistema.
                </p>

                <a href="/produtos"
                class="btn"
                style="background-color:#A57529; color:white;">
                    Ver Produtos
                </a>

            </div>

        </div>

    </div>


    <div class="col-md-4 mb-4">

        <div class="card shadow-lg border-0 h-100">

            <div class="card-header text-white"
            style="background-color:#652682">
                Clientes
            </div>

            <div class="card-body">

                <p class="card-text text-muted">
                    Visualize e administre os clientes cadastrados.
                </p>

                <a href="/clientes"
                class="btn"
                style="background-color:#A57529; color:white;">
                    Ver Clientes
                </a>

            </div>

        </div>

    </div>


    <div class="col-md-4 mb-4">

        <div class="card shadow-lg border-0 h-100">

            <div class="card-header text-white"
            style="background-color:#652682">
                Pedidos
            </div>

            <div class="card-body">

                <p class="card-text text-muted">
                    Controle os pedidos realizados na perfumaria.
                </p>

                <a href="/pedidos"
                class="btn"
                style="background-color:#A57529; color:white;">
                    Ver Pedidos
                </a>

            </div>

        </div>

    </div>

</div>

</div>

@endsection
