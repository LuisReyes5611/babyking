<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ropa | Baby Kings</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <header>
    <div class="logo">
      <h1>👑 Baby Kings</h1>
    </div>
    <nav>
      <ul>
        <li><a href="{{ route('inicio') }}">Inicio</a></li>
        
        <li><a href="#categorias">Categorías</a></li>
        <li><a href="#nosotros">Quiénes Somos</a></li>
        <li><a href="#contacto">Contacto</a></li>
      </ul>
    </nav>
  </header>

  <section class="banner-categoria">
    <h2>Ropa</h2>
    <p>Prendas suaves y cómodas que brindan confort y protección a tu bebé.</p>
  </section>

  <main class="productos">
    <div class="grid-productos">

      <div class="producto">
        <img src="{{ asset('img/body.jpg') }}" alt="Body Algodón Blanco">
        <h3>Body Algodón Blanco</h3>
        <p class="precio">$32.635,97</p>
        <p class="descripcion">Prendas cómodas y suaves diseñadas para proteger la piel sensible del bebé.</p>
        <p class="stock disponible">Disponible (38 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/pijama.jpg') }}" alt="Pijama Enteriza Estrellas">
        <h3>Pijama Enteriza Estrellas</h3>
        <p class="precio">$45.598,70</p>
        <p class="descripcion">Prendas cómodas y suaves diseñadas para proteger la piel sensible del bebé.</p>
        <p class="stock disponible">Disponible (42 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/gorro-guantes.jpg') }}" alt="Conjunto de Gorro y Guantes">
        <h3>Conjunto de Gorro y Guantes</h3>
        <p class="precio">$40.211,81</p>
        <p class="descripcion">Prendas cómodas y suaves diseñadas para proteger la piel sensible del bebé.</p>
        <p class="stock disponible">Disponible (17 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/medias.jpg') }}" alt="Medias Bebé">
        <h3>Medias Bebé</h3>
        <p class="precio">$13.813,22</p>
        <p class="descripcion">Prendas cómodas y suaves diseñadas para proteger la piel sensible del bebé.</p>
        <p class="stock disponible">Disponible (39 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/chaqueta.jpg') }}" alt="Chaqueta de Felpa">
        <h3>Chaqueta de Felpa</h3>
        <p class="precio">$12.820,11</p>
        <p class="descripcion">Prendas cómodas y suaves diseñadas para proteger la piel sensible del bebé.</p>
        <p class="stock disponible">Disponible (21 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/pantalon.jpg') }}" alt="Pantalón Suave">
        <h3>Pantalón Suave</h3>
        <p class="precio">$54.236,11</p>
        <p class="descripcion">Prendas cómodas y suaves diseñadas para proteger la piel sensible del bebé.</p>
        <p class="stock disponible">Disponible (24 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/camiseta.jpg') }}" alt="Camiseta Estampada">
        <h3>Camiseta Estampada</h3>
        <p class="precio">$43.916,00</p>
        <p class="descripcion">Prendas cómodas y suaves diseñadas para proteger la piel sensible del bebé.</p>
        <p class="stock disponible">Disponible (42 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/vestido.jpg') }}" alt="Vestido de Flores">
        <h3>Vestido de Flores</h3>
        <p class="precio">$22.812,38</p>
        <p class="descripcion">Prendas cómodas y suaves diseñadas para proteger la piel sensible del bebé.</p>
        <p class="stock disponible">Disponible (25 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/conjunto.jpg') }}" alt="Conjunto Deportivo">
        <h3>Conjunto Deportivo</h3>
        <p class="precio">$58.411,94</p>
        <p class="descripcion">Prendas cómodas y suaves diseñadas para proteger la piel sensible del bebé.</p>
        <p class="stock disponible">Disponible (49 unidades)</p>
      </div>

      <div class="producto">
        <img src="{{ asset('img/saco.jpg') }}" alt="Saco de Lana">
        <h3>Saco de Lana</h3>
        <p class="precio">$41.964,49</p>
        <p class="descripcion">Prendas cómodas y suaves diseñadas para proteger la piel sensible del bebé.</p>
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
            <a href="{{ route('biberones') }}">
                <img src="{{ asset('img/biberones.jpg') }}" alt="Biberones">
                <h3>Biberones</h3>
            </a>
        </div>
        <div class="categoria">
            <a href="{{ route('juguetes') }}">
                <img src="{{ asset('img/juguetes.jpg') }}" alt="Juguetes">
                <h3>Juguetes</h3>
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

  <footer>
    <div class="footer-content">
      <p>📍 Calle 123 #45-67, Bogotá, Colombia</p>
      <p>📞 +57 310 555 6789</p>
      <p>✉️ contacto@babykings.com</p>
    </div>
  </footer>
</body>
</html>
