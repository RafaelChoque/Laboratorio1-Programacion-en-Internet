<?php
// Recepción de datos vía POST 
$email = $_POST['correo'] ?? '';
$pass = $_POST['clave'] ?? '';

// Validación de datos (puedes cambiarlos por los que gustes) 
$user_db = "erlan@salesiana.bo";
$pass_db = "123456";

// Respuesta al cliente 
if ($email === $user_db && $pass === $pass_db) {
    echo "ok";
} else {
    echo "error";
}
?>