<?php

$nombre = $_POST['nombre'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$correo = $_POST['correo'] ?? '';
$evento = $_POST['evento'] ?? '';
$fecha = $_POST['fecha'] ?? '';
$invitados = $_POST['invitados'] ?? '';
$ubicacion = $_POST['ubicacion'] ?? '';
$comentarios = $_POST['comentarios'] ?? '';

$servicios = '';

if (isset($_POST['servicios'])) {
    $servicios = implode(', ', $_POST['servicios']);
}

$mensaje = "🍽️ *NUEVA SOLICITUD DE COTIZACIÓN ZAVATY*%0A%0A";
$mensaje .= "👤 Nombre: $nombre%0A";
$mensaje .= "📱 Teléfono: $telefono%0A";
$mensaje .= "📧 Correo: $correo%0A";
$mensaje .= "🎉 Evento: $evento%0A";
$mensaje .= "📅 Fecha: $fecha%0A";
$mensaje .= "👥 Invitados: $invitados%0A";
$mensaje .= "📍 Ubicación: $ubicacion%0A";
$mensaje .= "🍴 Servicios: $servicios%0A";
$mensaje .= "📝 Comentarios: $comentarios";

$numero = "573001234567"; // Cambia por tu número

header("Location: https://wa.me/$numero?text=$mensaje");
exit;
?>