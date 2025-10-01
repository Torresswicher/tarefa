<!DOCTYPE html>
<html>
<head>
    <title>Listagem de Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h1>Lista de Produtos</h1>


    <form method="GET" action="/" class="mb-3">
        <input type="text" name="busca" placeholder="Buscar produto..." class="form-control" value="{{ request('busca') }}">
        <button class="btn btn-secondary mt-2">Buscar</button>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th>Situação</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
                <tr>
                    <td>{{ $p->name }}</td>
                    <td>R$ {{ $p->price }}</td>
                    <td>{{ $p->stock }}</td>
                    <td>
                    
                        @if($p->stock == 0)
                            <span class="text-danger">Esgotado</span>
                        @endif

                        @if($p->stock > 0)
                            <span class="text-success">Disponível</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4>Total em produtos: R$ {{ $products->sum('price') }}</h4>

</body>
</html>