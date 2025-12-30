<?php
// Script temporal para generar el hash de la contraseña del administrador.
// Ejecuta este archivo en tu navegador una vez.

$contrasena_plana = 'admin12345';
$hash = password_hash($contrasena_plana, PASSWORD_DEFAULT);

echo "Contraseña plana: " . htmlspecialchars($contrasena_plana) . "<br>";
echo "<strong>HASH GENERADO:</strong> " . htmlspecialchars($hash);


?>