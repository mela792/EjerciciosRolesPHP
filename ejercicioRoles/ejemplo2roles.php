<?php
session_start();

/* 1) USUARIOS: {usuario, contrasena, rol} */
$USUARIOS = [
  ["usuario"=>"admin","contrasena"=>"admin123","rol"=>"admin"],
  ["usuario"=>"edit" ,"contrasena"=>"edit123" ,"rol"=>"editor"],
  ["usuario"=>"vico" ,"contrasena"=>"visi"    ,"rol"=>"visitante"],
  ["usuario"=>"lola" ,"contrasena"=>"profe"   ,"rol"=>"docente"],
  ["usuario"=>"paco" ,"contrasena"=>"alum"    ,"rol"=>"alumno"],
  ["usuario"=>"pj" ,"contrasena"=>"pj123","rol"=>"alumno"], 
  
];

/* 2) PERMISOS por ROL (panel se comprueba por permiso) */
$PERMISOS_ROL = [
  "admin" => [
    "gestionar_usuarios"=>true, "ver_informes"=>true, "configurar"=>true,
    "editar"=>true, "publicar"=>true, "ver_publico"=>true,
    "subir_tareas"=>true, "revisar_tareas"=>true,
    
  ],
  "editor" => ["editar"=>true,"publicar"=>true,"ver_publico"=>true],
  "visitante" => ["ver_publico"=>true],
  "docente" => ["editar"=>true,"revisar_tareas"=>true,"ver_publico"=>true],
  "alumno" => ["subir_tareas"=>true,"ver_publico"=>true],

];

function puede($rol,$permiso,$map){ return !empty($map[$rol][$permiso]); }

/*  3) LOGIN simple: usuario + contraseña*/
$err=null;
if($_SERVER["REQUEST_METHOD"]==="POST" && isset($_POST["usuario"],$_POST["contrasena"])){
  $u=trim($_POST["usuario"]); $p=(string)$_POST["contrasena"]; $ok=null;
  foreach($USUARIOS as $usr){ if($usr["usuario"]===$u && $usr["contrasena"]===$p){ $ok=$usr; break; } }
  if($ok){ $_SESSION["usuario"]=$ok["usuario"]; $_SESSION["rol"]=$ok["rol"]; header("Location: roles.php"); exit; }
  $err="Usuario o contraseña incorrectos";
}

/* 4) LOGOUT */
if(isset($_GET["logout"])){ session_unset(); session_destroy(); header("Location: roles.php"); exit; }

$usuario=$_SESSION["usuario"]??null; $rol=$_SESSION["rol"]??null;
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Login + Roles + Permisos</title></head>
<body>
<h1>Demo: Login + Roles + Permisos</h1>

<?php if(!$usuario): ?>
  <?php if($err): ?><p style="color:red"><?=htmlspecialchars($err)?></p><?php endif; ?>
  <form method="post">
    <label>Usuario</label><br><input name="usuario" required><br><br>
    <label>Contraseña</label><br><input type="password" name="contrasena" required><br><br>
    <button>Entrar</button>
  </form>
  <p><strong>Pruebas:</strong> admin/admin123 · edit/edit123 · vico/visi · lola/profe · paco/alum · mario/mod2025 · sara/help2025</p>

<?php else: ?>
  <p>Hola <strong><?=htmlspecialchars($usuario)?></strong> (rol: <?=htmlspecialchars($rol)?>) — <a href="?logout=1">Salir</a></p>
  <h2>Panel</h2>
  <ul>
    <?php if(puede($rol,"gestionar_usuarios",$PERMISOS_ROL)): ?><li>Gestionar usuarios</li><?php endif; ?>
    <?php if(puede($rol,"ver_informes",$PERMISOS_ROL)): ?><li>Ver informes</li><?php endif; ?>
    <?php if(puede($rol,"configurar",$PERMISOS_ROL)): ?><li>Configurar</li><?php endif; ?>
    <?php if(puede($rol,"editar",$PERMISOS_ROL)): ?><li>Crear/editar contenido</li><?php endif; ?>
    <?php if(puede($rol,"publicar",$PERMISOS_ROL)): ?><li>Publicar artículos</li><?php endif; ?>
    <?php if(puede($rol,"ver_publico",$PERMISOS_ROL)): ?><li>Ver contenido público</li><?php endif; ?>
    <?php if(puede($rol,"subir_tareas",$PERMISOS_ROL)): ?><li>Subir tareas (alumno)</li><?php endif; ?>
    <?php if(puede($rol,"revisar_tareas",$PERMISOS_ROL)): ?><li>Revisar tareas (docente)</li><?php endif; ?>
    <?php if(puede($rol,"moderar_comentarios",$PERMISOS_ROL)): ?><li>Moderar comentarios</li><?php endif; ?>
    <?php if(puede($rol,"gestionar_tickets",$PERMISOS_ROL)): ?><li>Gestionar tickets de soporte</li><?php endif; ?>
  </ul>
<?php endif; ?>
</body></html>
