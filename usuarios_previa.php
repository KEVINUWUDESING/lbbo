<?php
// index.php — Comparador de listas de usuarios (sin base de datos)
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Comparador de Listas - Bisquets Style</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #fffdf5;
      margin: 0;
      padding: 0;
      color: #2e2e2e;
    }
    header {
      background: linear-gradient(90deg, #006b3c, #e1b000);
      color: white;
      text-align: center;
      padding: 1rem;
      font-size: 1.6rem;
      font-weight: bold;
      letter-spacing: 1px;
    }
    main {
      max-width: 800px;
      margin: 2rem auto;
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 2rem;
    }
    h2 {
      color: #006b3c;
      text-align: center;
      margin-bottom: 1rem;
    }
    .acciones {
      display: flex;
      justify-content: center;
      gap: 1rem;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
    }
    button {
      background-color: #e1b000;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 0.7rem 1.2rem;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.3s;
    }
    button:hover {
      background-color: #d19b00;
      transform: scale(1.03);
    }
    table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
      margin-top: 1rem;
    }
    th {
      background-color: #006b3c;
      color: white;
      padding: 10px;
    }
    td {
      padding: 8px 10px;
      border-bottom: 1px solid #ddd;
    }
    tr:hover {
      background-color: #fff7d1;
    }
    .mensaje {
      text-align: center;
      color: #d00000;
      margin-top: 1rem;
      font-weight: bold;
    }
    .listado {
      display: none;
      margin-top: 1rem;
    }
    .info {
      background-color: #f9f7e3;
      border-left: 5px solid #e1b000;
      padding: 0.8rem;
      border-radius: 8px;
      margin-bottom: 1rem;
      color: #444;
    }
  </style>
</head>
<body>
  <header>📋 Comparador de Listas - Bisquets Style</header>
  <main>
    <h2>Comparar Listas</h2>

    <div class="info">
      <p>Presiona <b>"Comparar Listas"</b> para ver qué usuarios existen en ambas listas.</p>
      <p>También puedes ver o editar la <b>Lista de comparación</b> directamente en el código.</p>
    </div>

    <div class="acciones">
      <button onclick="compararListas()">Comparar Listas</button>
      <button onclick="mostrarComparacion()">Ver Lista de Comparación</button>
      <button onclick="ocultarTodo()">Ocultar</button>
    </div>

    <div id="resultado"></div>
    <div id="listaComparacion" class="listado"></div>
  </main>

  <script>
    // === LISTA GENERAL (FIJA) ===
    const listaGeneral = [
      {numero:1, nombre:"BAUTISTA ALEJANDRA"},
      {numero:3, nombre:"CALBA ISABEL"},
      {numero:5, nombre:"BELMONTES IRVING"},
      {numero:6, nombre:"CRUZ ESPINOSA JOEL"},
      {numero:8, nombre:"CRUZ OSVALDO"},
      {numero:12, nombre:"GABRIEL LEON JEHU"},
      {numero:15, nombre:"GARCIA ARACELI"},
      {numero:16, nombre:"GARCIA PLAZA ROSA"},
      {numero:21, nombre:"HERNANDEZ ROBERTO"},
      {numero:22, nombre:"PACHECO VICENCIO"},
      {numero:25, nombre:"HINOJOSA ALICIA"},
      {numero:28, nombre:"VARGAS OLIVA"},
      {numero:29, nombre:"LOPEZ MERCED"},
      {numero:33, nombre:"MONTIEL PAOLA BREN"},
      {numero:35, nombre:"MORENO REYES CLAU"},
      {numero:38, nombre:"PARDIÑAS ANA"},
      {numero:39, nombre:"PONCE GEORGINA"},
      {numero:40, nombre:"REYES AYALA MARIA"},
      {numero:41, nombre:"RIOS BAEZ IVON"},
      {numero:42, nombre:"ARRELLANO KARINA"},
      {numero:43, nombre:"SALAZAR ENRIQUE"},
      {numero:44, nombre:"SAMANO GABRIELA"},
      {numero:48, nombre:"TREJO ROA MIGUEL"},
      {numero:49, nombre:"TREJO ROA RUBEN"},
      {numero:50, nombre:"VARGAS TINOCO MARIA"},
      {numero:51, nombre:"VAZQUEZ CEJA JOSE"},
      {numero:52, nombre:"VERGARA FERNANDO"},
      {numero:53, nombre:"ZAMORA MARCO"},
      {numero:56, nombre:"MARQUEZ PAOLA"},
      {numero:63, nombre:"GUITIERREZ LIZZETH"},
      {numero:64, nombre:"RAMIRTEZ JOSE"},
      {numero:65, nombre:"REYNOSO CRISTIAN"},
      {numero:66, nombre:"TREJO MADRID FANNY"},
      {numero:67, nombre:"VILLAGOMEZ ANDREA"},
      {numero:70, nombre:"GABRIELA PEÑALOZA"},
      {numero:85, nombre:"PEREZ NAVA JESUS"},
      {numero:90, nombre:"JIMENEZ LUZ"},
      {numero:92, nombre:"MORA JAVIER"},
      {numero:96, nombre:"RODRIGUEZ MAURICIO"},
      {numero:103, nombre:"ALVAREZ DAVID"},
      {numero:127, nombre:"CAMACHO SAMUEL"},
      {numero:131, nombre:"FERNANDEZ JULI"},
      {numero:134, nombre:"NIEVES ALFONSO"},
      {numero:137, nombre:"CUEVAS HERNANDEZ ISAI"},
      {numero:149, nombre:"RITA CRUZ"},
      {numero:163, nombre:"MICHELL ROSA"},
      {numero:167, nombre:"AXEL SOTO"},
      {numero:185, nombre:"JUAN JIMENEZ"},
      {numero:187, nombre:"SUSANA MARTINEZ"},
      {numero:190, nombre:"FELIX CAMPOS"},
      {numero:191, nombre:"GABRIELA GARCIA"},
      {numero:195, nombre:"VICTOR ROJAS"},
      {numero:198, nombre:"DIEGO VENDEDOR"},
      {numero:202, nombre:"KEVIN ORTIZ"},
      {numero:207, nombre:"MARTHA CARRILLO"},
      {numero:211, nombre:"CARLOS BAUTISTA"},
      {numero:213, nombre:"BRITHANY BRITHANY"},
      {numero:215, nombre:"SERGIO VARGAS"},
      {numero:217, nombre:"DANIEL MIRANDA"},
      {numero:220, nombre:"ABISAI GARCIA JIMENEZ"},
      {numero:221, nombre:"ANTONIO BERNAL"},
    ];

    // === LISTA DE COMPARACIÓN (MODIFICABLE) ===
    const listaComparacion = [
      {numero:22, nombre:"PACHECO VICENCIO"},
      {numero:29, nombre:"LOPEZ MERCED"},
      {numero:50, nombre:"VARGAS TINOCO MARIA"},
      {numero:90, nombre:"JIMENEZ LUZ"},
      {numero:213, nombre:"BRITHANY BRITHANY"},
      {numero:300, nombre:"NO EXISTE EN GENERAL"},
    ];

    // Mostrar la lista de comparación
    function mostrarComparacion() {
      let html = `<h3>📋 Lista de Comparación</h3>
      <table><thead><tr><th>Número</th><th>Nombre</th></tr></thead><tbody>`;
      listaComparacion.forEach(u => {
        html += `<tr><td>${u.numero}</td><td>${u.nombre}</td></tr>`;
      });
      html += "</tbody></table>";
      document.getElementById("listaComparacion").innerHTML = html;
      document.getElementById("listaComparacion").style.display = "block";
      document.getElementById("resultado").innerHTML = "";
    }

    // Comparar listas
    function compararListas() {
      const coincidencias = listaGeneral.filter(g =>
        listaComparacion.some(c => c.numero === g.numero)
      );
      if (coincidencias.length === 0) {
        document.getElementById("resultado").innerHTML =
          "<p class='mensaje'>No hay coincidencias entre las listas.</p>";
      } else {
        let html = `<h3>✅ Coincidencias encontradas</h3>
        <table><thead><tr><th>Número</th><th>Nombre</th></tr></thead><tbody>`;
        coincidencias.forEach(u => {
          html += `<tr><td>${u.numero}</td><td>${u.nombre}</td></tr>`;
        });
        html += "</tbody></table>";
        document.getElementById("resultado").innerHTML = html;
      }
      document.getElementById("listaComparacion").style.display = "none";
    }

    // Ocultar resultados y listas
    function ocultarTodo() {
      document.getElementById("resultado").innerHTML = "";
      document.getElementById("listaComparacion").style.display = "none";
    }
  </script>
</body>
</html>
