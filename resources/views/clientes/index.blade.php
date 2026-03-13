@extends('layouts.app')

@section('content')

<div class="container mt-4" style="font-family: Degular;">


<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Lista de Clientes</h2>

    <a href="{{ route('clientes.create') }}" 
    style="background-color: #652682; border-color: #652682; color: white;" 
    class="btn">
        + Cadastrar Cliente
    </a>
</div>

<div class="card shadow-lg border-0">

    <div class="card-header text-white"
    style="background-color: #A57529; font-family: Degular">

        Clientes cadastrados

    </div>

    <div class="card-body">

        <table class="table table-hover table-striped align-middle">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>CPF</th>
                    <th>Endereço</th>
                </tr>
            </thead>

            <tbody>

                @foreach($clientes as $cliente)

                <tr>

                    <td>{{ $cliente->id }}</td>

                    <td class="fw-semibold">
                        {{ $cliente->nome }}
                    </td>

                    <td>{{ $cliente->email }}</td>

                    <td>
                        <span class="badge bg-secondary">
                            {{ $cliente->telefone }}
                        </span>
                    </td>

                    <td>{{ $cliente->cpf }}</td>

                    <td>{{ $cliente->endereco }}</td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>


</div>

@endsection
