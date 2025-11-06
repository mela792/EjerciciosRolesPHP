<?php
session_start();

// usuarios creado cada uno con un rol distinto 
if (!isset($_SESSION['USUARIOS'])) {
  $_SESSION['USUARIOS'] = [
    ["usuario"=>"admin","contrasena"=>"admin123","rol"=>"admin"],
    ["usuario"=>"jefe","contrasena"=>"jefe123","rol"=>"editor"],
    ["usuario"=>"melao","contrasena"=>"melao123","rol"=>"alumno"],
    ["usuario"=>"marcus","contrasena"=>"marcus123","rol"=>"visitante"],
    ["usuario"=>"alfonso","contrasena"=>"alfonso123","rol"=>"docente"],
    ["usuario"=>"pj" ,"contrasena"=>"pj123","rol"=>"alumno"]
  ];
}
if (!isset($_SESSION['PERMISOS'])) {
  $_SESSION['PERMISOS'] = [
    "admin" => [
      "gestionar_usuarios"=>true, 
      "ver_informes"=>true, 
      "configurar"=>true,
      "editar"=>true, 
      "publicar"=>true, 
      "ver_publico"=>true,
      "subir_tareas"=>true, 
      "revisar_tareas"=>true,
      "anadir_usuario"=>true, 
      "buscar_usuario"=>true, 
      "modificar_permisos"=>true
    ],
    "editor" => [
        "editar"=>true,
        "publicar"=>true,
        "ver_publico"=>true,
        "buscar_usuario"=>true
    ],
    "visitante" => [
        "ver_publico"=>true
    ],
    "docente" => [
        "editar"=>true,
        "revisar_tareas"=>true,
        "ver_publico"=>true,
        "buscar_usuario"=>true
    ],
    "alumno" => [
        "subir_tareas"=>true,
        "ver_publico"=>true
    ]
  ];
}

$USUARIOS = &$_SESSION['USUARIOS'];
$PERMISOS = &$_SESSION['PERMISOS'];


function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function puede($rol,$perm){ global $PERMISOS; return !empty($PERMISOS[$rol][$perm]); }

/* Punto 2- Bienvenida a los usuarios */
function bienvenido($usuario,$rol){
  echo '<div style="padding:8px;border:1px solid #ddd;border-radius:8px;margin:10px 0;background:#f6f6f6">';
  echo '👋 Bienvenido/a <strong>'.h($usuario).'</strong> (rol: <em>'.h($rol).'</em>)';
  echo '</div>';
}

/* Punto 3-Añadir usuario */
function vista_anadir_usuario(){
  echo '<h3>Añadir usuario</h3>';
  echo '<form method="post" action="?action=anadir_usuario">';
  echo '<label>Usuario</label><br><input name="nuevo_usuario" required><br><br>';
  echo '<label>Contraseña</label><br><input name="nueva_contrasena" required><br><br>';
  echo '<label>Rol</label><br><input name="nuevo_rol" required placeholder="admin, editor, alumno..."><br><br>';
  echo '<button type="submit">Crear</button></form>';
}
function post_anadir_usuario(){
  global $USUARIOS;
  $u=trim($_POST['nuevo_usuario']??''); $c=(string)($_POST['nueva_contrasena']??''); $r=trim($_POST['nuevo_rol']??'');
  if($u===''||$c===''||$r===''){ echo '<p style="color:#c00">Datos incompletos.</p>'; return; }
  foreach($USUARIOS as $x){ if($x['usuario']===$u){ echo '<p style="color:#c00">Ya existe ese usuario.</p>'; return; } }
  $USUARIOS[]=["usuario"=>$u,"contrasena"=>$c,"rol"=>$r];
  echo '<p style="color:green">Creado <strong>'.h($u).'</strong> con rol <strong>'.h($r).'</strong>.</p>';
}

/* Punto 4-Buscar a los usuario */
function vista_buscar_usuario(){
  echo '<h3>Buscar usuario</h3>';
  echo '<form method="get"><input type="hidden" name="action" value="buscar_usuario">';
  echo '<input name="q" placeholder="usuario..." required> <button>Buscar</button></form>';
  if(isset($_GET['q'])){
    global $USUARIOS; $q=trim($_GET['q']); $hit=null;
    foreach($USUARIOS as $u){ if($u['usuario']===$q){ $hit=$u; break; } }
    if($hit){
      echo '<div style="margin-top:8px;padding:8px;border:1px solid #ddd;border-radius:6px">';
      echo '<strong>Usuario:</strong> '.h($hit['usuario']).'<br>';
      echo '<strong>Contraseña:</strong> '.h($hit['contrasena']).'<br>';
      echo '<strong>Rol:</strong> '.h($hit['rol']).'</div>';
    }else{
      echo '<p style="color:#c00;margin-top:8px">No encontrado.</p>';
    }
  }
}

/* Punto 5-Modificar permisos */
function vista_modificar_permisos(){
  global $PERMISOS;
  $roles=array_keys($PERMISOS);
  $sel=$_GET['rol_sel']??$roles[0];
  $todos=[];
  foreach($PERMISOS as $r=>$ps){ $todos=array_unique(array_merge($todos,array_keys($ps))); }
  sort($todos);

  echo '<h3>Modificar permisos</h3>';
  echo '<form method="get"><input type="hidden" name="action" value="modificar_permisos">';
  echo '<label>Rol</label> <select name="rol_sel" onchange="this.form.submit()">';
  foreach($roles as $r){ echo '<option value="'.h($r).'"'.($sel===$r?' selected':'').'>'.h($r).'</option>'; }
  echo '</select></form>';

  echo '<form method="post" action="?action=modificar_permisos&rol_sel='.urlencode($sel).'">';
  echo '<table cellpadding="6" style="margin-top:8px;border:1px solid #ddd;border-radius:6px">';
  foreach($todos as $perm){
    $chk=!empty($PERMISOS[$sel][$perm])?'checked':'';
    echo '<tr><td>'.h($perm).'</td><td><input type="checkbox" name="perms['.h($perm).']" '.$chk.'></td></tr>';
  }
  echo '</table><br><button type="submit">Guardar</button></form>';
}
function post_modificar_permisos(){
  global $PERMISOS;
  $sel=$_GET['rol_sel']??'';
  if($sel===''||!isset($PERMISOS[$sel])){ echo '<p style="color:#c00">Rol no válido.</p>'; return; }
  $todos=[];
  foreach($PERMISOS as $r=>$ps){ $todos=array_unique(array_merge($todos,array_keys($ps))); }
  $nuevo=[];
  foreach($todos as $p){ $nuevo[$p]=!empty($_POST['perms'][$p]); }
  $PERMISOS[$sel]=$nuevo;
  echo '<p style="color:green">Permisos actualizados para <strong>'.h($sel).'</strong>.</p>';
}

// punto 6- login 
$err=null;
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['__op']??'')==='login'){
  $u=trim($_POST['usuario']??''); $p=(string)($_POST['contrasena']??''); $ok=null;
  foreach($USUARIOS as $usr){ if($usr['usuario']===$u && $usr['contrasena']===$p){ $ok=$usr; break; } }
  if($ok){ $_SESSION['usuario']=$ok['usuario']; $_SESSION['rol']=$ok['rol']; header("Location: roles2.php"); exit; }
  $err="Usuario o contraseña incorrectos";
}
if(isset($_GET['logout'])){ session_unset(); session_destroy(); header("Location: roles2.php"); exit; }
$yo=$_SESSION['usuario']??null; $mirol=$_SESSION['rol']??null;

// punto 7- Vista general 
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Roles + Permisos</title>
<style>
  body{font-family:system-ui, Arial, sans-serif; margin:28px}
  .panel{border:1px solid #ddd;border-radius:10px;padding:12px;margin-top:12px}
  .tag{background:#eee;border-radius:999px;padding:2px 8px;font-size:12px}
  ul{line-height:1.8}
</style>
</head>
<body>
<h1>Aplicación con Roles y Permisos</h1>

<?php if(!$yo): ?>
  <?php if($err): ?><p style="color:#c00"><?=h($err)?></p><?php endif; ?>
  <form method="post">
    <input type="hidden" name="__op" value="login">
    <label>Usuario</label><br><input name="usuario" required><br><br>
    <label>Contraseña</label><br><input type="password" name="contrasena" required><br><br>
    <button>Entrar</button>
  </form>
  <p><strong>Pruebas:</strong> admin/admin123 · jefe/jefe123 · melao/melao123 · marcus/marcus123 · alfonso/alfonso123</p>

<?php else: ?>
  <p>Sesión: <strong><?=h($yo)?></strong> <span class="tag"><?=h($mirol)?></span> — <a href="?logout=1">Cerrar sesión</a></p>
  <?php bienvenido($yo,$mirol); ?>

  <div class="panel">
    <h2>Panel (enlaces por permisos)</h2>
    <ul>
      <?php if(puede($mirol,"gestionar_usuarios")): ?>
        <li><a href="gestionar_usuarios.php">Gestionar usuarios</a> <?=puede($mirol,"anadir_usuario")? '| <a href="?action=anadir_usuario">Añadir usuario</a>':''?></li>
      <?php endif; ?>
      <?php if(puede($mirol,"ver_informes")): ?><li><a href="ver_informes.php">Ver informes</a></li><?php endif; ?>
      <?php if(puede($mirol,"configurar")): ?><li><a href="configurar.php">Configurar</a></li><?php endif; ?>
      <?php if(puede($mirol,"editar")): ?><li><a href="editar_contenido.php">Crear/editar contenido</a></li><?php endif; ?>
      <?php if(puede($mirol,"publicar")): ?><li><a href="publicar.php">Publicar artículos</a></li><?php endif; ?>
      <?php if(puede($mirol,"ver_publico")): ?><li><a href="publico.php">Ver contenido público</a></li><?php endif; ?>
      <?php if(puede($mirol,"subir_tareas")): ?><li><a href="subir_tareas.php">Subir tareas</a></li><?php endif; ?>
      <?php if(puede($mirol,"revisar_tareas")): ?><li><a href="revisar_tareas.php">Revisar tareas</a></li><?php endif; ?>
      <?php if(puede($mirol,"buscar_usuario")): ?><li><a href="buscar_usuario.php">Buscar usuario</a> | <a href="?action=buscar_usuario">[aquí]</a></li><?php endif; ?>
      <?php if(puede($mirol,"modificar_permisos")): ?><li><a href="modificar_permisos.php">Modificar permisos</a> | <a href="?action=modificar_permisos">[aquí]</a></li><?php endif; ?>
    </ul>
  </div>

  <div class="panel">
    <?php
      $action = $_GET['action'] ?? '';
      if($action==='anadir_usuario' && puede($mirol,'anadir_usuario')){
        if($_SERVER['REQUEST_METHOD']==='POST') post_anadir_usuario();
        vista_anadir_usuario();
      } elseif($action==='buscar_usuario' && puede($mirol,'buscar_usuario')){
        vista_buscar_usuario();
      } elseif($action==='modificar_permisos' && puede($mirol,'modificar_permisos')){
        if($_SERVER['REQUEST_METHOD']==='POST') post_modificar_permisos();
        vista_modificar_permisos();
      }
    ?>
  </div>
<?php endif; ?>
</body>
</html>
