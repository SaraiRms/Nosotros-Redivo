<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$db   = "contactos_redivo";

// Datos para entrar
$usuario_valido = "Admin"; 
$pass_valida = "Admin123";

// Verificar si se enviaron los datos por POST
if (isset($_POST['usr']) && isset($_POST['pwd'])) {
    
    if ($usuario_valido === $_POST['usr'] && $pass_valida === $_POST['pwd']) {
        $_SESSION['usuario'] = $_POST['usr'];
        header("Location: mensajes.php");
        exit();
    } else {
        // Redirigir con error si los datos son incorrectos
        header("Location: Login.php?error=si");
        exit();
    }

} else {
    // Redirigir si intentan entrar directo a este archivo por URL
    header("Location: Login.php");
    exit();
}
?>