<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">

<title>Perfumaria Siqueira</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark " style="background-color: #000; border-bottom: 3px solid #A57529;">
<div class="container" style="padding-top: 5px; font-family:Sora">

<a class="navbar-brand d-flex align-items-center" href="/">

<img src="{{ asset('img/logo.png') }}" 
     alt="logo"
     style="width:250px; margin:-50px;">



</a>


<div class="navbar-nav ms-auto">

<a class="nav-link" href="/">Home</a>
<a class="nav-link" href="/produtos">Produtos</a>
<a class="nav-link" href="/clientes">Clientes</a>
<a class="nav-link" href="/pedidos">Pedidos</a>

</div>

</div>
</nav>


<div class="container mt-4">

@yield('content')

</div>

</body>
</html>