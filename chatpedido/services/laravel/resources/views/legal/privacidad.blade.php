<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Política de Privacidad — ChatPedido</title>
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
    .date { color:var(--muted); font-size:0.9rem; margin-bottom:28px; }
    .card { background:var(--surface); border:1px solid var(--line); border-radius:12px; padding:28px; }
    h2 { font-family:'Space Grotesk',sans-serif; font-size:1.15rem; margin:22px 0 8px; color:var(--ink); }
    h2:first-child { margin-top:0; }
    p, li { color:var(--muted); font-size:0.95rem; margin-bottom:10px; }
    ul { padding-left:20px; margin-bottom:12px; }
    a.inline { color:var(--purple); }
  </style>
</head>
<body>
  <div class="wrap">
    <header class="top">
      <a class="brand" href="{{ route('home') }}">ChatPedido</a>
      <nav class="links">
        <a href="{{ route('legal.terminos') }}">Términos</a>
        <a href="{{ route('legal.eliminar') }}">Eliminar cuenta</a>
        <a href="{{ route('manual.usuario') }}">Manual</a>
      </nav>
    </header>

    <h1>Política de Privacidad</h1>
    <p class="date">Última actualización: {{ date('d/m/Y') }}</p>

    <div class="card">
      <h2>1. Información que recopilamos</h2>
      <p>En <strong>ChatPedido</strong> recopilamos únicamente los datos necesarios para operar tu cuenta, tu tienda y tu catálogo digital:</p>
      <ul>
        <li><strong>Datos de cuenta:</strong> nombre, correo electrónico y contraseña cifrada.</li>
        <li><strong>Datos del comercio:</strong> nombre comercial, logotipo, dirección, ciudad, número de WhatsApp y sucursales.</li>
        <li><strong>Contenido del catálogo:</strong> categorías, productos, precios, descripciones e imágenes cargadas por el comercio.</li>
        <li><strong>Datos técnicos:</strong> tokens de autenticación y registros básicos de seguridad y auditoría.</li>
      </ul>

      <h2>2. Uso de la información</h2>
      <p>Utilizamos la información exclusivamente para:</p>
      <ul>
        <li>Permitir la gestión de tiendas, sucursales y catálogos en la plataforma web y móvil.</li>
        <li>Generar los enlaces públicos del catálogo y dirigir los pedidos al WhatsApp configurado por cada sucursal.</li>
        <li>Mantener la seguridad, prevenir abusos y brindar soporte técnico.</li>
      </ul>

      <h2>3. Pedidos por WhatsApp y terceros</h2>
      <p>Cuando un cliente final realiza un pedido desde el catálogo público, la aplicación redirige al chat de WhatsApp de la sucursal correspondiente con el resumen del pedido. ChatPedido no vende ni comparte datos personales con terceros con fines publicitarios.</p>

      <h2>4. Seguridad y retención</h2>
      <p>Las comunicaciones se realizan mediante cifrado HTTPS (TLS) y las contraseñas se almacenan con hash seguro. Conservamos tus datos mientras tu cuenta permanezca activa o sea necesario para cumplir obligaciones legales.</p>

      <h2>5. Derechos del usuario y eliminación de datos</h2>
      <p>Puedes actualizar tus datos desde tu perfil en cualquier momento o solicitar la eliminación completa de tu cuenta y datos asociados siguiendo las instrucciones en <a class="inline" href="{{ route('legal.eliminar') }}">Solicitud de eliminación de cuenta</a>.</p>

      <h2>6. Contacto</h2>
      <p>Si tienes dudas sobre esta política, puedes escribirnos a <strong>soporte@vemitienda.com.ve</strong>.</p>
    </div>
  </div>
</body>
</html>
