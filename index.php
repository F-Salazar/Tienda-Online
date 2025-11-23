<?php 
  session_start();
  if(!isset($_SESSION['usuario'])){
    echo '
      <script>
        alert("Debes iniciar sesion para poder realizar compras");
      </script>
    ';
    /*session_destroy();*/
  }

  include("javascript/data.php");
   $productos = $products;
   $productosPopulares = mostPopularProducts();
   
  require 'php/conexion.php';
  
  $db= new database();
  $con= $db->conectar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/styles.css" />
  <title>F-Proyect</title>
</head>

<body>
  <header class="header">
    <nav class="nav container">
      <img class="nav__img" src="recursos/FProyect.png" />
      <div class="nav__menu">
        <a class="nav__link" href="index.php"><img src="recursos/Home.png" />Home</a>
        <a class="nav__link nav__link--icon" href="#">
          <img src="recursos/carrito.png" id="open" /><span class="nav__span" id="icon-span"></span></a>
          <a class="nav__link" href="html/index.html"><img src="recursos/Profile.png" />
          <?php if(!isset($_SESSION['usuario'])){
            echo 'Iniciar Sesion'; }
            else{
              echo 'Cerrar Sesion';
              session_destroy();
            }
          ?>
        </a>
        <div class="overlay"></div>
      </div>
    </nav>
  </header>
  <section class="hero container">
    <div class="info">
      <h1 class="info__h1">Actulizate con Tecnología de punta</h1>
      <h3 class="info__h3">y disfruta como nunca.</h3>
      <p class="info__p">
        Actualizate con los ultimos dispositivos electronicos.
      </p>
      <a href="#productos">
        <button class="info__button">VER MÁS</button>
      </a>
    </div>
    <div class="images">
      <div class="images__1">
        <img src="recursos/tecnologia.webp" alt="Pizza " />
      </div>
  </section>
  <section class="categories container">
    <div class="categories__cards">
      <div class="card card--category box-shadow active">
        <img class="card__icon" src="recursos/recomendados.webp" alt="Foto de categoria" />
        <p class="card__name">Recomendados</p>
        <div class="line-gradient"></div>
      </div>
      <div class="card card--category box-shadow" data-category="monitores">
        <img class="card__icon" src="recursos/monitores.png" data-category="monitores" alt="Foto de categoria" />
        <p class="card__name" data-category="monitores">Monitores</p>
        <div class="line-gradient"></div>
      </div>
      <div class="card card--category box-shadow" data-category="escritorio">
        <img class="card__icon" src="recursos/escritorio.png" data-category="escritorio" alt="Foto de categoria" />
        <p class="card__name" data-category="escritorio">PC Escritorio</p>
        <div class="line-gradient"></div>
      </div>
      <div class="card card--category box-shadow" data-category="perefericos">
        <img class="card__icon" src="recursos/perefericos.png" data-category="perefericos" alt="Foto de categoria" />
        <p class="card__name" data-category="perefericos">Perefericos</p>
        <div class="line-gradient"></div>
      </div>
      <div class="card card--category box-shadow" data-category="wraps">
        <img class="card__icon" src="recursos/portatiles.webp" data-category="wraps" alt="Foto de categoria" />
        <p class="card__name" data-category="wraps">Portatiles</p>
        <div class="line-gradient"></div>
      </div>
    </div>
  </section>
  <main class="pizzas container">
    <?php //<h2 class="pizzas__title">Las mas populares</h2> ?>
    <div class="products__cards" id="productos">
    </div>
  </main>
  <footer class="footer container">
    <div class="footer__links">
      <a class="footer__a" href="#">|Términos de Uso|</a>
      <a class="footer__a" href="#">|Trabajá con Nosotros|</a>
      <a class="footer__a" href="#">|Soporte|</a>
    </div>
    <p class="footer__p">
      modificado By <span class="footer__span">Fran Salazar</span>
    </p>
  </footer>
  <!-- Carrito de compras  -->
  <div class="cart" id="cart">
    <span class="btn btn--close" id="close">X</span>
    <span class="cart__heading">Tus Productos:</span>
    <div class="cart__main">
    </div>
    <div class="cart-total">
      <p>Total:</p>
      <span class="total"> 0.00 $</span>
    </div>
    <div class="btn-contain">
      <button class="btn-buy btn">Comprar</button>
      <button class="btn-delete btn">Vaciar carrito</button>
    </div>
  </div>
  <div class="add-modal"></div>
  </div>
  <?php echo '<script src="javascript/data.js"></script>'; ?>
  <?php echo '<script src="javascript/main.js"></script>'; ?>
</body>

</html>

<!--codigo para llamar a los productos
<?php foreach ($productosPopulares as $producto) { ?>
    <div class="producto">
        <img src="<?php echo $producto['img']; ?>" alt="<?php echo $producto['name']; ?>">
        <h2><?php echo $producto['name']; ?></h2>
        <p><?php echo $producto['desc']; ?></p>
        <p>Precio: $<?php echo $producto['price']; ?></p>
    </div>
<?php } ?>-->