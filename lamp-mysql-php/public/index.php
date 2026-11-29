<?php
// Página de comprobación del entorno LAMP.
mysqli_report(MYSQLI_REPORT_OFF);
$db = new mysqli('127.0.0.1', 'vagrant', 'vagrant', 'vagrant');
$mysql = $db->connect_errno
    ? 'sin conexión (' . $db->connect_error . ')'
    : 'conectado, versión ' . $db->server_info;
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>LAMP con Vagrant</title>
</head>
<body>
  <h1>Entorno LAMP funcionando</h1>
  <ul>
    <li>PHP: <?= PHP_VERSION ?></li>
    <li>MySQL: <?= htmlspecialchars($mysql) ?></li>
  </ul>
  <p><a href="/phpmyadmin/">Abrir phpMyAdmin</a></p>
</body>
</html>
