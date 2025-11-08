<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biberones | Baby Kings</title>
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
    <h2>Biberones</h2>
    <p>Descubre nuestra variedad de biberones diseñados para la comodidad y bienestar de tu bebé.</p>
  </section>

  <main class="productos">
    <div class="grid-productos">

      <div class="producto">
        <img src="{{ asset('img/biberon1.jpg') }}" alt="Biberón Avent Anticólico">
        <h3>Biberón Avent Anticólico</h3>
        <p class="precio">$48.219,21</p>
        <p class="descripcion">Biberón con diseño ergonómico y sistema anticólico para reducir gases e incomodidad.</p>
        <p class="stock disponible">Disponible (38 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/biberon2.jpg') }}" alt="Biberón Nuk Classic">
        <h3>Biberón Nuk Classic</h3>
        <p class="precio">$15.501,88</p>
        <p class="descripcion">Biberón con diseño ergonómico y sistema anticólico para reducir gases e incomodidad.</p>
        <p class="stock disponible">Disponible (32 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/biberon3.jpg') }}" alt="Biberón Dr. Brown’s">
        <h3>Biberón Dr. Brown’s</h3>
        <p class="precio">$17.291,86</p>
        <p class="descripcion">Biberón con diseño ergonómico y sistema anticólico para reducir gases e incomodidad.</p>
        <p class="stock disponible">Disponible (15 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/biberon4.jpg') }}" alt="Biberón Tommee Tippee">
        <h3>Biberón Tommee Tippee</h3>
        <p class="precio">$41.258,54</p>
        <p class="descripcion">Biberón con diseño ergonómico y sistema anticólico para reducir gases e incomodidad.</p>
        <p class="stock disponible">Disponible (45 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/biberon5.jpg') }}" alt="Biberón Chicco Natural">
        <h3>Biberón Chicco Natural</h3>
        <p class="precio">$43.027,55</p>
        <p class="descripcion">Biberón con diseño ergonómico y sistema anticólico para reducir gases e incomodidad.</p>
        <p class="stock disponible">Disponible (28 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/biberon6.jpg') }}" alt="Biberón Mam Easy Start">
        <h3>Biberón Mam Easy Start</h3>
        <p class="precio">$46.137,70</p>
        <p class="descripcion">Biberón con diseño ergonómico y sistema anticólico para reducir gases e incomodidad.</p>
        <p class="stock disponible">Disponible (16 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/biberon7.jpg') }}" alt="Biberón Suavinex Premium">
        <h3>Biberón Suavinex Premium</h3>
        <p class="precio">$31.615,58</p>
        <p class="descripcion">Biberón con diseño ergonómico y sistema anticólico para reducir gases e incomodidad.</p>
        <p class="stock disponible">Disponible (37 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/biberon8.jpg') }}" alt="Biberón Evenflo Clásico">
        <h3>Biberón Evenflo Clásico</h3>
        <p class="precio">$19.623,15</p>
        <p class="descripcion">Biberón con diseño ergonómico y sistema anticólico para reducir gases e incomodidad.</p>
        <p class="stock disponible">Disponible (43 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/biberon9.jpg') }}" alt="Biberón Philips Avent Vidrio">
        <h3>Biberón Philips Avent Vidrio</h3>
        <p class="precio">$39.711,58</p>
        <p class="descripcion">Biberón con diseño ergonómico y sistema anticólico para reducir gases e incomodidad.</p>
        <p class="stock disponible">Disponible (30 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/biberon10.jpg') }}" alt="Biberón Pigeon Soft Touch">
        <h3>Biberón Pigeon Soft Touch</h3>
        <p class="precio">$47.384,19</p>
        <p class="descripcion">Biberón con diseño ergonómico y sistema anticólico para reducir gases e incomodidad.</p>
        <p class="stock disponible">Disponible (27 unidades)</p>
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
          <a href="{{ route('juguetes') }}">
            <img src="{{ asset('img/juguetes.jpg') }}" alt="Juguetes">
            <h3>Juguetes</h3>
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
