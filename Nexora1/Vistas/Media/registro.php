<?php
session_start();
$db = "nexora";
$conexion = mysqli_connect("localhost", "root", "", $db)
    or die("Problemas al conectar con la Base de Datos");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nombre    = trim($_POST['nombre']);
  $correo    = trim($_POST['correo']);
  $telefono  = trim($_POST['telefono']);
  $direccion = trim($_POST['direccion']);
  $fechaN    = trim($_POST['fecha_nacimiento']);
  $ciudad    = trim($_POST['ciudad']);
  $password  = trim($_POST['password']);

  if ($nombre && $correo && $telefono && $direccion && $fechaN && $ciudad && $password) {
    // 1) Guardar en tabla usuario (correo y password)
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $sqlUsuario = "INSERT INTO usuario (correo_usuario, passw_usuario)
                   VALUES ('$correo', '$password_hash')";

    if (mysqli_query($conexion, $sqlUsuario)) {
      // id generado en tabla usuario
      $id_usuario = mysqli_insert_id($conexion);

      // 2) Guardar en tabla datos
      $sqlDatos = "INSERT INTO datos (id_usuario, direccion_usuario, telefono_usuario, nombre_usuario, fechaN_usuario, ciudad_usuario, rol_usuario)
                   VALUES ('$id_usuario', '$direccion', '$telefono', '$nombre', '$fechaN', '$ciudad', 'Cliente')";

      if (mysqli_query($conexion, $sqlDatos)) {
        $mensaje = "Registro exitoso. Ahora puede iniciar sesión.";
      } else {
        $mensaje = "Error al guardar datos personales: " . mysqli_error($conexion);
      }
    } else {
      $mensaje = "Error al guardar usuario: " . mysqli_error($conexion);
    }
  } else {
    $mensaje = "Todos los campos son obligatorios.";
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro - Nexora</title>
  <link rel="stylesheet" href="../Css/estilos.css">
</head>
<body>
  <header>
    <div class="logo">
      <img src="../Img/fullLogo.png" alt="Logo Nexora" style="width:300px; height:auto;">
    </div>
    <h1>NEXORA</h1>
    <p>Regístrate y forma parte de Nexora</p>
  </header>

  <nav class="menu-principal">
    <ul>
      <li><a href="index.php">Inicio</a></li>
      <li><a href="iniciarSesion.php">Iniciar Sesión</a></li>
      <li><a href="registro.php">Registro</a></li>
    </ul>
  </nav>

  <main class="page-center">
    <section class="contenido1">
      <h2>Crear cuenta</h2>
      <?php if(!empty($mensaje)) echo "<p>$mensaje</p>"; ?>
      <form action="" method="post" class="formulario">
        <label for="nombre">Nombre completo:</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="correo">Correo electrónico:</label>
        <input type="email" id="correo" name="correo" required>

        <label for="telefono">Teléfono:</label>
        <input type="tel" id="telefono" name="telefono" required>

        <label for="direccion">Dirección:</label>
        <input type="text" id="direccion" name="direccion" required>

        <label for="fecha_nacimiento">Fecha de nacimiento:</label>
        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>

        <label for="ciudad">Ciudad:</label>
        <input type="text" id="ciudad" name="ciudad" required>

        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Registrarse</button>
      </form>
    </section>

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
  <footer>
    <p>&copy; 2025 Nexora - Todos los derechos reservados.</p>
  </footer>
</body>
</html>
