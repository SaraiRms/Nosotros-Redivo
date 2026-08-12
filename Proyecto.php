<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redivo | Innovación Conectada</title>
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

<!-- hero -->
<section>
    <header class="video-problematica">
        <div class="video-fondo"></div>
        <video autoplay muted loop playsinline class="video-prbl">
            <source src="video/zapateria.mp4" type="video/mp4">
        </video>

        <div class="hero-content">
            <div class="container text-center text-white">
                <h1 class="display-2 fw-bold">Redivo - Connected innovation</h1>
                <p class="lead">Transforming </p>
            </div>
        </div>
    </header>
</section>
<!-- hero Fin -->

<!-- Problematica Introducción -->
<section id="problematica" class="py-5 bg-light">
    
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="tittle-equipo">Market Issue</h2>
            <br>
            <h2>Zapateria Garcia y Hermanos</h2>
        </div>
        <div>
            <img src="image/Logo_Zapateria.png" alt="Zapateria Garcia y Hermanos" width="350" class="d-block mx-auto">
        </div>
        <div>
            <p class="problem">The company is dedicated to the sale and distribution of footwear in Jalisco, with its headquarters in Guadalajara and branches in Zapopan, Ciudad Guzmán, Puerto Vallarta, Lagos de Moreno, and San Juan de los Lagos.</p>  
        </div>
    </div>
</section>
<!-- Fin Problematica Introducción -->

<!-- Detalles de la Problematica -->
<section>
    <div class="problematica-section py-5">
        <div class="container">
            
        <div class="problematica-detalles mb-4">
                <div class="img-problematica-detalles">
                    <img src="image/problematica-detalles.jpg" alt="Detalles de la Problematica">
                </div>
                <div class="problematica-detalles-text">
                    <h3 class="dificultades">Challenges to Be Addressed</h3>
                    <p class="fw-bold mb-1">• Inventory: <p> Product control in warehouses is carried out manually, which increases the risk of errors and delays in distribution.</p></p>
                    <p class="fw-bold mb-1">• Orders: <p>Frequent delays and incomplete deliveries due to interpretation errors and lack of coordination.</p></p>
                    <p class="fw-bold mb-1">• Distribution: <p>Inefficient route planning and lack of knowledge about sales volume by area.</p></p>
                    <p class="fw-bold mb-1">• Communication: <p>Limited visibility between branches and headquarters, which limits efficiency and commercial growth.</p></p>
                </div>
            </div> 

            <!-- Detalles de la Solución -->
            <div class="problematica-detalles probleamtica-detalles-blue">
                <div class="problematica-detalles-text">
                    <h3 class="dificultades">Proposed Solutions</h3>
                    <p>• Centralize the information of inventories and orders.</p>
                    <p>• Optimize the route planning for distribution.</p>
                    <p>• Improve communication between branches and headquarters.</p>
                    <p>• Strengthen the commercial strategy and presence in new locations.</p>
                    <!-- <a href="">Ver más</a> -->
                </div>
                <div class="img-problematica-detalles">
                    <img src="image/solucion.jpeg" alt="Detalles de la Solución">
                </div>
            </div>
            <!-- FIN Detalles de la Solución -->

        </div>
    </div>
</section>
<!-- FIN Detalles de la Problematica -->


<!--- Esquemas -->
<section id="schemes-carousel" class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-navy">Project Schematics & Architecture</h2>
                    <p class="text-secondary lead">Visualizing the system structure</p>
                </div>

                <div id="carouselRedivoSchemes" class="carousel slide carousel-fade shadow-lg rounded-4 overflow-hidden" data-bs-ride="carousel">
                    
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselRedivoSchemes" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#carouselRedivoSchemes" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <!-- <button type="button" data-bs-target="#carouselRedivoSchemes" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        <button type="button" data-bs-target="#carouselRedivoSchemes" data-bs-slide-to="3" aria-label="Slide 4"></button>
                        <button type="button" data-bs-target="#carouselRedivoSchemes" data-bs-slide-to="4" aria-label="Slide 5"></button> -->
                    </div>

                    <div class="carousel-inner">
                        
                        <div class="carousel-item active" data-bs-interval="6000"> 
                            <img src="image/Caso_de_uso.png" class="d-block mx-auto" width="600" alt="Overall System Architecture Diagram">
                        </div>

                        <div class="carousel-item" data-bs-interval="6000">
                            <img src="image/EntidadRelación_Zapatería.drawio_Nuevo.png" class="d-block mx-auto" width="1000" alt="User Role & Permissions Schema">
                        </div>

                        <!-- <div class="carousel-item" data-bs-interval="6000">
                            <img src="" class="d-block w-100" alt="Contract Management Process Flow">
                        </div>

                        <div class="carousel-item" data-bs-interval="6000">
                            <img src="" class="d-block w-100" alt="Payment & Billing Integration Diagram">
                        </div>

                        <div class="carousel-item" data-bs-interval="6000">
                            <img src="" class="d-block w-100" alt="Mobile App Synchronization Diagram">
                        </div> -->

                    </div> <button class="carousel-control-prev" type="button" data-bs-target="#carouselRedivoSchemes" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselRedivoSchemes" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>

                </div> </div>
        </div>
    </div>
</section>
<!--- Esquemas Fin -->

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