<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title >Redivo | Innovación Conectada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style/styles.css">
</head>

<body>
<!-- Navegador -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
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
        <header class="video-header-local">
            
            <video autoplay muted loop playsinline class="video-bg">
                <source src="video/mesa_blanca.mp4" type="video/mp4"> 
            </video>

            <div class="video-overlay"></div>
            
            <div class="container">
                <div class="text-center">
                    <div class="text-start">
                        <h1 class="mega-title">
                        We turn <br> 
                        <span class="outline-text">Vision</span> into <br>
                        Elite <span class="accent-blue">Code</span>.
                        </h1>
                        <p class="desc">
                        At Redivo, we don't just offer solutions; we're the partner that ensures your growth and profitability go hand in hand, with no obstacles along the way.
                        </p>
                        <div class="cta-group d-flex align-items-center">
                            <a href="#trabajo" class="btn-main">Our work</a>
                        </div>
                    </div>
                </div>
            </div>          
        </header>
    </section>
<!--hero -->

<!-- Nosotros -->
    <section id="equipo" class="py-5 bg-light">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="tittle-equipo">Our Team</h2>
            </div> 

            <div class="row row-cols-2 g-4 justify-content-center" style="max-width: 700px; margin:0 auto;">

                <div class="col">
                    <button class="team-photo-btn" type="button" data-bs-toggle="collapse" data-bs-target="#info-andres" aria-expanded="false" aria-controls="info-andres">
                        <img src="image/Andrewes.png" alt="Andres Ovando">
                        <span class="team-photo-toggle">+</span>
                        <span class="team-photo-label">Andrés Ovando</span>
                    </button>
                    <div class="collapse" id="info-andres">
                        <div class="team-info-panel">
                            <p class="team-role mb-1">Product Owner & DataBase Developer</p>
                            <p class="team-sub mb-0">Co-Founder &amp; Especialidad</p>
                            <p class="team-desc">Manager of department of IT.</p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <button class="team-photo-btn" type="button" data-bs-toggle="collapse" data-bs-target="#info-sarai" aria-expanded="false" aria-controls="info-sarai">
                        <img src="image/Pato.png" alt="Sarai Ramos">
                        <span class="team-photo-toggle">+</span>
                        <span class="team-photo-label">Sarai Ramos</span>
                    </button>
                    <div class="collapse" id="info-sarai">
                        <div class="team-info-panel">
                            <p class="team-role mb-1">UX Designer & Developer of Frontend.</p>
                            <p class="team-sub mb-0">Co-Founder &amp; Especialidad</p>
                            <p class="team-desc">Developer of Frontend.</p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <button class="team-photo-btn" type="button" data-bs-toggle="collapse" data-bs-target="#info-adahir" aria-expanded="false" aria-controls="info-adahir">
                        <img src="image/Adahir.png" alt="Adahir Mendez">
                        <span class="team-photo-toggle">+</span>
                        <span class="team-photo-label">Adahir Mendez</span>
                    </button>
                    <div class="collapse" id="info-adahir">
                        <div class="team-info-panel">
                            <p class="team-role mb-1">Developer Backend & DataBase Developer</p>
                            <p class="team-sub mb-0">Co-Founder &amp; Especialidad</p>
                            <p class="team-desc">Developer Backend.</p>
                        </div>
                    </div>
                </div>
            
                <div class="col">
                    <button class="team-photo-btn" type="button" data-bs-toggle="collapse" data-bs-target="#info-carlos" aria-expanded="false" aria-controls="info-Carlos">
                        <img src="image/Carlangas.png" alt="Carlos Rodriguez">
                        <span class="team-photo-toggle">+</span>
                        <span class="team-photo-label">Carlos Rodriguez</span>
                    </button>
                    <div class="collapse" id="info-carlos">
                        <div class="team-info-panel">
                            <p class="team-role mb-1">Developer Backend & Analystic</p>
                            <p class="team-sub mb-0">Co-Founder &amp; Especialidad</p>
                            <p class="team-desc">Developer Backend.</p>
                        </div>
                    </div>
                </div>

            </div>
            <br>
            <br>
            <div class="text-center mb-5">
                <h2 class="tittle-equipo">About us</h2>
                <br>
                <p class="desc">
                    We are a technology company dedicated to facilitating and strengthening the growth of small and medium-sized businesses. <br>
                     We focus on providing practical, accessible solutions tailored to the real needs of our clients.
                </p>
            </div> 

        </div>
    </section>
<! -- Nosotros Fin -- >

<!-- Misión, Visión y Valores -->
<section id="nosotros" class="py-5 bg-light">
    <div class="container text-center mb-5">
        <h2 class="fw-bold mb-5" style="color: var(--dark-navy);">Our Philosophy</h2>
        
        <div class="row g-4 justify-content-center">
            <div class="col-12 col-md-4">
                <div class="card-elite-click p-4" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMision">
                    <div class="icon-circle mb-3">
                        <img src="image/MISION.png" alt="Mision" width=120>
                    </div>
                    <h4>Mission</h4>
                    <p class="small text-muted">Click to discover our purpose.</p>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card-elite-click p-4" data-bs-toggle="offcanvas" data-bs-target="#offcanvasVision">
                    <div class="icon-circle mb-3">
                        <img src="image/VISION.png" alt="Visión" width=120>
                    </div>
                    <h4>Vision</h4>
                    <p class="small text-muted">Click to see where we're heading.</p>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card-elite-click p-4" data-bs-toggle="offcanvas" data-bs-target="#offcanvasValores">
                    <div class="icon-circle mb-3">
                        <img src="image/VALORES.png" alt="Valores" width=120>
                    </div>
                    <h4>Values</h4>
                    <p class="small text-muted">Click to learn about our pillars.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasMision">
        <div class="offcanvas-header border-bottom">
            <h5 class="fw-bold text-primary">Mission</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-4">
            <p class="fs-5 text-secondary">The mission of our company is to make people's lives easier through technological innovation by offering practical and accessible solutions to improve quality of life.</p>
            <video autoplay muted loop playsinline width="350">
                <source src="video/mision.mp4" type="video/mp4"> 
            </video>
        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasVision">
        <div class="offcanvas-header border-bottom">
            <h5 class="fw-bold text-primary">Vision</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-4">
            <p class="fs-5 text-secondary">To be recognized as a reliable partner in the technological field for small and medium-sized businesses, standing out for our practical solutions and commitment to delivering tangible results.</p>
            <video autoplay muted loop playsinline width="350">
                <source src="video/vision.mp4" type="video/mp4"> 
            </video>
        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasValores">
        <div class="offcanvas-header border-bottom">
            <h5 class="fw-bold text-primary">Values</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-4">
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><img src="image/punto.svg" alt="" width=20>  Commitment</li>
                <li class="list-group-item"><img src="image/punto.svg" alt="" width=20>  Transparency</li>
                <li class="list-group-item"><img src="image/punto.svg" alt="" width=20>  Continuous Improvement</li>
                <li class="list-group-item"><img src="image/punto.svg" alt="" width=20>  Integrity</li>
                <li class="list-group-item"><img src="image/punto.svg" alt="" width=20>  Sustainability</li>
            </ul>
            <img src="image/val.jpg" alt="Valores" class="img-fluid rounded mt-4">
        </div>
    </div>
</section>
<! -- Misión, Visión y Valores -- >

<!-- Por qué elegirnos -->
<section class="why-choose-us py-5" id="trabajo">
    <div class="container text-center">

        <div class="row justify-content-center mb-5">
            <div class="col-lg-8">
                <h2 class="display-4 fw-bold mb-2" style="color: var(--dark-navy);">Why choose us?</h2>
            </div>
        </div>

        <!-- Tarjetas -->
        <div class="tarjeta-grid">
           
            <div class="bento-card tarjeta-Grande">
                <div class="bento-content text-start">
                    <h3 class="fw-bold">Controlled Growth</h3>
                    <p class="text-secondary">Scalability without losing control or the quality of your processes.</p>
                </div>
                <div class="bento-image-wrapper">
                    <img src="image/Controlled_Growth.png" alt="Crecimiento controlado" class="bento-img">
                </div>
            </div>

            <!-- Tajetas de enmedio -->
            <div class="bento-card">
                <div class="bento-content text-start">
                    <h3 class="fw-bold">Error Minimization</h3>
                    <p class="text-secondary">Processes that reduce failures and their impact on your profitability.</p>
                </div>
                <div class="bento-image-wrapper">
                    <img src="image/Error_Minimization.jpeg" alt="Minimización de errores" class="bento-img">
                </div>
            </div>

            <div class="bento-card">
                <div class="bento-content text-start">
                    <h3 class="fw-bold">Operational Efficiency</h3>
                    <p class="text-secondary">Faster operations and fewer bottlenecks in your workflow.</p>
                </div>
                <div class="bento-image-wrapper">
                    <img src="image/Operational_Efficiency.jpeg" alt="Eficiencia Operativa" class="bento-img">
                </div>
            </div>

            <div class="bento-card">
                <div class="bento-content text-start">
                    <h3 class="fw-bold">Continuous Innovation</h3>
                    <p class="text-secondary">Tools and strategies always at the forefront of technology.</p>
                </div>
                <div class="bento-image-wrapper">
                    <img src="image/Continuous_Innovation.jpeg" alt="Innovación Continua" class="bento-img">
                </div>
            </div>

            <div class="bento-card">
                <div class="bento-content text-start">
                    <h3 class="fw-bold">Adaptability and Customization</h3>
                    <p class="text-secondary">Solutions tailored to the company, not the other way around.</p>
                </div>
                <div class="bento-image-wrapper">
                    <img src="image/Adaptability_Customization.jpeg" alt="Adaptabilidad y Personalización" class="bento-img">
                </div>
            </div>

            <div class="bento-card tarjeta-Grande">
                <div class="bento-content text-start">
                    <h3 class="fw-bold">Informed Decision-Making</h3>
                    <p class="text-secondary">Clear data and metrics to make information-based decisions.</p>
                </div>
                <div class="bento-image-wrapper">
                    <img src="image/Informed_Decision-Making.jpeg" alt="Decisiones Informadas" class="bento-img">
                </div>
            </div>

        </div>
    </div>
</section> 
<! -- Fin Por qué elegirnos -- >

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