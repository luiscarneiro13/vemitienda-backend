<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Eliminación de Cuenta y Datos — ChatPedido</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet" />
  <style>
    :root { --ink:#242034; --muted:#665f74; --purple:#6135bc; --lilac:#eee8fb; --paper:#faf9fc; --surface:#ffffff; --line:#e3deec; }
    * { box-sizing:border-box; margin:0; padding:0; }
    body { font-family:'DM Sans',system-ui,sans-serif; background:var(--paper); color:var(--ink); line-height:1.65; }
    .wrap { max-width:820px; margin:0 auto; padding:48px 24px; }
    .top { display:flex; justify-content:space-between; align-items:center; margin-bottom:32px; padding-bottom:16px; border-bottom:1px solid var(--line); }
    .brand { font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.15rem; color:var(--purple); text-decoration:none; }
    .links { display:flex; gap:16px; font-size:0.875rem; }
    .links a { color:var(--muted); text-decoration:none; }
    .links a:hover { color:var(--purple); }
    h1 { font-family:'Space Grotesk',sans-serif; font-size:2rem; margin-bottom:8px; letter-spacing:-0.02em; }
    .subtitle { color:var(--muted); font-size:0.95rem; margin-bottom:28px; }
    .card { background:var(--surface); border:1px solid var(--line); border-radius:12px; padding:28px; }
    h2 { font-family:'Space Grotesk',sans-serif; font-size:1.15rem; margin:22px 0 8px; color:var(--ink); }
    h2:first-child { margin-top:0; }
    p, li { color:var(--muted); font-size:0.95rem; margin-bottom:10px; }
    ul { padding-left:20px; margin-bottom:12px; }
    .box { background:var(--lilac); border-radius:8px; padding:14px 16px; color:var(--ink); font-size:0.92rem; margin:14px 0; }
  </style>
</head>
<body>
  <div class="wrap">
    <header class="top">
      <a class="brand" href="{{ route('home') }}">ChatPedido</a>
      <nav class="links">
        <a href="{{ route('legal.privacidad') }}">Privacidad</a>
        <a href="{{ route('legal.terminos') }}">Términos</a>
        <a href="{{ route('manual.usuario') }}">Manual</a>
      </nav>
    </header>

    <h1>Eliminación de cuenta y datos</h1>
    <p class="subtitle">Información para usuarios de la aplicación web y móvil de ChatPedido.</p>

    <div class="card">
      <h2>¿Cómo solicitar la eliminación de tu cuenta?</h2>
      <p>Puedes eliminar tu cuenta desde la sección <strong>Mi Perfil</strong> dentro de la plataforma o enviando una solicitud directa por correo electrónico:</p>
      <div class="box">
        Envía un correo a <strong>soporte@vemitienda.com.ve</strong> desde la dirección registrada en tu cuenta con el asunto: <strong>"Solicitud de eliminación de cuenta"</strong>.
      </div>

      <h2>¿Qué datos se eliminan?</h2>
      <ul>
        <li>Tu perfil de usuario (nombre, correo, contraseña y tokens de acceso).</li>
        <li>Los datos de tu tienda, sucursales, catálogos, categorías, productos e imágenes asociadas (si eres el propietario único).</li>
      </ul>

      <h2>Plazo de procesamiento</h2>
      <p>Las solicitudes se procesan en un plazo máximo de <strong>7 días hábiles</strong>. Una vez completada la eliminación, los datos no podrán recuperarse.</p>
    </div>
  </div>
</body>
</html>
