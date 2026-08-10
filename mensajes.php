<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="Login.css">
    <title>Document</title>
</head>

<?php
session_start();
 
if (!isset($_SESSION['usuario'])) {
    header("Location: Login.php");
    exit();
}
 
require_once 'Conexion.php';
$claseConexion = new ClaseConexion();
$conn = $claseConexion->EstableceConexion();
 
$sql = "SELECT nombre, correo, telefono, mensaje, fecha_creacion FROM mensajes ORDER BY fecha_creacion DESC";
$resultado = $conn->query($sql);
?>

<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold" style="color: #2b1c61;">Mensajes Recibidos</h2>
            <span class="text-muted">
                Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['nombre'] ?? $_SESSION['usuario']); ?></strong>
            </span>
        </div>
 
        <!-- Tarjetas de mensajes -->
        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <div class="row">
                <?php while ($fila = $resultado->fetch_assoc()): ?>
                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title fw-bold"><?php echo htmlspecialchars($fila['nombre']); ?></h5>
                                <p class="card-text mb-1"><strong>Correo:</strong> <?php echo htmlspecialchars($fila['correo']); ?></p>
                                <p class="card-text mb-1"><strong>Teléfono:</strong> <?php echo htmlspecialchars($fila['telefono']); ?></p>
                                <p class="card-text mb-2"><?php echo htmlspecialchars($fila['mensaje']); ?></p>
                                <p class="text-muted small mb-0"><?php echo $fila['fecha_creacion']; ?></p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">Aún no hay mensajes registrados.</div>
        <?php endif; ?>
 
        <!-- Botón cerrar sesión -->
        <div class="text-center mt-4">
            <a href="Login.php" class="btn btn-secondary">Cerrar Sesión</a>
        </div>
 
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

