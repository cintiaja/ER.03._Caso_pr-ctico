<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: index.html#acceso");
    exit;
}

$carpeta_archivos = __DIR__ . "/archivos_pedidos";
if (!is_dir($carpeta_archivos)) {
    mkdir($carpeta_archivos, 0755, true);
}

$archivo_pedidos = $carpeta_archivos . "/pedidos_cafe_aroma.txt";
$mensaje_pedido = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["producto"])) {
    $producto = trim($_POST["producto"]);
    $cantidad = (int) ($_POST["cantidad"] ?? 1);
    $notas = trim($_POST["notas"] ?? "Sin notas");

    if ($producto !== "" && $cantidad > 0) {
        $fecha = date("Y-m-d H:i:s");
        $linea = "[$fecha] Usuario: {$_SESSION['usuario']} | Producto: $producto | Cantidad: $cantidad | Notas: $notas" . PHP_EOL;
        file_put_contents($archivo_pedidos, $linea, FILE_APPEND | LOCK_EX);
        $mensaje_pedido = "Pedido guardado correctamente en el historial de archivos.";
    }
}

$historial = file_exists($archivo_pedidos) ? file_get_contents($archivo_pedidos) : "Aún no hay pedidos registrados.";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Panel de Pedidos | Café Aroma</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="encabezado">
    <div class="contenedor barra-nav">
      <a href="index.html" class="marca">Café Aroma</a>
      <nav aria-label="Navegación de sesión">
        <ul class="menu-nav">
          <li><span>Hola, <?php echo htmlspecialchars($_SESSION["usuario"]); ?></span></li>
          <li><a href="index.html#pedido">Nuevo pedido</a></li>
          <li><a href="logout.php" class="btn-contacto">Cerrar sesión</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="seccion contenedor">
    <h1>Panel de cliente — Café Aroma</h1>
    <p><strong>Correo registrado:</strong> <?php echo htmlspecialchars($_SESSION["correo"] ?? ""); ?></p>

    <?php if ($mensaje_pedido !== ""): ?>
      <p><strong><?php echo htmlspecialchars($mensaje_pedido); ?></strong></p>
    <?php endif; ?>

    <section class="seccion">
      <h2>Historial de pedidos (archivo <code>pedidos_cafe_aroma.txt</code>)</h2>
      <pre><?php echo htmlspecialchars($historial); ?></pre>
    </section>
  </main>
</body>
</html>