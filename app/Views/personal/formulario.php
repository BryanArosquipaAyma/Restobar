<?php
$esEdicion = !empty($usuario);
$valor = static function (string $campo, $predeterminado = '') use ($usuario) {
    return old($campo, $usuario[$campo] ?? $predeterminado);
};
$erroresFormulario = (array) (session()->getFlashdata('errores') ?? []);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($titulo) ?> | Sagras Restaurant</title>
<style>
:root{--g:#173B2F;--g2:#315B45;--c:#F5F0E6;--gold:#C5A15B;--b:#E6DECF;--ink:#26352D;--muted:#788078}
*{box-sizing:border-box}body{margin:0;background:#F8F7F2;color:var(--ink);font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}
header{background:var(--g);color:white;padding:20px 5%;display:flex;justify-content:space-between;align-items:center}.brand{font-weight:800}.brand small{display:block;color:#DCC99F;font-size:11px;letter-spacing:2px;margin-top:4px}
main{max-width:760px;margin:auto;padding:32px 5%}h1{color:var(--g)}.muted{color:var(--muted);font-size:13px}
.panel{background:white;border:1px solid var(--b);border-radius:14px;padding:25px}
label{display:block;font-size:13px;font-weight:700;margin:17px 0 7px}input,select{width:100%;padding:12px;border:1px solid var(--b);border-radius:8px;background:white;font:inherit;color:var(--ink)}
input:focus,select:focus{outline:2px solid #B5CBBE;border-color:var(--g2)}.hint{font-size:11px;color:var(--muted);margin-top:6px}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.btn{border:0;border-radius:9px;padding:12px 17px;background:var(--g);color:white;font-weight:700;cursor:pointer;text-decoration:none;font-size:13px}
.btn.secondary{background:white;color:var(--g);border:1px solid var(--b)}.actions{display:flex;gap:10px;margin-top:24px;flex-wrap:wrap}.error{padding:11px;background:#FBE4E1;color:#92372F;border-radius:8px;margin:8px 0;font-size:13px}
@media(max-width:550px){.grid{grid-template-columns:1fr}.panel{padding:18px}main{padding:22px 4%}}
</style>
</head>
<body>
<header><div class="brand">SAGRAS RESTAURANT<small>GESTIÓN DE PERSONAL</small></div><a href="<?= site_url('personal') ?>" style="color:white">← Volver</a></header>
<main>
 <p class="muted">Administración / Personal</p><h1><?= esc($titulo) ?></h1>
 <p class="muted">Completa los datos de la cuenta. La contraseña se almacena mediante hash seguro.</p>
 <?php if ($mensaje = session()->getFlashdata('error')): ?><div class="error"><?= esc($mensaje) ?></div><?php endif; ?>
 <?php foreach ($erroresFormulario as $error): ?><div class="error"><?= esc($error) ?></div><?php endforeach; ?>
 <section class="panel">
  <form method="post" action="<?= $esEdicion ? site_url('personal/actualizar/' . $usuario['id_usuario']) : site_url('personal/registrar') ?>">
   <?= csrf_field() ?>
   <label for="nombre">Nombre completo</label>
   <input id="nombre" name="nombre" maxlength="100" required minlength="3" value="<?= esc($valor('nombre')) ?>" autocomplete="name">
   <label for="email">Correo electrónico</label>
   <input id="email" name="email" type="email" maxlength="100" required value="<?= esc($valor('email')) ?>" autocomplete="email">
   <label for="password"><?= $esEdicion ? 'Nueva contraseña (opcional)' : 'Contraseña inicial' ?></label>
   <input id="password" name="password" type="password" <?= $esEdicion ? '' : 'required' ?> minlength="8" autocomplete="new-password">
   <div class="hint"><?= $esEdicion ? 'Déjala vacía para conservar la contraseña actual.' : 'Debe contener al menos 8 caracteres.' ?></div>
   <div class="grid">
    <div>
     <label for="rol">Rol</label>
     <select id="rol" name="rol" required>
      <?php foreach (['mozo'=>'Mozo','cocina'=>'Cocina','caja'=>'Caja','gerente'=>'Gerente','administrador'=>'Administrador'] as $clave=>$etiqueta): ?>
       <option value="<?= esc($clave) ?>" <?= $valor('rol', 'mozo') === $clave ? 'selected' : '' ?>><?= esc($etiqueta) ?></option>
      <?php endforeach; ?>
     </select>
    </div>
    <div>
     <label for="estado">Estado</label>
     <select id="estado" name="estado" required>
      <option value="activo" <?= $valor('estado', 'activo') === 'activo' ? 'selected' : '' ?>>Activo</option>
      <option value="inactivo" <?= $valor('estado', 'activo') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
     </select>
    </div>
   </div>
   <div class="actions"><button class="btn" type="submit"><?= $esEdicion ? 'Guardar cambios' : 'Registrar cuenta' ?></button><a class="btn secondary" href="<?= site_url('personal') ?>">Cancelar</a></div>
  </form>
 </section>
</main>
</body>
</html>
