<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redivo | Innovación Conectada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style/Access.css">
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
                    <a href="Login.php" class="btn-redivo text-decoration-none">Access</a>
                </div>
            </div>
        </div>
    </nav>
<!--- Navegador Fin --->

<! ---- Formulario --->
<section class="fondo-access">
    <div class="caja-login"> 
        <h2>Iniciar Sesión</h2>
        <form action="menu.php" method="post" enctype="application/x-www-form-urlencoded">
            
            <div class="input-group">
                <label for="usr">Usuario</label>
                <input type="text" id="usr" name="usr" placeholder="Tu usuario" onfocus="entroEnFoco(this)" onblur="salioDeFoco(this); revisarObligatorio(this);" />
            </div>

            <div class="input-group">
                <label for="pwd">Contraseña</label>
                <input type="password" id="pwd" name="pwd" placeholder="••••••••" onfocus="entroEnFoco(this)" onblur="salioDeFoco(this); revisarLongitud(this, 8);" />
            </div>

            <input type="submit" value="Ingresar" class="btn-ingresar" />
        </form>
    </div>
</section>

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


<script>
    function entroEnFoco(elemento) {
	elemento.className='enfoco';
}

function salioDeFoco(elemento) {
	elemento.className='';
	
}

function revisarObligatorio(elemento) {
	if (elemento.value=="") {
		elemento.className='error';	
        alert("El usuario esta vacio");
	} else {
		elemento.className='';	
	}
}

function revisarLongitud(elemento, minimoDeseado) {
	if (elemento.value!="") {
		var dato = elemento.value;
		if (dato.length<minimoDeseado) {
			elemento.className='error';	
            alert("La contraseña debe ser de 8 caracteres");
		} else {
			elemento.className='';	
		}
	}
}

function revisarNumerico(elemento) {
	if (elemento.value!="") {
		var dato = elemento.value;
		if (isNaN(dato)) {
			elemento.className='error';
            alert("Debe ser un valor numérico.");
		} else {
			if (dato>=5) {
				elemento.className='';
			} else {
				elemento.className='error';
				alert("La cantidad minima es de $5 pesos.");
			}
		}
	}
}
</script>

    <?php
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
        if ($_GET["error"] == "si") {
            echo "<p style='color:red; font-size:0.8em; margin-top:10px;'>VERIFICA TUS DATOS</p>";
        }
    ?>

    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>