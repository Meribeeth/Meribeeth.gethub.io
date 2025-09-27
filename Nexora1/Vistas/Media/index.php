<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nexora - Venta de Teléfonos Celulares</title>
  <link rel="stylesheet" href="../Css/estilos.css">
</head>
<body>
  <!-- ENCABEZADO -->
  <header>
    <div class="logo">
      <img src="../Img/fullLogo.png" alt="Logo Nexora" style="width:300px; height:auto;">
    </div>
    <h1>NEXORA</h1>
    <h2>La mejor tecnología en tus manos</h2>
  </header>

  <!-- MENÚ PRINCIPAL -->
  <nav class="menu-principal">
    <ul>
      <li><a href="index.php">Inicio</a></li>
      <li><a href="#">Ayuda</a></li>
      <li><a href="#">Ofertas</a></li>

      <?php if(isset($_SESSION['usuario_id'])): ?>
        <li><a href="#">Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></a></li>
        <li><a href="logout.php">Cerrar Sesión</a></li>
      <?php else: ?>
        <li><a href="iniciarSesion.php">Inicia Sesión</a></li>
        <li><a href="registro.php">Registro</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <!-- CONTENIDO PRINCIPAL -->
  <main>
    <section class="contenido">
      <?php if(isset($_SESSION['usuario_id'])): ?>
        <h2>¡Hola <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>!</h2>
        <p>Nos alegra verte de nuevo en Nexora. Explora nuestras ofertas exclusivas para ti.</p>
      <?php else: ?>
        <h2>Bienvenido a Nexora</h2>
        <p>Encuentra los mejores teléfonos celulares al mejor precio.</p>
        <p>Últimos lanzamientos y tecnología de punta en un solo lugar.</p>
      <?php endif; ?>

      <p><strong>Fecha actual:</strong> <?php echo date("d/m/Y"); ?></p>

      <h3>Integrantes:</h3>
      <p>Ángel Aquiles Vázquez Gómez</p>
      <p>Amanda Meribeth Flemate Hernández</p>

      <h3>Objetivos de Nexora</h3>
      <ul>
        <li>Ofrecer dispositivos móviles de última generación con precios competitivos.</li>
        <li>Garantizar un excelente servicio al cliente antes, durante y después de la compra.</li>
        <li>Ampliar nuestra presencia en el mercado nacional e internacional.</li>
        <li>Promover la innovación tecnológica y el acceso universal a la comunicación móvil.</li>
      </ul>

      <h3>Nuestra Historia</h3>
      <p>
        Nexora nació en 2025 como un pequeño emprendimiento dedicado a la venta de teléfonos celulares en línea. 
        Gracias a la confianza de nuestros clientes y la calidad de nuestros productos, logramos crecer rápidamente 
        y abrir nuestras primeras sucursales físicas en distintas ciudades.  
        Hoy somos una marca reconocida por ofrecer tecnología de punta, precios accesibles y un servicio personalizado 
        que se adapta a las necesidades de cada cliente.
      </p>
    </section>

    <!-- MENÚ INTERNO LATERAL -->
    <aside class="menu-lateral">
      <h3>Menú Interno</h3>
      <ul>
        <li><a href="index.php">Inicio</a></li>
        <?php if(isset($_SESSION['usuario_id'])): ?>
          <li><a href="#">Mi Perfil</a></li>
          <li><a href="logout.php">Cerrar Sesión</a></li>
        <?php else: ?>
          <li><a href="iniciarSesion.php">Iniciar Sesión</a></li>
          <li><a href="registro.php">Registro</a></li>
        <?php endif; ?>
        <li><a href="#">Contacto</a></li>
      </ul>
    </aside>
  </main>

  <!-- PIE DE PÁGINA -->
  <footer>
    <p>&copy; 2025 Nexora. Todos los derechos reservados. Col. Jorge Obispo Call.Chimalchuacan N.#20 CP.98615 Tel:4921362780</p>
    <div class="redes-sociales">
      <a href="#" target="_blank">
        <img src="../Img/facebook.png" alt="Facebook">
      </a>
      <a href="#" target="_blank">
        <img src="../Img/instagram.png" alt="Instagram">
      </a>
      <a href="#" target="_blank">
        <img src="../Img/tiktok.png" alt="TikTok">
      </a>
      <a href="#" target="_blank">
        <img src="../Img/whatsapp.png" alt="WhatsApp">
      </a>
    </div>
  </footer>
</body>
</html>
