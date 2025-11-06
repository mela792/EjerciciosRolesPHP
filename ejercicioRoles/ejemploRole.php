<?php
session_start();

$USUARIOS = array(
  array("usuario" => "admin",  "contrasena" => "admin123", "rol" => "admin"),
  array("usuario" => "edit",  "contrasena" => "edit123",   "rol" => "editor"),
  array("usuario" => "vico",   "contrasena" => "visi",     "rol" => "visitante"),
  array("usuario" => "lola",   "contrasena" => "profe",    "rol" => "docente"),
  array("usuario" => "paco",   "contrasena" => "alum",     "rol" => "alumno")
);


// Permisos por rol (true/false). Comprobaciones del panel se hacen por permiso, no por rol.
$PERMISOS_ROL = array(
  "admin" => array(
    "gestionar_usuarios" => true,
    "ver_informes"       => true,
    "configurar"         => true,
    "editar"             => true,
    "publicar"           => true,
    "ver_publico"        => true,
    "subir_tareas"       => true,
    "revisar_tareas"     => true
  ),
  "editor" => array(
    "gestionar_usuarios" => false,
    "ver_informes"       => false,
    "configurar"         => false,
    "editar"             => true,
    "publicar"           => true,
    "ver_publico"        => true,
    "subir_tareas"       => false,
    "revisar_tareas"     => false
  ),
  "visitante" => array(
    "ver_publico"        => true
  ),
  "docente" => array(
    "editar"             => true,
    "revisar_tareas"     => true,
    "ver_publico"        => true
  ),
  "alumno" => array(
    "subir_tareas"       => true,
    "ver_publico"        => true
  )
);

function puede($rol, $permiso, $PERMISOS_ROL) {
  return !empty($PERMISOS_ROL[$rol][$permiso]);
}

$err = null;
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["usuario"], $_POST["contrasena"])) {
  $u = trim($_POST["usuario"]);
  $p = (string)$_POST["contrasena"];

  $ok = null;
  foreach ($USUARIOS as $usr) {
    if ($usr["usuario"] === $u && $usr["contrasena"] === $p) { // simple para el ejercicio
      $ok = $usr;
      break;
    }
  }

  if ($ok) {
    $_SESSION["usuario"] = $ok["usuario"];
    $_SESSION["rol"]     = $ok["rol"];
    header("Location: roles.php"); // evitar re-envío del form
    exit;
  } else {
    $err = "Usuario o contraseña incorrectos";
  }
}

if (isset($_GET["logout"])) {
  session_unset();
  session_destroy();
  header("Location: roles.php");
  exit;
}

//ESTADO ACTUAL

$usuario = $_SESSION["usuario"] ?? null;
$rol     = $_SESSION["rol"]     ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login simple con permisos</title>
</head>
<body>
<h1>Demo simple: Login + Roles + Permisos</h1>

<?php if (!$usuario): ?>
  <?php if ($err): ?><p style="color:red"><?php echo htmlspecialchars($err); ?></p><?php endif; ?>

  <form method="post" action="">
    <label>Usuario:</label><br>
    <input type="text" name="usuario" required><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="contrasena" required><br><br>

    <button type="submit">Entrar</button>
  </form>

  <p><strong>Usuarios de prueba:</strong><br>
    admin/admin123 • edith/ed2025 • vico/visi • lola/profe • paco/alum
  </p>

<?php else: ?>
  <p>Hola, <strong><?php echo htmlspecialchars($usuario); ?></strong> (rol: <?php echo htmlspecialchars($rol); ?>)
     — <a href="?logout=1">Cerrar sesión</a></p>

  <h2>Panel</h2>
  <ul>
    <?php if (puede($rol, "gestionar_usuarios", $PERMISOS_ROL)): ?>
      <li>Gestionar usuarios</li>
    <?php endif; ?>

    <?php if (puede($rol, "ver_informes", $PERMISOS_ROL)): ?>
      <li>Ver informes</li>
    <?php endif; ?>

    <?php if (puede($rol, "configurar", $PERMISOS_ROL)): ?>
      <li> Configurar la aplicación</li>
    <?php endif; ?>

    <?php if (puede($rol, "editar", $PERMISOS_ROL)): ?>
      <li>Crear/editar contenido</li>
    <?php endif; ?>

    <?php if (puede($rol, "publicar", $PERMISOS_ROL)): ?>
      <li>Publicar artículos</li>
    <?php endif; ?>

    <?php if (puede($rol, "ver_publico", $PERMISOS_ROL)): ?>
      <li>Ver contenido público</li>
    <?php endif; ?>

    <?php if (puede($rol, "subir_tareas", $PERMISOS_ROL)): ?>
      <li>Subir tareas (alumno)</li>
    <?php endif; ?>

    <?php if (puede($rol, "revisar_tareas", $PERMISOS_ROL)): ?>
      <li>Revisar tareas (docente)</li>
    <?php endif; ?>
  </ul>
<?php endif; ?>
</body>
</html>
