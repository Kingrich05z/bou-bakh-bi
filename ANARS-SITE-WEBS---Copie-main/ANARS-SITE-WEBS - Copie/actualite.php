<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ANARS - Portail des Retraités du Sénégal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
     
        .carousel-item img {
            height: 350px;
            object-fit: cover;
        }
  
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        section[id] {
            scroll-margin-top: 70px;
        }

        @media (min-width: 768px) {
            .carousel-item img {
                height: 600px;
            }
        }
    </style>
</head>
<body>

    
  
  <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
    <div class="container">



        
      <a class="navbar-brand fw-bold text-primary" href="#">
        <i class="bi bi-telephone-outbound-fill me-2"></i>ANARS
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">

          <li class="nav-item"><a class="nav-link active" href="index.php">Accueil</a></li>

          <li class="nav-item"><a class="nav-link" href="apropos.php">À propos</a></li>

          <li class="nav-item"><a class="nav-link" href="actualite.php">Actualités</a></li>

          <li class="nav-item"><a class="nav-link" href="document.php">Documents</a></li>

          <li class="nav-item"><a class="nav-link" href="calendrier.php">Calendrier</a></li>

          <li class="nav-item"><a class="nav-link" href="pelerinage.php">Pèlerinage</a></li>

          <li class="nav-item"><a class="nav-link" href="communiquer.php">Communiquer</a></li>
           <li class="nav-item ms-lg-3"></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>

            <a class="btn btn-outline-primary" href="conexion.php"><i class="bi bi-person-circle me-1"></i> Se connecter</a>

          </li>
        </ul>    
      </div>
    </div>
  </nav>



    <header id="heroHeader" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroHeader" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroHeader" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroHeader" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="ANARS Reçoit Samba Sene (8).jpg" class="d-block w-100" alt="Bienvenue">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                    <h2 class="display-4 fw-bold">Bienvenue sur ANARS</h2>
                    <p class="lead">Le portail d’actualités dédié aux retraités du Sénégal.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="ANARS Reçoit Samba Sene (20).jpg" class="d-block w-100" alt="Santé">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                    <h2>Infos Santé</h2>
                    <p>Conseils et nouvelles pour une retraite sereine.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="ANARS Reçoit Samba Sene (14).jpg" class="d-block w-100" alt="Loisirs">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                    <h2>Loisirs & Communauté</h2>
                    <p>Restez actifs et connectés avec vos pairs.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroHeader" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroHeader" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </header>

    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Dernières Actualités</h2>
                <hr class="mx-auto" style="width: 60px; height: 3px; background: #0d6efd;">
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="ANARS Reçoit Samba Sene (20).jpg" class="card-img-top" alt="actu1">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">ANARS Reçoit Samba Sene</h5>
                            <p class="card-text text-muted small">Retour sur la rencontre d'échange avec M. Samba Sene.</p>
                            <a href="#actu1" class="btn btn-primary mt-auto">Lire plus</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="visite.jpg" class="card-img-top" alt="actu2">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">Visite à Rufisque</h5>
                            <p class="card-text text-muted small">Identification des sites pour le futur Musée des Télécommunications.</p>
                            <a href="#actu2" class="btn btn-primary mt-auto">Lire plus</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="AG.jpg" class="card-img-top" alt="actu3">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">Réunion Intersyndicale</h5>
                            <p class="card-text text-muted small">Discussion sur les enjeux de l'immeuble intergénérationnel.</p>
                            <a href="#actu3" class="btn btn-primary mt-auto">Lire plus</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light border-top">
        <div class="container">
            
            <article id="actu1" class="row mb-5 py-4 bg-white rounded shadow-sm align-items-center">
                <div class="col-lg-6">
                    <div id="carouselActu1" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner rounded">
                            <div class="carousel-item active"><img src="ANARS Reçoit Samba Sene (8).jpg" class="d-block w-100" alt="..."></div>
                            <div class="carousel-item"><img src="ANARS Reçoit Samba Sene (14).jpg" class="d-block w-100" alt="..."></div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselActu1" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselActu1" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
                    </div>
                </div>
                <div class="col-lg-6 mt-3 mt-lg-0">
                    <h3 class="fw-bold">ANARS Reçoit Samba Sene</h3>
                    <p class="text-muted">Publié le 15 Janvier 2025</p>
                    <p>Texte détaillé de l’activité : description complète de la rencontre avec Samba Sene, objectifs, moments forts, discours, et retombées pour l’ANARS.</p>
                </div>
            </article>

            <article id="actu2" class="row mb-5 py-4 bg-white rounded shadow-sm align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <div id="carouselActu2" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner rounded">
                            <div class="carousel-item active"><img src="visite.jpg" class="d-block w-100" alt="..."></div>
                            <div class="carousel-item"><img src="visite.jpg" class="d-block w-100" alt="..."></div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselActu2" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselActu2" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1 mt-3 mt-lg-0">
                    <h3 class="fw-bold">1ère visite à Rufisque</h3>
                    <p class="text-muted">Mission Patrimoine</p>
                    <p>Texte détaillé sur la visite de Rufisque : objectifs de la mission, identification des sites pour le futur musée et impressions des participants.</p>
                </div>
            </article>

        </div>
    </section>

    <section class="py-5 bg-dark text-white">
        <div class="container text-center">
            <h2 class="mb-5 fw-bold">NOS PROJETS MAJEURS</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="p-4 border border-secondary rounded shadow-sm h-100">
                        <h4 class="text-success">Musée des Télécommunications</h4>
                        <p>Préserver l'histoire technique du Sénégal et la transmettre aux nouvelles générations.</p>
                        <a href="#" class="btn btn-outline-success">En savoir plus</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-4 border border-secondary rounded shadow-sm h-100">
                        <h4 class="text-primary">Tour Intergénérationnelle</h4>
                        <p>Un projet immobilier innovant créant un pont entre les aînés et la jeunesse.</p>
                        <a href="#" class="btn btn-outline-primary">Découvrir le projet</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-primary text-white py-5">
        <div class="container text-center">
            <h2 class="fw-bold">Rejoignez la communauté ANARS</h2>
            <p class="mb-4">Restez connectés, informés et actifs au sein de votre association.</p>
            <a href="conexion.php" class="btn btn-light btn-lg px-5 shadow-sm">Se connecter</a>
        </div>
    </section>

    <footer class="bg-dark text-secondary py-5">
        <div class="container text-center">
            <p class="mb-1 text-white">© 2025 ANARS - Association Nationale des Retraités du Sénégal</p>
            <small>Site conçu pour le confort et l'information des retraités.</small>
            <div class="mt-3">
                <a href="#" class="text-secondary me-3">Mentions légales</a>
                <a href="#" class="text-secondary">Confidentialité</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>