<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Guía de uso — ChatPedido</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --ink: #242034;
      --muted: #665f74;
      --purple: #6135bc;
      --purple-hover: #4c269c;
      --lilac: #eee8fb;
      --paper: #faf9fc;
      --surface: #ffffff;
      --line: #e3deec;
      --input-border: #c5bed2;
      --orange: #ffbe7b;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'DM Sans', system-ui, -apple-system, sans-serif;
      background: var(--paper);
      color: var(--ink);
      display: flex;
      min-height: 100vh;
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
    }

    aside {
      width: 290px;
      background: var(--surface);
      border-right: 1px solid var(--line);
      padding: 24px 16px;
      display: flex;
      flex-direction: column;
      gap: 18px;
      position: sticky;
      top: 0;
      height: 100vh;
      overflow-y: auto;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 0 6px;
    }

    .brand-mark {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: var(--purple);
      color: #ffffff;
      font-family: 'Space Grotesk', sans-serif;
      font-weight: 700;
      font-size: 1rem;
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }

    .brand h1 {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 1.15rem;
      font-weight: 700;
      color: var(--ink);
      letter-spacing: -0.02em;
    }

    .brand small {
      display: block;
      color: var(--muted);
      font-size: 0.78rem;
    }

    .search-box input {
      width: 100%;
      padding: 9px 12px;
      border-radius: 8px;
      border: 1px solid var(--input-border);
      background: var(--paper);
      color: var(--ink);
      font-family: inherit;
      font-size: 0.875rem;
      outline: none;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .search-box input:focus {
      border-color: var(--purple);
      box-shadow: 0 0 0 3px var(--lilac);
      background: var(--surface);
    }

    nav { display: flex; flex-direction: column; gap: 4px; }

    .nav-btn {
      width: 100%;
      text-align: left;
      background: transparent;
      border: 1px solid transparent;
      color: var(--muted);
      padding: 9px 12px;
      border-radius: 8px;
      cursor: pointer;
      font-family: inherit;
      font-size: 0.875rem;
      transition: background 0.15s ease, color 0.15s ease;
    }

    .nav-btn:hover { background: var(--paper); color: var(--ink); }
    .nav-btn:focus-visible { outline: 2px solid var(--purple); outline-offset: 2px; }

    .nav-btn.active {
      background: var(--lilac);
      color: var(--purple);
      font-weight: 600;
    }

    main {
      flex: 1;
      padding: 44px 56px;
      max-width: 860px;
    }

    .hero {
      margin-bottom: 28px;
      padding-bottom: 22px;
      border-bottom: 1px solid var(--line);
    }

    .hero-tag {
      display: inline-block;
      font-size: 0.75rem;
      font-weight: 600;
      color: var(--purple);
      background: var(--lilac);
      padding: 4px 11px;
      border-radius: 999px;
      margin-bottom: 12px;
    }

    .hero h2 {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 1.85rem;
      font-weight: 700;
      letter-spacing: -0.02em;
      color: var(--ink);
      margin-bottom: 8px;
    }

    .hero p {
      color: var(--muted);
      font-size: 1rem;
      max-width: 65ch;
    }

    .tip {
      margin-top: 16px;
      padding: 12px 16px;
      border-radius: 8px;
      background: #fff8f0;
      border: 1px solid var(--orange);
      font-size: 0.88rem;
      color: var(--ink);
    }

    .steps { display: flex; flex-direction: column; gap: 14px; }

    .step {
      display: flex;
      align-items: flex-start;
      gap: 16px;
      background: var(--surface);
      border: 1px solid var(--line);
      padding: 18px 20px;
      border-radius: 12px;
    }

    .step-num {
      width: 28px;
      height: 28px;
      border-radius: 8px;
      background: var(--lilac);
      color: var(--purple);
      font-family: 'Space Grotesk', sans-serif;
      font-weight: 700;
      font-size: 0.875rem;
      display: grid;
      place-items: center;
      flex-shrink: 0;
      margin-top: 2px;
    }

    .step-content h3 {
      font-size: 1rem;
      font-weight: 600;
      color: var(--ink);
      margin-bottom: 4px;
    }

    .step-content p {
      font-size: 0.9rem;
      color: var(--muted);
    }

    .footer-actions {
      margin-top: 32px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .btn {
      padding: 10px 18px;
      border-radius: 8px;
      border: 1px solid var(--line);
      background: var(--surface);
      color: var(--ink);
      font-family: inherit;
      font-size: 0.875rem;
      font-weight: 500;
      cursor: pointer;
      transition: background 0.15s ease, border-color 0.15s ease;
    }

    .btn:hover:not(:disabled) { background: var(--paper); border-color: var(--input-border); }
    .btn:focus-visible { outline: 2px solid var(--purple); outline-offset: 2px; }
    .btn:disabled { opacity: 0.4; cursor: default; }

    .btn-primary {
      background: var(--purple);
      color: #ffffff;
      border-color: var(--purple);
      font-weight: 600;
    }

    .btn-primary:hover:not(:disabled) {
      background: var(--purple-hover);
      border-color: var(--purple-hover);
    }

    @media (max-width: 860px) {
      body { flex-direction: column; }
      aside { width: 100%; height: auto; position: relative; border-right: none; border-bottom: 1px solid var(--line); }
      main { padding: 28px 20px; }
    }
  </style>
</head>
<body>
  <aside>
    <div class="brand">
      <div class="brand-mark">CP</div>
      <div>
        <h1>ChatPedido</h1>
        <small>Guía de usuario</small>
      </div>
    </div>

    <div class="search-box">
      <input type="text" id="search" placeholder="Buscar en la guía..." aria-label="Buscar en la guía" />
    </div>

    <nav id="nav" aria-label="Secciones de la guía"></nav>
  </aside>

  <main>
    <div id="content"></div>
  </main>

  <script>
    const sections = [
      {
        id: "inicio",
        tag: "Primeros pasos",
        title: "1. Entrar al panel",
        desc: "Accede a tu cuenta administrativa y conoce de un vistazo cómo va tu negocio.",
        tip: "Guarda el enlace de acceso en los favoritos de tu navegador para entrar más rápido cada día.",
        steps: [
          { title: "Inicia sesión con tu correo y contraseña", desc: "Usa las credenciales que te entregaron al activar tu tienda." },
          { title: "Revisa el resumen inicial", desc: "En la pantalla principal verás tus productos activos, sucursales y actividad reciente." },
          { title: "Consulta tus notificaciones", desc: "En la parte superior puedes revisar avisos importantes sobre tu cuenta." }
        ]
      },
      {
        id: "tienda",
        tag: "Identidad",
        title: "2. Configurar tu tienda",
        desc: "Antes de compartir tu catálogo, deja listos el nombre, las imágenes y la moneda de tu negocio.",
        steps: [
          { title: "Completa los datos básicos", desc: "Verifica el nombre comercial, la descripción corta y la dirección principal." },
          { title: "Sube tu logotipo y portada", desc: "Una buena foto de portada y un logo claro hacen que tu catálogo inspire confianza desde el primer segundo." },
          { title: "Confirma la moneda y zona horaria", desc: "Asegúrate de que coincidan con tu país para que los precios se muestren correctamente." }
        ]
      },
      {
        id: "sucursales",
        tag: "WhatsApp y enlaces",
        title: "3. Sucursales y WhatsApp",
        desc: "Cada sucursal tiene su propio enlace público y su propio número de WhatsApp para recibir pedidos.",
        tip: "Si solo tienes un local, trabaja únicamente con la sucursal principal que ya viene creada.",
        steps: [
          { title: "Revisa la dirección y ciudad", desc: "Así tus clientes sabrán exactamente desde dónde despachas." },
          { title: "Coloca el número de WhatsApp", desc: "Escríbelo con el código de país (por ejemplo, +58...) para que el botón de pedido abra el chat sin errores." },
          { title: "Copia el enlace de tu catálogo", desc: "Desde la tabla de sucursales, usa la opción 'Ver catálogo' para obtener el link que compartirás en redes." }
        ]
      },
      {
        id: "categorias",
        tag: "Orden del menú",
        title: "4. Crear categorías",
        desc: "Las categorías ayudan a que tus clientes encuentren lo que buscan sin tener que desplazarse por todo el menú.",
        steps: [
          { title: "Crea tus categorías principales", desc: "Usa nombres cortos y claros, como Combos, Bebidas o Postres." },
          { title: "Elige un ícono para cada una", desc: "El selector integrado te permite darle un toque visual rápido a cada sección." },
          { title: "Ordénalas a tu gusto", desc: "Pon primero lo que más vendes o lo que quieres destacar." }
        ]
      },
      {
        id: "productos",
        tag: "Tu catálogo",
        title: "5. Cargar productos y extras",
        desc: "Agrega tus productos con fotos reales, precios claros y opciones adicionales si aplican.",
        steps: [
          { title: "Crea cada producto", desc: "Indica nombre, categoría, precio, una descripción breve y sube su fotografía." },
          { title: "Añade grupos de opciones", desc: "Si vendes comida o ropa, puedes crear grupos como 'Tamaño', 'Salsas' o 'Extras' para que el cliente elija." },
          { title: "Activa o pausa según tu inventario", desc: "Si se te agota algo durante el día, desactívalo con un clic sin tener que borrarlo." }
        ]
      },
      {
        id: "personalizacion",
        tag: "Apariencia",
        title: "6. Personalizar el diseño",
        desc: "Ajusta los colores y la plantilla de tu catálogo público para que combine con tu marca.",
        steps: [
          { title: "Escoge una plantilla", desc: "Prueba cuál se adapta mejor a la cantidad de productos y fotos que tienes." },
          { title: "Ajusta los colores", desc: "Usa el color principal de tu marca para botones y detalles." },
          { title: "Pruébalo desde tu teléfono", desc: "La mayoría de tus clientes abrirán el enlace desde Instagram o WhatsApp en el móvil." }
        ]
      },
      {
        id: "pedidos",
        tag: "Vista del cliente",
        title: "7. Cómo te compran por WhatsApp",
        desc: "Haz una compra de prueba para vivir exactamente lo mismo que verá tu cliente.",
        steps: [
          { title: "Abre tu enlace público", desc: "Navega por las categorías o usa el buscador para encontrar un producto." },
          { title: "Agrega productos al carrito", desc: "Selecciona las variantes o extras y revisa el total en el carrito." },
          { title: "Envía el pedido de prueba", desc: "Al confirmar, se abrirá WhatsApp con el resumen listo para enviar a tu número." }
        ]
      },
      {
        id: "equipo",
        tag: "Colaboradores",
        title: "8. Equipo y permisos",
        desc: "Si otras personas te ayudan a gestionar el catálogo, dales su propio acceso.",
        steps: [
          { title: "Crea usuarios para tu equipo", desc: "Evita compartir tu contraseña principal; crea un usuario para cada persona." },
          { title: "Asigna el rol adecuado", desc: "Define quién puede administrar todo y quién solo apoyar en tareas puntuales." },
          { title: "Revisa el historial cuando lo necesites", desc: "En la sección de auditoría puedes ver qué cambios se hicieron y quién los realizó." }
        ]
      }
    ];

    let currentId = sections[0].id;
    let query = "";

    const navEl = document.getElementById("nav");
    const contentEl = document.getElementById("content");
    const searchEl = document.getElementById("search");

    function renderNav() {
      navEl.innerHTML = "";
      sections
        .filter(s => s.title.toLowerCase().includes(query) || s.desc.toLowerCase().includes(query))
        .forEach(s => {
          const btn = document.createElement("button");
          btn.type = "button";
          btn.className = `nav-btn ${s.id === currentId ? "active" : ""}`;
          btn.textContent = s.title;
          btn.onclick = () => { currentId = s.id; render(); };
          navEl.appendChild(btn);
        });
    }

    function renderContent() {
      const idx = sections.findIndex(s => s.id === currentId);
      const sec = sections[idx] || sections[0];

      const stepsHtml = sec.steps.map((st, i) => `
        <article class="step">
          <div class="step-num">${i + 1}</div>
          <div class="step-content">
            <h3>${st.title}</h3>
            <p>${st.desc}</p>
          </div>
        </article>
      `).join("");

      const tipHtml = sec.tip ? `<div class="tip"><strong>Consejo práctico:</strong> ${sec.tip}</div>` : "";
      const prev = sections[idx - 1];
      const next = sections[idx + 1];

      contentEl.innerHTML = `
        <div class="hero">
          <span class="hero-tag">${sec.tag}</span>
          <h2>${sec.title}</h2>
          <p>${sec.desc}</p>
          ${tipHtml}
        </div>
        <div class="steps">${stepsHtml}</div>
        <div class="footer-actions">
          <button class="btn" type="button" ${!prev ? "disabled" : ""} id="prev-btn">Anterior</button>
          <button class="btn btn-primary" type="button" ${!next ? "disabled" : ""} id="next-btn">Siguiente</button>
        </div>
      `;

      if (prev) document.getElementById("prev-btn").onclick = () => { currentId = prev.id; render(); };
      if (next) document.getElementById("next-btn").onclick = () => { currentId = next.id; render(); };
    }

    function render() {
      renderNav();
      renderContent();
    }

    searchEl.oninput = (e) => {
      query = e.target.value.trim().toLowerCase();
      renderNav();
    };

    render();
  </script>
</body>
</html>
