<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Academy - Replays
    </title>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"><!--icon-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><!--link bootstrap-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@600&display=swap" rel="stylesheet"><!--font-->
    <link rel="stylesheet" href="../stylish/stylerep.css" />
  
</head>
<body>
<!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="../index.php"><img src="../images/logo6....png" alt="Webinaire" class="img-fluid rounded" width="114px" height="92px"></a>
            
             <!-- TOGGLER (pour mobile) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
  
      <!-- CONTENU NAVBAR -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-5 me-auto mb-2 mb-lg-0 gap-4"> <!-- liens poussés à droite avec ms-auto et gap-5 -->
          <li class="nav-item"><a class="nav-link" href="cours.php" style="color: #014423;">Cours</a></li>
          <li class="nav-item"><a class="nav-link active" href="bibliothéque.php" style="color: #014423;">Bibliothèque</a></li>
          <li class="nav-item"><a class="nav-link" href="webinaiire.php" style="color: #014423;">Webinaires</a></li>
          <li class="nav-item"><a class="nav-link" href="forum.php" style="color: #014423;">Forum</a></li>
          <li class="nav-item"><a class="nav-link" href="support.php" style="color: #014423;">Support</a></li>
        </ul>
  
        <!-- BOUTONS -->
        <div class="d-flex gap-3">
         <a href="singup.php">  <button class="btn" style="border: 1px solid #FFBA49; color: #014423;">S'inscrire</button></a>
          <a href="login.php"><button class="btn" style="background-color: #FFBA49; color: white;">Se connecter</button></a>
        </div>
      </div>
    </div>
  </nav>

  <div class="container-principal">

  <section class="section-sessions">
    <h2>Rattrapez les sessions passées</h2>
  </section><br><br>

   <section class="Replays py-5">
  <div class="container">
    <!-- Titre principal -->
    <div class="header mb-4">
      <h2 class="section-title">Replays</h2>
    </div>

    <!-- Barre de recherche et filtres -->
    <div class="row align-items-center mb-5">
      <!-- Barre de recherche -->
      <div class="col-md-4 mb-3 mb-md-0">
        <div class="search-bar position-relative">
          <input type="text" class="form-control border-success" placeholder="Rechercher" />
          <i class="fas fa-search search-icon text-secondary"></i>
        </div>
      </div>

      
<!-- Trier par + Catégorie + Filtre alignés à droite -->
<div class="col-md-8 text-md-end d-flex justify-content-end align-items-center gap-2">
  <span class="text-muted">Trier par</span>

  <select class="form-select border-success w-auto">
    <option>Catégorie</option>
    <option>Finance</option>
    <option>Comptabilité</option>
  </select>

<button class="btn btn-outline-success d-inline-flex align-items-center gap-2">
  <i class="fas fa-filter" ></i>
  Filtre
</button>
</div>

    <!-- Blocs des replays -->
    <div class="row g-4">
      <!-- Replay 1 -->
      <div class="col-md-6">
        <div class="card shadow-sm">
          <img src="../images/1.png" class="card-img-top" alt="Replay Image 1" />

          <div class="card-body">
            <div class="d-flex align-items-center mb-2 text-muted" style="font-size: 14px;">
              <span class="me-2"><i class="fas fa-user icon-orange"></i> Amine Tayehi</span>
              <span><i class="fas fa-calendar-alt icon-orange"></i> Mars 24, 2023</span>
            </div><br>
            <h5 class="card-title mb-3" style="font-size: 26px; font-weight: 600; color: #333333; font-family: Roboto, sans-serif;">
              Comprendre le crédit bancaire : mécanismes et risques
            </h5><br>

            <button class="btn btn-custom">
             Regarder <i class="fas fa-arrow-right"></i>
            </button>
          </div>

          
        </div>
      </div>

      <!-- Replay 2 -->
      <div class="col-md-6">
        <div class="card shadow-sm">
          <img src="../images/2.png" class="card-img-top" alt="Replay Image 2" />

          <div class="card-body">
            <div class="d-flex align-items-center mb-2 text-muted" style="font-size: 14px;">
              <span class="me-2"><i class="fas fa-user icon-orange"></i> Aymen Ktatfi</span>
              <span><i class="fas fa-calendar-alt icon-orange"></i> Avril 28, 2024</span>
            </div><br>
            <h5 class="card-title mb-3" style="font-size: 26px; font-weight: 600; color: #333333; font-family: Roboto, sans-serif;">
              Lecture simplifiée d’un bilan comptable pour non-financiers
            </h5><br>

            <button class="btn btn-custom">
            Regarder <i class="fas fa-arrow-right"></i>
            </button>
        </div>
      </div>
    </div>

      <!-- Replay 3 -->
      <div class="col-md-6">
        <div class="card shadow-sm">
          <img src="../images/3.png" class="card-img-top" alt="Replay Image 1" />

          <div class="card-body">
            <div class="d-flex align-items-center mb-2 text-muted" style="font-size: 14px;">
              <span class="me-2"><i class="fas fa-user icon-orange"></i> Amine Tayehi</span>
              <span><i class="fas fa-calendar-alt icon-orange"></i> Juin 20, 2025</span>
            </div><br>
            <h5 class="card-title mb-3" style="font-size: 26px; font-weight: 600; color: #333333; font-family: Roboto, sans-serif;">
              Comprendre le crédit bancaire : mécanismes et risques
            </h5><br>

            <button class="btn btn-custom">
             Regarder <i class="fas fa-arrow-right"></i>
            </button>
          </div>

          
        </div>
      </div>

      <!-- Replay 4 -->
      <div class="col-md-6">
        <div class="card shadow-sm">
          <img src="../images/4.png" class="card-img-top" alt="Replay Image 2" />

          <div class="card-body">
            <div class="d-flex align-items-center mb-2 text-muted" style="font-size: 14px;">
              <span class="me-2"><i class="fas fa-user icon-orange"></i> Hanen Ghrissi</span>
              <span><i class="fas fa-calendar-alt icon-orange"></i> Septembre  28, 2023</span>
            </div><br>
            <h5 class="card-title mb-3" style="font-size: 26px; font-weight: 600; color: #333333; font-family: Roboto, sans-serif;">
              Lecture simplifiée d’un bilan comptable pour non-financiers
            </h5><br>

            <button class="btn btn-custom" onclick="window.location.href='watchrep.php'">
            Regarder <i class="fas fa-arrow-right"></i>
            </button>
        </div>
      </div>
    </div>

      <!-- Replay 5 -->
      <div class="col-md-6">
        <div class="card shadow-sm">
          <img src="../images/5.png" class="card-img-top" alt="Replay Image 1" />

          <div class="card-body">
            <div class="d-flex align-items-center mb-2 text-muted" style="font-size: 14px;">
              <span class="me-2"><i class="fas fa-user icon-orange"></i> Ons Kachai</span>
              <span><i class="fas fa-calendar-alt icon-orange"></i> Avril 17, 2024</span>
            </div><br>
            <h5 class="card-title mb-3" style="font-size: 26px; font-weight: 600; color: #333333; font-family: Roboto, sans-serif;">
              Comprendre le crédit bancaire : mécanismes et risques
            </h5><br>

            <button class="btn btn-custom">
             Regarder <i class="fas fa-arrow-right"></i>
            </button>
          </div>

          
        </div>
      </div>

      <!-- Replay 6 -->
      <div class="col-md-6">
        <div class="card shadow-sm">
          <img src="../images/6.png" class="card-img-top" alt="Replay Image 2" />

          <div class="card-body">
            <div class="d-flex align-items-center mb-2 text-muted" style="font-size: 14px;">
              <span class="me-2"><i class="fas fa-user icon-orange"></i> Amel Chouaib</span>
              <span><i class="fas fa-calendar-alt icon-orange"></i> Mars 28, 2025</span>
            </div><br>
            <h5 class="card-title mb-3" style="font-size: 26px; font-weight: 600; color: #333333; font-family: Roboto, sans-serif;">
              Lecture simplifiée d’un bilan comptable pour non-financiers
            </h5><br>

            <button class="btn btn-custom">
            Regarder <i class="fas fa-arrow-right"></i>
            </button>
        </div>
      </div>

     

    </div>
  </div>
  </section>

<div class="pagination">
  <button class="arrow-btn" id="prevBtn">&larr;</button>
  <a href="replays.php" class="page-btn ">1</a>
  <a href="page2.php" class="page-btn">2</a>
  <a href="page3.php" class="page-btn">3</a>
  
  <button class="arrow-btn" id="nextBtn">&rarr;</button>
</div>
   <!-- Footer -->
    <footer class="footer mt-5 pt-5 pb-3" style="background-color: #f1f1f1; height: 450px;">
        <div class="container">
      
          <!-- Partie haute -->
          <div class="row text-start mb-5">
            
            <!-- Cours -->
            <div class="col-md-3 mb-4">
              <h6 class="footer-title">Cours</h6>
              <ul class="footer-links">
                <li><a href="#">Cours débutant</a></li>
                <li><a href="#">Cours intermédiaire</a></li>
                <li><a href="#">Cours avancé</a></li>
                <li><a href="#">Cours expert</a></li>
                <li><a href="#">Webinaire</a></li>
              </ul>
            </div>
      
            <!-- Bibliothèque -->
            <div class="col-md-3 mb-4">
              <h6 class="footer-title">Bibliothèque</h6>
              <ul class="footer-links">
                <li><a href="#">Articles</a></li>
                <li><a href="#">Documents</a></li>
                <li><a href="#">Études de cas</a></li>
                <li><a href="#">Rapport</a></li>
              </ul>
            </div>
      
            <!-- Informations -->
            <div class="col-md-3 mb-4">
              <h6 class="footer-title">Information</h6>
              <ul class="footer-links">
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Support</a></li>
                <li><a href="#">Forum</a></li>
              </ul>
            </div>
      
            <!-- Company -->
            <div class="col-md-3 mb-4">
              <h6 class="footer-title">Company</h6>
              <ul class="footer-links">
                <li><a href="#">Nos avantages</a></li>
                <li><a href="#">Feedbacks</a></li>
                <li><a href="#">Contact us</a></li>
                <li><a href="#">Études de cas</a></li>
              </ul>
            </div>
           </div>
      
           <!-- Partie basse -->
           <div class="row align-items-center text-center text-md-start">
            
            <!-- Logo -->
            <div class="col-md-4 mb-3 mb-md-0">
              <img src="../images/logo6....png" alt="Logo" style="width: 78px; height: 63px;">
            </div>
      
            <!-- Liens légaux -->
            <div class="col-md-4 mb-3 mb-md-0">
              <a href="#" class="footer-legal">Terms</a> |
              <a href="#" class="footer-legal">Privacy</a> |
              <a href="#" class="footer-legal">Cookies</a>
            </div>
      
            <!-- Réseaux sociaux -->
            <div class="col-md-4">
              <a href="#" class="social-icon me-5"><i class="fab fa-linkedin-in"></i></a>
              <a href="#" class="social-icon me-5"><i class="fab fa-facebook-f"></i></a>
              <a href="#" class="social-icon me-5"><i class="fab fa-twitter"></i></a>
            </div>
      
          </div>
      
        </div>
      </footer>
</div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../scripts/script.js"></script>
 
  </body>
  </html>











