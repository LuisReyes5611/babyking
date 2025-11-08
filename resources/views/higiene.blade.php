<!DOCTYPE html>

<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Higiene | Baby Kings</title>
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
    <h2>Higiene</h2>
    <p>Productos esenciales para mantener limpio, fresco y saludable a tu bebé.</p>
  </section>

  <main class="productos">
    <div class="grid-productos">


  <div class="producto casi-agotado">
    <img src="{{ asset('img/shampoo.jpg') }}" alt="Shampoo para Bebé">
    <h3>Shampoo para Bebé</h3>
    <p class="precio">$47.219,14</p>
    <p class="descripcion">Producto esencial para la limpieza y cuidado del bebé con fórmulas hipoalergénicas.</p>
    <p class="stock casi-agotado">Casi Agotado (6 unidades)</p>
  </div>

  <div class="producto">
    <img src="{{ asset('img/jabon.jpg') }}" alt="Jabón Líquido Neutro">
    <h3>Jabón Líquido Neutro</h3>
    <p class="precio">$51.576,04</p>
    <p class="descripcion">Producto esencial para la limpieza y cuidado del bebé con fórmulas hipoalergénicas.</p>
    <p class="stock disponible">Disponible (22 unidades)</p>
  </div>

  <div class="producto">
    <img src="{{ asset('img/toallitas.jpg') }}" alt="Toallitas Húmedas Huggies">
    <h3>Toallitas Húmedas Huggies</h3>
    <p class="precio">$14.596,26</p>
    <p class="descripcion">Producto esencial para la limpieza y cuidado del bebé con fórmulas hipoalergénicas.</p>
    <p class="stock disponible">Disponible (10 unidades)</p>
  </div>

  <div class="producto">
    <img src="{{ asset('img/crema.jpg') }}" alt="Crema para Rozaduras">
    <h3>Crema para Rozaduras</h3>
    <p class="precio">$45.444,15</p>
    <p class="descripcion">Producto esencial para la limpieza y cuidado del bebé con fórmulas hipoalergénicas.</p>
    <p class="stock disponible">Disponible (49 unidades)</p>
  </div>

  <div class="producto">
    <img src="{{ asset('img/aceite.jpg') }}" alt="Aceite Corporal Suave">
    <h3>Aceite Corporal Suave</h3>
    <p class="precio">$55.621,56</p>
    <p class="descripcion">Producto esencial para la limpieza y cuidado del bebé con fórmulas hipoalergénicas.</p>
    <p class="stock disponible">Disponible (20 unidades)</p>
  </div>

  <div class="producto">
    <img src="{{ asset('img/colonia.jpg') }}" alt="Colonia para Bebé">
    <h3>Colonia para Bebé</h3>
    <p class="precio">$50.214,47</p>
    <p class="descripcion">Producto esencial para la limpieza y cuidado del bebé con fórmulas hipoalergénicas.</p>
    <p class="stock disponible">Disponible (18 unidades)</p>
  </div>

  <div class="producto">
    <img src="{{ asset('img/cortaunas.jpg') }}" alt="Cortaúñas Infantil">
    <h3>Cortaúñas Infantil</h3>
    <p class="precio">$31.115,26</p>
    <p class="descripcion">Producto esencial para la limpieza y cuidado del bebé con fórmulas hipoalergénicas.</p>
    <p class="stock disponible">Disponible (20 unidades)</p>
  </div>

  <div class="producto">
    <img src="{{ asset('img/cepillo.jpg') }}" alt="Cepillo de Cabello Suave">
    <h3>Cepillo de Cabello Suave</h3>
    <p class="precio">$22.338,76</p>
    <p class="descripcion">Producto esencial para la limpieza y cuidado del bebé con fórmulas hipoalergénicas.</p>
    <p class="stock disponible">Disponible (47 unidades)</p>
  </div>

  <div class="producto">
    <img src="{{ asset('img/hisopos.jpg') }}" alt="Hisopos de Algodón">
    <h3>Hisopos de Algodón</h3>
    <p class="precio">$36.222,33</p>
    <p class="descripcion">Producto esencial para la limpieza y cuidado del bebé con fórmulas hipoalergénicas.</p>
    <p class="stock disponible">Disponible (47 unidades)</p>
  </div>

  <div class="producto">
    <img src="{{ asset('img/talco.jpg') }}" alt="Talco Natural">
    <h3>Talco Natural</h3>
    <p class="precio">$15.621,78</p>
    <p class="descripcion">Producto esencial para la limpieza y cuidado del bebé con fórmulas hipoalergénicas.</p>
    <p class="stock disponible">Disponible (47 unidades)</p>
  </div>

</div>

<section id="categorias" class="categorias">
  <h2>Más Categorías</h2>
  <div class="grid-categorias">
    <div class="categoria">
      <a href="{{ url('/panales') }}">
        <img src="{{ asset('img/panales.jpg') }}" alt="Pañales">
        <h3>Pañales</h3>
      </a>
    </div>
    <div class="categoria">
      <a href="{{ url('/biberones') }}">
        <img src="{{ asset('img/biberones.jpg') }}" alt="Biberones">
        <h3>Biberones</h3>
      </a>
    </div>
    <div class="categoria">
      <a href="{{ url('/juguetes') }}">
        <img src="{{ asset('img/juguetes.jpg') }}" alt="Juguetes">
        <h3>Juguetes</h3>
      </a>
    </div>
    <div class="categoria">
      <a href="{{ url('/ropa') }}">
        <img src="{{ asset('img/ropa.jpg') }}" alt="Ropa">
        <h3>Ropa</h3>
      </a>
    </div>
  </div>
</section>
```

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
