<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $producto->nombre }} | Baby Kings</title>
    <link rel="stylesheet" href="{{ asset('css/producto.css') }}">
</head>
<body>
    <header>
        <div class="logo">
            <h1>Baby Kings</h1>
        </div>
        <nav>
            <ul>
                <li><a href="{{ route('inicio') }}">Inicio</a></li>
                <li><a href="{{ route('panales') }}">Pañales</a></li>
                <li><a href="{{ route('biberones') }}">Biberones</a></li>
                <li><a href="{{ route('juguetes') }}">Juguetes</a></li>
                <li><a href="{{ route('ropa') }}">Ropa</a></li>
                <li><a href="{{ route('higiene') }}">Higiene</a></li>
            </ul>
        </nav>
    </header>

    <main class="producto-container">
        <a href="{{ url()->previous() }}" class="btn-volver">← Volver</a>

        <div class="producto-imagen">
            <img src="{{ asset('img/panal11.jpg') }}" alt="{{ $producto->nombre }}">
        </div>

        <div class="producto-info">
            <h1>{{ $producto->nombre }}</h1>
            <p class="precio">${{ number_format($producto->precio, 2, ',', '.') }}</p>
            <p class="descripcion">{{ $producto->descripcion }}</p>
            <p class="stock">
                @if($producto->cantidad > 0)
                    Disponible ({{ $producto->cantidad }} unidades)
                @else
                    Agotado
                @endif
            </p>
        </div>
    </main>
</body>
</html>

