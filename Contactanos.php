<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redivo | Contacto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style/styles.css">
</head>

<body>
<!-- Navegador -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="image/Logo1.png" height="65" alt="Logo de Redivo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto align-items-center gap-lg-4">
                    <a href="Proyecto.php" class="text-decoration-none" style="font-size: 1rem;">Project</a>
                    <a href="Contactanos.php" class="text-decoration-none" style="font-size: 1rem;">Contact</a>
                    <a href="Access.php" class="btn-redivo text-decoration-none">Access</a>
                </div>
            </div>
        </div>
    </nav>
<!--- Navegador Fin --->

<!-- Formulario de contacto -->
<section id="contacto-split" class="why-choose-us py-5 fondo-contacto">

    <div class="container py-4 rounded-4 shadow-sm border border-light-subtle">
        <div class="row align-items-center g-0">
            
            <!-- Columna Izquierda: Información -->
            <div class="col-lg-6 p-5 bg-light-subtle rounded-start-4">
                <div class="pe-xl-5">
                    <h2 class="display-5 fw-bold mb-3">Ponte en contacto</h2>
                    <p class="lead text-secondary fs-6">No dudes en contactarnos para recibir más información o solicitar una cotización.</p>
                    
                    <hr class="my-5 opacity-25">

                    <div class="mb-4">
                        <h6 class="text-uppercase fw-bold text-muted mb-2 small" style="letter-spacing: 1.5px;">OFICINAS</h6>
                        <p class="fs-6 text-dark opacity-90 fw-semibold mb-0">Calle Independencia, No. 55 Col. Centro, CP. 44100</p>
                        <p class="fs-6 text-dark opacity-90 fw-semibold">Guadalajara, Jalisco, México</p>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-uppercase fw-bold text-muted mb-2 small" style="letter-spacing: 1.5px; ">Correo</h6>
                        <a href="mailto:red-ivo@solutions.com" class="fs-6 fw-bold text-decoration-none" style="color: var(--redivo-blue);">red-ivo@solutions.com</a>
                    </div>

                    <div>
                        <h6 class="text-uppercase fw-bold text-muted mb-2 small" style="letter-spacing: 1.5px;">TELÉFONO</h6>
                        <a href="tel:+523312686426" class="fs-6 fw-bold text-decoration-none" style="color: var(--redivo-blue);">+52 331 268 6426</a>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha: Formulario -->
            <div class="col-lg-6 p-5">
                <h3 class="fw-bold mb-4">Envía un mensaje</h3>

                <form id="formulario">
                    <div class="mb-3">
                        <label for="nombre" class="form-label fw-bold text-white">Nombre<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nombre" placeholder="Andrés Redivo" name="nombre" required>
                    </div>

                    <div class="mb-3">
                        <label for="correo" class="form-label fw-bold text-white">Correo electrónico<span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="correo" placeholder="ejemplo@mail.com" name="correo" required>
                    </div>

                    <div class="mb-3">
                        <label for="telefono" class="form-label fw-bold text-white">Número de teléfono<span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="telefono" placeholder="+52 331 234 5678" name="telefono" required>
                    </div>

                    <div class="mb-3">
                        <label for="mensaje" class="form-label fw-bold text-white">Mensaje</label>
                        <textarea class="form-control" id="mensaje" rows="4" placeholder="¿Cómo podemos ayudarte?" name="mensaje"></textarea>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-lg px-5 fw-bold">Enviar</button>
                    </div>

                    <p id="información" class="text-center mt-3 fw-bold" style="min-height: 24px;"></p>
                </form>
            </div>

        </div>
    </div>

</section>
<!-- Formulario de contacto FIN -->


<!-- Footer -->
<footer class="bg-dark text-white py-5 mt-7">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-4 text-center text-md-start mb-4 mb-md-0">
                <h3 class="fw-bold mb-0">Red<span class="text-primary">ivo</span></h3>
                <p class="small opacity-75">Connected innovation.</p>
            </div>

            <div class="col-md-4 text-center mb-4 mb-md-0">
                <h6 class="text-uppercase fw-bold mb-3" style="letter-spacing: 2px;">Our Team</h6>
                <p class="small mb-1">Adahir • Andrés • Sarai • Carlos</p>
            </div>

            <div class="col-md-4 text-center text-md-end">
                <h6 class="text-uppercase fw-bold mb-3">Our policies</h6>
                <div class="d-flex justify-content-center justify-content-md-end gap-3">
                    <a href="Politica-privacidad.php" class="text-white text-decoration-none opacity-75 hover-opacity-100">Privacy Policy</a>
                    <a href="#" class="text-white text-decoration-none opacity-75 hover-opacity-100">Security policy</a>
                </div>
            </div>
        </div>

        <hr class="my-4 opacity-25">

        <div class="row">
            <div class="col text-center">
                <p class="small mb-0 opacity-50">
                    &copy; 2026 Redivo Technology Group. All rights reserved. 
                    <br>Designed with by the Redivo Team.
                </p>
            </div>
        </div>
    </div>
</footer>
<!-- Footer Fin -->


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>