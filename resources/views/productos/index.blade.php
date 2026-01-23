@extends('/plantilla')
@section('content')
<h1>Listado de productos</h1>
<div class="container mt-4">
    <table class="table table-bordered table-hover align-middle">
    <thead class="table-primary text-center">
        <tr>
            <th>Id</th>
            <th>Código</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($productos as $producto)
        <tr>
            <td>{{ $producto->id }}</td>
            <td>{{ $producto->codigo }}</td>
            <td>{{ $producto->descripcion }}</td>
            <td>{{ $producto->precio }}</td>
            <td class="text-center">
                <a class="btn btn-sm btn-outline-warning">
                    Editar
                </a>
                <a class="btn btn-sm btn-outline-danger">
                    Eliminar
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection('content')