<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Baby Kings</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="sidebar">
     
    </div>

    <div class="main-content">
 <header>
    
    <a href="{{ route('logout') }}" class="btn-logout">Cerrar sesión</a>
</header>

<h1>Panel de Administración</h1>
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <!-- Formulario para agregar nuevo producto -->
        <section class="form-section">
            <h2>Agregar nuevo producto</h2>
            <form action="{{ route('admin.productos.store') }}" method="POST">
                @csrf
                <input type="text" name="nombre" placeholder="Nombre del producto" required>
                <input type="number" step="0.01" name="precio" placeholder="Precio" required>
                <textarea name="descripcion" placeholder="Descripción"></textarea>
                <input type="number" name="cantidad" placeholder="Cantidad inicial" required>
                <select name="estado" required>
                    <option value="Disponible">Disponible</option>
                    <option value="Agotado">Agotado</option>
                </select>
                <input type="text" name="categoria" placeholder="Categoría">
                <input type="submit" value="Agregar Producto">
            </form>
        </section>

        <!-- Lista de productos -->
        <section class="table-section">
            <h2>Productos existentes</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Descripción</th>
                        <th>Cantidad</th>
                        <th>Estado</th>
                        <th>Categoría</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($productos as $producto)
                        <tr>
                            <td>{{ $producto->id }}</td>
                            <td>{{ $producto->nombre }}</td>
                            <td>{{ $producto->precio }}</td>
                            <td>{{ $producto->descripcion }}</td>
                            <td>{{ $producto->cantidad }}</td>
                            <td>{{ $producto->estado }}</td>
                            <td>{{ $producto->categoria }}</td>
                            <td>
                                <form action="{{ route('admin.productos.incrementar', $producto->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <input type="number" name="cantidad" placeholder="Añadir stock" required>
                                    <button type="submit" class="btn-stock">+</button>
                                </form>
                                <form action="{{ route('admin.productos.destroy', $producto->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>


