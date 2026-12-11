<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Personal | Sagras Restaurant</title>
<style>
:root{--g:#173B2F;--g2:#315B45;--c:#F5F0E6;--gold:#C5A15B;--b:#E6DECF;--ink:#26352D;--muted:#788078}
*{box-sizing:border-box}body{margin:0;background:#F8F7F2;color:var(--ink);font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}
header{background:var(--g);color:white;padding:20px 5%;display:flex;justify-content:space-between;align-items:center;gap:12px}
.brand{font-size:20px;font-weight:800}.brand small{display:block;color:#DCC99F;font-size:11px;letter-spacing:2px;margin-top:4px}
a{color:var(--g2);text-decoration:none}.btn{display:inline-block;border:0;border-radius:9px;padding:11px 15px;background:var(--g);color:white;font-weight:700;font-size:13px;cursor:pointer}
.btn.secondary{background:white;color:var(--g);border:1px solid var(--b)}.btn.warn{background:#FBE4E1;color:#92372F}
main{max-width:1200px;margin:auto;padding:32px 5%}h1{color:var(--g);margin:8px 0}.muted{color:var(--muted);font-size:13px}
.head{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:24px}
.notice{padding:13px 15px;border-radius:9px;margin:12px 0;background:var(--c);border:1px solid var(--b);font-size:13px}
.notice.error{background:#FBE4E1;color:#92372F}.panel{background:white;border:1px solid var(--b);border-radius:14px;overflow:hidden}
table{width:100%;border-collapse:collapse;font-size:13px}th,td{padding:15px;text-align:left;border-bottom:1px solid #F0ECE4}th{font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.5px}
.badge{display:inline-block;border-radius:20px;padding:5px 9px;font-size:11px;font-weight:700}.activo{background:#DFF4E5;color:#22663C}.inactivo{background:#FBE4E1;color:#9C3329}
.actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.actions form{margin:0}.empty{text-align:center;padding:35px;color:var(--muted)}
@media(max-width:700px){main{padding:22px 4%}.table-wrap{overflow-x:auto}table{min-width:760px}header{padding:17px 4%}}
</style>
</head>
<body>
<header>
 <div class="brand">SAGRAS RESTAURANT<small>GESTIÓN DE PERSONAL</small></div>
 <a href="<?= site_url('admin') ?>" style="color:white">← Volver a Gerencia</a>
</header>
<main>
 <div class="head">
  <div><div class="muted">Administración / Usuarios</div><h1>Personal del restaurante</h1><div class="muted">Administra cuentas, roles y acceso al sistema.</div></div>
  <a class="btn" href="<?= site_url('personal/nuevo') ?>">+ Registrar personal</a>
 </div>

 <?php if ($mensaje = session()->getFlashdata('success')): ?><div class="notice"><?= esc($mensaje) ?></div><?php endif; ?>
 <?php if ($mensaje = session()->getFlashdata('error')): ?><div class="notice error"><?= esc($mensaje) ?></div><?php endif; ?>
 <?php foreach ((array) session()->getFlashdata('errores') as $error): ?><div class="notice error"><?= esc($error) ?></div><?php endforeach; ?>

 <section class="panel">
  <div class="table-wrap">
   <table>
    <thead><tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php if (empty($usuarios)): ?>
      <tr><td colspan="6" class="empty">No hay usuarios registrados.</td></tr>
    <?php else: foreach ($usuarios as $u): ?>
      <tr>
       <td>#<?= (int) $u['id_usuario'] ?></td>
       <td><strong><?= esc($u['nombre']) ?></strong></td>
       <td><?= esc($u['email']) ?></td>
       <td><?= esc(ucfirst($u['rol'])) ?></td>
       <td><span class="badge <?= esc($u['estado']) ?>"><?= esc(ucfirst($u['estado'])) ?></span></td>
       <td><div class="actions">
        <a class="btn secondary" href="<?= site_url('personal/editar/' . $u['id_usuario']) ?>">Editar</a>
        <form method="post" action="<?= site_url('personal/estado/' . $u['id_usuario']) ?>" onsubmit="return confirm('¿Confirmas cambiar el estado de esta cuenta?')">
         <?= csrf_field() ?>
         <button class="btn <?= $u['estado'] === 'activo' ? 'warn' : '' ?>" type="submit"><?= $u['estado'] === 'activo' ? 'Desactivar' : 'Activar' ?></button>
        </form>
       </div></td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
   </table>
  </div>
 </section>
 <p class="muted">Las contraseñas no se muestran en pantalla. Desactivar una cuenta impide su próximo inicio de sesión.</p>
</main>
</body>
</html>
