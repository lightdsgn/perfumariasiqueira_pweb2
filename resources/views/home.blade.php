@extends('layouts.app')

@section('content')

<div class="container mt-4" style="font-family:Sora; align-items: center; justify-content: center; display: flex; flex-direction: column;">
<img src="https://storage.googleapis.com/bosta-files/sllr_store_images/NzE2NjI2X18yMDI0LTEyLTIzVDE1OjMyOjUwLjQwMFpfWG1hc18yMl9HaWZ0X0ZpbmRlcl8xNDQweDYxN18xLmpwZWc=.jpeg" alt="" style="width:80%; text-align: center; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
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
