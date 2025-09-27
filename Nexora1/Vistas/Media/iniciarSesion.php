<?php
session_start();
$db = "nexora";
$conexion = mysqli_connect("localhost", "root", "", $db) 
    or die("Problemas al conectar con la Base de Datos");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $correo   = trim($_POST['correo']);
  $password = trim($_POST['password']);

  if ($correo && $password) {
    // Buscar en tabla usuario
    $sql = "SELECT * FROM usuario WHERE correo_usuario='$correo' LIMIT 1";
    $resultado = mysqli_query($conexion, $sql);

    if (mysqli_num_rows($resultado) > 0) {
      $usuario = mysqli_fetch_assoc($resultado);

      // Verificar contraseña
      if (password_verify($password, $usuario['passw_usuario'])) {

        // Traer datos adicionales desde tabla datos
        $id_usuario = $usuario['id_usuario'];
        $sqlDatos = "SELECT * FROM datos WHERE id_usuario='$id_usuario' LIMIT 1";
        $resDatos = mysqli_query($conexion, $sqlDatos);
        $datos = mysqli_fetch_assoc($resDatos);

        // Guardar datos en sesión
        $_SESSION['usuario_id'] = $id_usuario;
        $_SESSION['usuario_correo'] = $usuario['correo_usuario'];
        $_SESSION['usuario_nombre'] = $datos['nombre_usuario'] ?? '';

        header("Location: index.php");
        exit();
      } else {
        $mensaje = "Contraseña incorrecta.";
      }
    } else {
      $mensaje = "No existe un usuario con ese correo.";
    }
  } else {
    $mensaje = "Debe llenar todos los campos.";
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión - Nexora</title>
  <link rel="stylesheet" href="../Css/estilos.css">
</head>
<body>
  <header>
    <div class="logo">
      <img src="../Img/fullLogo.png" alt="Logo Nexora" style="width:300px; height:auto;">
    </div>
    <h1>NEXORA</h1>
    <p>Inicia sesión en tu cuenta</p>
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
      <h2>Iniciar Sesión</h2>
      <?php if(!empty($mensaje)) echo "<p style='color:red;'>$mensaje</p>"; ?>
      <form action="" method="post" class="formulario">
        <label for="correo">Correo electrónico:</label>
        <input type="email" id="correo" name="correo" required>

        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Entrar</button>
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
