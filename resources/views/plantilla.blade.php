<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <title>Document</title>
</head>
<body class='bg-secondary-subtle'>
    <nav class="m-2 rounded-3 navbar bg-info-subtle d-flex justify-content-center border border-secondary-subtle border-2">
        <a class="navbar-brand text-secondary" href="/inicio">Inicio</a> 
        <a class='navbar-brand text-secondary' href="/suma">Suma</a>
        <a class='navbar-brand text-secondary' href="/productos">Productos</a>
    </nav>
    <div class="m-4 text-center bg-primary-subtle rounded-4 border border-secondary-subtle border-2">
    @yield('content')
    </div>
   <footer class="fixed-bottom m-2 rounded-3 bg-info-subtle d-flex justify-content-center gap-4 border border-secondary-subtle border-2 py-3">
    <a class="text-secondary text-decoration-none" href="/inicio">Inicio</a>
    <a class="text-secondary text-decoration-none" href="/suma">Suma</a>
    <a class="text-secondary text-decoration-none" href="/suma">Productos</a>
</footer>

</body>
</html>