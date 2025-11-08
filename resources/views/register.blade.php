<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Baby Kings</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>
    <!-- Botón volver -->
    <a href="{{ url('/') }}" class="btn-volver">Volver</a>

    <div class="form-container">
        <h2>Registro</h2>

        <!-- Mostrar errores -->
        @if ($errors->any())
            <div class="alert-errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="text" name="apellido" placeholder="Apellido" required>

            <select name="documento" required>
                <option value="" disabled selected>Seleccione tipo de documento</option>
                <option value="CC">CC - Cédula de Ciudadanía</option>
                <option value="TI">TI - Tarjeta de Identidad</option>
            </select>

            <input type="number" name="numero_documento" placeholder="Número de Documento" required>
            <input type="email" name="correo" placeholder="Correo" required>
            <input type="password" name="contraseña" placeholder="Contraseña" required>
            <input type="password" name="contraseña_confirmation" placeholder="Confirmar Contraseña" required>
            <input type="tel" name="telefono" placeholder="Teléfono" required>

  

            <input type="submit" value="Registrarse"> 
        </form>

        <p>¿Ya tienes cuenta? <a href="{{ route('login.form') }}">Inicia sesión aquí</a></p>
    </div>
</body>
</html>



