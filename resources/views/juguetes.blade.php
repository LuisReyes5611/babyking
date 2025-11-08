<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Juguetes | Baby Kings</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <header>
    <div class="logo">
      <h1>👑 Baby Kings</h1>
    </div>
    <nav>
      <ul>
         <li><a href="{{ url('/') }}">Inicio</a></li>
       
        <li><a href="#categorias">Categorías</a></li>
        <li><a href="#nosotros">Quiénes Somos</a></li>
        <li><a href="#contacto">Contacto</a></li>
      </ul>
    </nav>
  </header>

  <section class="banner-categoria">
    <h2>Juguetes</h2>
    <p>Juguetes seguros, educativos y divertidos para estimular el desarrollo de tu bebé.</p>
  </section>

  <main class="productos">
    <div class="grid-productos">

      <div class="producto">
        <img src="{{ asset('img/sonajero.jpg') }}" alt="Sonajero de Animales">
        <h3>Sonajero de Animales</h3>
        <p class="precio">$59.224,50</p>
        <p class="descripcion">Juguete seguro y educativo que estimula el desarrollo sensorial del bebé.</p>
        <p class="stock disponible">Disponible (34 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/pelota.jpg') }}" alt="Pelota Sensorial">
        <h3>Pelota Sensorial</h3>
        <p class="precio">$28.154,79</p>
        <p class="descripcion">Juguete seguro y educativo que estimula el desarrollo sensorial del bebé.</p>
        <p class="stock disponible">Disponible (44 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/bloques.jpg') }}" alt="Bloques de Construcción">
        <h3>Bloques de Construcción</h3>
        <p class="precio">$50.621,48</p>
        <p class="descripcion">Juguete seguro y educativo que estimula el desarrollo sensorial del bebé.</p>
        <p class="stock disponible">Disponible (26 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/muneco.jpg') }}" alt="Muñeco de Tela Suave">
        <h3>Muñeco de Tela Suave</h3>
        <p class="precio">$47.693,74</p>
        <p class="descripcion">Juguete seguro y educativo que estimula el desarrollo sensorial del bebé.</p>
        <p class="stock disponible">Disponible (25 unidades)</p>
      </div>

      <div class="producto casi-agotado">
        <img src="{{ asset('img/gimnasio.jpg') }}" alt="Gimnasio de Actividades">
        <h3>Gimnasio de Actividades</h3>
        <p class="precio">$53.111,03</p>
        <p class="descripcion">Juguete seguro y educativo que estimula el desarrollo sensorial del bebé.</p>
        <p class="stock casi-agotado">Casi Agotado (2 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/carrito.jpg') }}" alt="Carrito de Madera">
        <h3>Carrito de Madera</h3>
        <p class="precio">$45.193,71</p>
        <p class="descripcion">Juguete seguro y educativo que estimula el desarrollo sensorial del bebé.</p>
        <p class="stock disponible">Disponible (22 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/libro.jpg') }}" alt="Libro de Tela">
        <h3>Libro de Tela</h3>
        <p class="precio">$17.851,52</p>
        <p class="descripcion">Juguete seguro y educativo que estimula el desarrollo sensorial del bebé.</p>
        <p class="stock disponible">Disponible (35 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/mordedor.jpg') }}" alt="Juguete Mordedor">
        <h3>Juguete Mordedor</h3>
        <p class="precio">$46.307,16</p>
        <p class="descripcion">Juguete seguro y educativo que estimula el desarrollo sensorial del bebé.</p>
        <p class="stock disponible">Disponible (12 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/aro.jpg') }}" alt="Aro de Apilamiento">
        <h3>Aro de Apilamiento</h3>
        <p class="precio">$48.774,87</p>
        <p class="descripcion">Juguete seguro y educativo que estimula el desarrollo sensorial del bebé.</p>
        <p class="stock disponible">Disponible (50 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/muneca.jpg') }}" alt="Muñeca Musical">
        <h3>Muñeca Musical</h3>
        <p class="precio">$56.741,95</p>
        <p class="descripcion">Juguete seguro y educativo que estimula el desarrollo sensorial del bebé.</p>
        <p class="stock disponible">Disponible (39 unidades)</p>
      </div>

    </div>

    <section id="categorias" class="categorias">
      <h2>Más Categorías</h2>
      <div class="grid-categorias">
        <div class="categoria">
          <a href="{{ route('panales') }}">
            <img src="{{ asset('img/panales.jpg') }}" alt="Pañales">
            <h3>Pañales</h3>
          </a>
        </div>
        <div class="categoria">
          <a href="{{ route('biberones') }}">
            <img src="{{ asset('img/biberones.jpg') }}" alt="Biberones">
            <h3>Biberones</h3>
          </a>
        </div>
        <div class="categoria">
          <a href="{{ route('ropa') }}">
            <img src="{{ asset('img/ropa.jpg') }}" alt="Ropa">
            <h3>Ropa</h3>
          </a>
        </div>
        <div class="categoria">
          <a href="{{ route('higiene') }}">
            <img src="{{ asset('img/higiene.jpg') }}" alt="Higiene">
            <h3>Higiene</h3>
          </a>
        </div>
      </div>
    </section>

  </main>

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

