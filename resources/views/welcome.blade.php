<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baby Kings | Pañalera</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        html {
            scroll-behavior: smooth; /* Scroll suave */
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
      <h1>👑 Baby Kings</h1>
            
        </div>
        <nav>
            <ul>
                <li><a href="#inicio">Inicio</a></li>
                <li><a href="#categorias">Categorías</a></li>
                <li><a href="#nosotros">Quiénes Somos</a></li>
                <li><a href="#contacto">Contacto</a></li>
                <li><a href="{{ route('login') }}" class="btn-header">Iniciar Sesión</a></li>
                <li><a href="{{ route('register') }}" class="btn-header">Registrarse</a></li>
            </ul>
        </nav>
    </header>

    <!-- Sección de inicio -->
    <section id="inicio" class="hero">
        <div class="hero-content">
            <h2>Todo para el cuidado y felicidad de tu bebé</h2>
            <p>Productos de calidad, amor y confianza. Porque tu bebé merece lo mejor 💛</p>
            <a href="#categorias" class="btn">Ver productos</a>
        </div>
    </section>

    <!-- Sección de categorías -->
    <section id="categorias" class="categorias">
        <h2>Nuestras Categorías</h2>
        <div class="grid-categorias">
            <div class="categoria">
                <a href="#inicio">
                    <img src="{{ asset('img/panales.jpg') }}" alt="Pañales">
                    <h3>Pañales</h3>
                </a>
            </div>
            <div class="categoria">
                <a href="#inicio">
                    <img src="{{ asset('img/biberones.jpg') }}" alt="Biberones">
                    <h3>Biberones</h3>
                </a>
            </div>
            <div class="categoria">
                <a href="#inicio">
                    <img src="{{ asset('img/juguetes.jpg') }}" alt="Juguetes">
                    <h3>Juguetes</h3>
                </a>
            </div>
            <div class="categoria">
                <a href="#inicio">
                    <img src="{{ asset('img/ropa.jpg') }}" alt="Ropa">
                    <h3>Ropa</h3>
                </a>
            </div>
            <div class="categoria">
                <a href="#inicio">
                    <img src="{{ asset('img/higiene.jpg') }}" alt="Higiene">
                    <h3>Higiene</h3>
                </a>
            </div>
        </div>
    </section>

    <!-- Quiénes somos -->
    <section id="nosotros" class="nosotros">
        <h2>Quiénes Somos</h2>
        <p>
            En <strong>Baby Kings</strong> somos una pañalera dedicada a brindar los mejores productos 
            para tu bebé, con amor, cuidado y la mejor calidad del mercado.
        </p>
    </section>

    <!-- Footer -->
    <footer id="contacto">
        <div class="footer-content">
            <p>📍 Calle 123 #45-67, Bogotá, Colombia</p>
            <p>📞 +57 310 555 6789</p>
            <p>✉️ contacto@babykings.com</p>
        </div>
        <p class="copy">© 2025 Baby Kings. Todos los derechos reservados.</p>
    </footer>

</body>
</html>
