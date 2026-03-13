@extends('layouts.app')

@section('content')

<div class="container mt-4" style="font-family: Degular;">


<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Lista de Pedidos</h2>

    <a href="{{ route('pedidos.create') }}" 
    style="background-color: #652682; border-color: #652682; color: white;" 
    class="btn">
        + Novo Pedido
    </a>
</div>

<div class="card shadow-lg border-0">

    <div class="card-header text-white"
    style="background-color: #A57529; font-family: Degular">

        Pedidos cadastrados

    </div>

    <div class="card-body">

        <table class="table table-hover table-striped align-middle">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Valor Total</th>
                    <th>Status</th>
                    
                </tr>
            </thead>

            <tbody>

                @foreach($pedidos as $pedido)

                <tr>
                    <td>{{ $pedido->id }}</td>

                    <td>
                        <span class="badge bg-secondary">
                            {{ $pedido->cliente_id }}
                        </span>
                    </td>

                    <td class="fw-bold text-success">
                        R$ {{ number_format($pedido->valor_total,2,',','.') }}
                    </td>

                    <td>
                        <span class="badge bg-info">
                            {{ $pedido->status }}
                        </span>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>


</div>

@endsection
