<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Términos y Condiciones — ChatPedido</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet" />
  <style>
    :root { --ink:#242034; --muted:#665f74; --purple:#6135bc; --paper:#faf9fc; --surface:#ffffff; --line:#e3deec; }
    * { box-sizing:border-box; margin:0; padding:0; }
    body { font-family:'DM Sans',system-ui,sans-serif; background:var(--paper); color:var(--ink); line-height:1.65; }
    .wrap { max-width:820px; margin:0 auto; padding:48px 24px; }
    .top { display:flex; justify-content:space-between; align-items:center; margin-bottom:32px; padding-bottom:16px; border-bottom:1px solid var(--line); }
    .brand { font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.15rem; color:var(--purple); text-decoration:none; }
    .links { display:flex; gap:16px; font-size:0.875rem; }
    .links a { color:var(--muted); text-decoration:none; }
    .links a:hover { color:var(--purple); }
    h1 { font-family:'Space Grotesk',sans-serif; font-size:2rem; margin-bottom:8px; letter-spacing:-0.02em; }
    .date { color:var(--muted); font-size:0.9rem; margin-bottom:28px; }
    .card { background:var(--surface); border:1px solid var(--line); border-radius:12px; padding:28px; }
    h2 { font-family:'Space Grotesk',sans-serif; font-size:1.15rem; margin:22px 0 8px; color:var(--ink); }
    h2:first-child { margin-top:0; }
    p, li { color:var(--muted); font-size:0.95rem; margin-bottom:10px; }
    ul { padding-left:20px; margin-bottom:12px; }
  </style>
</head>
<body>
  <div class="wrap">
    <header class="top">
      <a class="brand" href="{{ route('home') }}">ChatPedido</a>
      <nav class="links">
        <a href="{{ route('legal.privacidad') }}">Privacidad</a>
        <a href="{{ route('legal.eliminar') }}">Eliminar cuenta</a>
        <a href="{{ route('manual.usuario') }}">Manual</a>
      </nav>
    </header>

    <h1>Términos y Condiciones</h1>
    <p class="date">Última actualización: {{ date('d/m/Y') }}</p>

    <div class="card">
      <h2>1. Aceptación del servicio</h2>
      <p>Al registrarte o utilizar <strong>ChatPedido</strong> (en su versión web o aplicación móvil), aceptas estos Términos y Condiciones. Si no estás de acuerdo, por favor no utilices la plataforma.</p>

      <h2>2. Descripción de la plataforma</h2>
      <p>ChatPedido ofrece herramientas tecnológicas para que los comercios creen y administren su catálogo digital y reciban pedidos directamente en su número de WhatsApp.</p>

      <h2>3. Responsabilidad de los comercios</h2>
      <ul>
        <li>Cada tienda es única responsable de la veracidad de sus precios, disponibilidad, descripciones, imágenes y entrega de sus productos.</li>
        <li>Queda prohibido publicar contenido ilegal, fraudulento o que infrinja derechos de propiedad intelectual de terceros.</li>
        <li>Cada usuario es responsable de mantener la confidencialidad de sus credenciales de acceso.</li>
      </ul>

      <h2>4. Disponibilidad y soporte</h2>
      <p>Trabajamos para mantener la plataforma disponible de forma continua, aunque pueden ocurrir mantenimientos programados o interrupciones ajenas a nuestro control.</p>

      <h2>5. Modificaciones</h2>
      <p>Podemos actualizar estos términos cuando sea necesario. Las modificaciones entrarán en vigor al publicarse en esta página.</p>

      <h2>6. Contacto</h2>
      <p>Para consultas sobre estos términos, escríbenos a <strong>soporte@vemitienda.com.ve</strong>.</p>
    </div>
  </div>
</body>
</html>
