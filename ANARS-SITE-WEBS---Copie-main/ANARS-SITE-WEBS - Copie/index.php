<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ANARS - Accueil</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  
  <style>
    :root {
      --primary-color: #0056b3;
      --secondary-color: #f8f9fa;
    }
    
    .hero-section {
      background: linear-gradient(135deg, #0056b3 0%, #003d7a 100%);
      color: white;
      padding: 60px 0;
    }

    .card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: none;
      border-radius: 15px;
    }

    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }

    .icon-box {
      font-size: 2.5rem;
      color: var(--primary-color);
      margin-bottom: 15px;
    }

    .nav-link {
      font-weight: 500;
      transition: color 0.2s;
    }

    .btn-primary {
      border-radius: 25px;
      padding: 10px 25px;
    }

    @media (min-width: 768px) {
      .hero-section {
        padding: 100px 0;
      }
    }
  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
    <div class="container">
      <a id="admin-trigger" class="navbar-brand fw-bold text-primary" href="#">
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
  

  

  <header class="hero-section">
    <div class="container text-center">
      <h1 class="display-4 fw-bold mb-4">Bienvenue à l’ANARS</h1>
      <p class="lead mb-5 mx-auto" style="max-width: 800px;">
        L’Association Nationale des Retraités de la Sonatel est votre espace de solidarité. 
        Nous œuvrons pour le bien-être et le lien social entre tous les anciens collaborateurs.
      </p>
      <div class="d-grid gap-2 d-md-block">
        <a href="apropos.php" class="btn btn-light btn-lg me-md-2">Découvrir l'association</a>
        <a href="communiquer.php" class="btn btn-outline-light btn-lg">Nous rejoindre</a>
      </div>
    </div>
  </header>

  <section class="py-5 bg-light">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="fw-bold">Nos Services & Ressources</h2>
        <div class="mx-auto bg-primary" style="height: 3px; width: 60px;"></div>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="card shadow-sm h-100 text-center p-4">
            <div class="card-body">
              <div class="icon-box"><i class="bi bi-newspaper"></i></div>
              <h5 class="card-title fw-bold">Actualités</h5>
              <p class="card-text text-muted">Restez informé des dernières décisions et nouvelles de l'association.</p>
              <a href="actualite.php" class="btn btn-link text-decoration-none fw-bold">Lire la suite →</a>
            </div>
          </div>
        </div>
        
        <div class="col-md-4">
          <div class="card shadow-sm h-100 text-center p-4">
            <div class="card-body">
              <div class="icon-box"><i class="bi bi-file-earmark-pdf"></i></div>
              <h5 class="card-title fw-bold">Documents utiles</h5>
              <p class="card-text text-muted">Téléchargez vos formulaires, guides et rapports annuels en un clic.</p>
              <a href="document.php" class="btn btn-link text-decoration-none fw-bold">Accéder aux fichiers →</a>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card shadow-sm h-100 text-center p-4">
            <div class="card-body">
              <div class="icon-box"><i class="bi bi-calendar-event"></i></div>
              <h5 class="card-title fw-bold">Calendrier</h5>
              <p class="card-text text-muted">Ne manquez aucun événement : réunions, sorties et assemblées.</p>
              <a href="calendrier.php" class="btn btn-link text-decoration-none fw-bold">Voir l'agenda →</a>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card shadow-sm h-100 text-center p-4">
            <div class="card-body">
              <div class="icon-box"><i class="bi bi-tsunami"></i></div> <h5 class="card-title fw-bold">Pèlerinage</h5>
              <p class="card-text text-muted">Organisation et accompagnement pour vos voyages religieux.</p>
              <a href="pelerinage.php" class="btn btn-link text-decoration-none fw-bold">S'informer →</a>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card shadow-sm h-100 text-center p-4">
            <div class="card-body">
              <div class="icon-box"><i class="bi bi-chat-quote"></i></div>
              <h5 class="card-title fw-bold">Communiquer</h5>
              <p class="card-text text-muted">Partagez vos annonces ou témoignages avec les autres membres.</p>
              <a href="communiquer.php" class="btn btn-link text-decoration-none fw-bold">Publier un message →</a>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card shadow-sm h-100 text-center p-4 bg-primary text-white">
            <div class="card-body d-flex flex-column justify-content-center">
              <h5 class="card-title fw-bold">Besoin d'aide ?</h5>
              <p class="card-text">Notre équipe est à votre écoute pour toute question administrative.</p>
              <a href="contact.php" class="btn btn-light mt-2">Nous contacter</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer class="bg-dark text-white py-5">
    <div class="container text-center">
      <div class="row mb-4">
        <div class="col-md-12">
          <h3 class="fw-bold mb-3">ANARS</h3>
          <p class="text-secondary">Association Nationale des Retraités de la Sonatel</p>
          <div class="d-flex justify-content-center gap-3 fs-4">
            <a href="#" class="text-white"><i class="bi bi-facebook"></i></a>
            <a href="#" class="text-white"><i class="bi bi-envelope-at-fill"></i></a>
          </div>
        </div>
      </div>
      <hr class="border-secondary">
      <p class="mb-1">© 2026 ANARS - Tous droits réservés</p>
      <small class="text-secondary">Développé pour et par les retraités du Sénégal</small>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    let logoClicks = 0;
    let clickTimer;
    document.getElementById('admin-trigger').addEventListener('click', function(e) {
        e.preventDefault();
        logoClicks++;
        clearTimeout(clickTimer);
        if (logoClicks === 3) {
            window.location.href = 'admin_login.php';
            logoClicks = 0;
        }
        clickTimer = setTimeout(() => { logoClicks = 0; }, 2000); // Réinitialise après 2 secondes
    });
  </script>
</body>
</html>