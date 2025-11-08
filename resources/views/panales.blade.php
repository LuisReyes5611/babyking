<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pañales | Baby Kings</title>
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
    <h2>Pañales</h2>
    <p>Encuentra los mejores pañales para mantener cómodo y seco a tu bebé.</p>
  </section>

  <main class="productos">
    <div class="grid-productos">

      <div class="producto">
    <a href="{{ route('producto.ver', 1) }}">
        <img src="{{ asset('img/panales1.jpg') }}" alt="Pañales Huggies Etapa 1">
        <h3>Pañales Huggies Etapa 1</h3>
        <p class="precio">$42.840,69</p>
        <p class="descripcion">Pañales suaves, absorbentes y cómodos ideales para el cuidado diario del bebé.</p>
        <p class="stock disponible">Disponible (28 unidades)</p>
    </a>
</div>


      <div class="producto agotado">
        <img src="{{ asset('img/panales2.jpg') }}" alt="Pañales Pampers Premium">
        <h3>Pañales Pampers Premium</h3>
        <p class="precio">$22.202,57</p>
        <p class="descripcion">Pañales suaves, absorbentes y cómodos ideales para el cuidado diario del bebé.</p>
        <p class="stock agotado">Agotado</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/panales3.jpg') }}" alt="Pañales Winny Sensitive">
        <h3>Pañales Winny Sensitive</h3>
        <p class="precio">$52.098,10</p>
        <p class="descripcion">Pañales suaves, absorbentes y cómodos ideales para el cuidado diario del bebé.</p>
        <p class="stock disponible">Disponible (16 unidades)</p>
      </div>

      <div class="producto agotado">
        <img src="{{ asset('img/panales4.jpg') }}" alt="Pañales Pequeñín Natural">
        <h3>Pañales Pequeñín Natural</h3>
        <p class="precio">$17.596,59</p>
        <p class="descripcion">Pañales suaves, absorbentes y cómodos ideales para el cuidado diario del bebé.</p>
        <p class="stock agotado">Agotado</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/panales5.jpg') }}" alt="Pañales BabySec Ultra">
        <h3>Pañales BabySec Ultra</h3>
        <p class="precio">$58.750,32</p>
        <p class="descripcion">Pañales suaves, absorbentes y cómodos ideales para el cuidado diario del bebé.</p>
        <p class="stock disponible">Disponible (23 unidades)</p>
      </div>

      <div class="producto casi-agotado">
        <img src="{{ asset('img/panales6.jpg') }}" alt="Pañales Ecológicos BioBaby">
        <h3>Pañales Ecológicos BioBaby</h3>
        <p class="precio">$37.827,85</p>
        <p class="descripcion">Pañales suaves, absorbentes y cómodos ideales para el cuidado diario del bebé.</p>
        <p class="stock casi-agotado">Casi Agotado (8 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/panales7.jpg') }}" alt="Pañales Pampers Active Baby">
        <h3>Pañales Pampers Active Baby</h3>
        <p class="precio">$22.030,11</p>
        <p class="descripcion">Pañales suaves, absorbentes y cómodos ideales para el cuidado diario del bebé.</p>
        <p class="stock disponible">Disponible (7 unidades)</p>
      </div>

      <div class="producto casi-agotado">
        <img src="{{ asset('img/panales8.jpg') }}" alt="Pañales Winny Gold">
        <h3>Pañales Winny Gold</h3>
        <p class="precio">$22.637,39</p>
        <p class="descripcion">Pañales suaves, absorbentes y cómodos ideales para el cuidado diario del bebé.</p>
        <p class="stock casi-agotado">Casi Agotado (6 unidades)</p>
      </div>

      <div class="producto casi-agotado">
        <img src="{{ asset('img/panales9.jpg') }}" alt="Pañales Huggies Natural Care">
        <h3>Pañales Huggies Natural Care</h3>
        <p class="precio">$37.810,50</p>
        <p class="descripcion">Pañales suaves, absorbentes y cómodos ideales para el cuidado diario del bebé.</p>
        <p class="stock casi-agotado">Casi Agotado (9 unidades)</p>
      </div>

      <div class="producto casi-agotado">
        <img src="{{ asset('img/panales10.jpg') }}" alt="Pañales Baby Fresh Día y Noche">
        <h3>Pañales Baby Fresh Día y Noche</h3>
        <p class="precio">$45.212,40</p>
        <p class="descripcion">Pañales suaves, absorbentes y cómodos ideales para el cuidado diario del bebé.</p>
        <p class="stock casi-agotado">Casi Agotado (2 unidades)</p>
      </div>

    </div>

  <section id="categorias" class="categorias">
    <h2>Más Categorías</h2>
    <div class="grid-categorias">
       
        <div class="categoria">
            <a href="{{ route('biberones') }}">
                <img src="{{ asset('img/biberones.jpg') }}" alt="Biberones">
            </a>
            <h3>Biberones</h3>
        </div>
        <div class="categoria">
            <a href="{{ route('juguetes') }}">
                <img src="{{ asset('img/juguetes.jpg') }}" alt="Juguetes">
            </a>
            <h3>Juguetes</h3>
        </div>
        <div class="categoria">
            <a href="{{ route('ropa') }}">
                <img src="{{ asset('img/ropa.jpg') }}" alt="Ropa">
            </a>
            <h3>Ropa</h3>
        </div>
        <div class="categoria">
            <a href="{{ route('higiene') }}">
                <img src="{{ asset('img/higiene.jpg') }}" alt="Higiene">
            </a>
            <h3>Higiene</h3>
        </div>
    </div>
</section>

  </main>

  <footer>
    <div class="footer-content">
      <p>📍 Calle 123 #45-67, Bogotá, Colombia</p>
      <p>📞 +57 310 555 6789</p>
      <p>✉️ contacto@babykings.com</p>
    </div>
  </footer>
</body>
</html>
