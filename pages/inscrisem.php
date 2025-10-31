<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Academy - Seminaires
    </title>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"><!--icon-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><!--link bootstrap-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@600&display=swap" rel="stylesheet"><!--font-->
    <link rel="stylesheet" href="../stylish/inscrisem.css" />
  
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
             <a href="singup.php"> <button class="btn" style="border: 1px solid #FFBA49; color: #014423;">S'inscrire</button></a>
          <a href="login.php"><button class="btn" style="background-color: #FFBA49; color: white;">Se connecter</button></a>
        </div>
      </div>
    </div>
  </nav>

 

  <section class="section-sessions">
    <h2>Formulaire d'inscription au Seminaire</h2>
  </section><br><br>

   <div class="container my-5 webinaire-form">
  <h1 class="title mb-4">INSCRIPTION AU SEMINAIRES</h1>

<h2 class="remerciement">Remerciement</h2>
  <p class="description mb-4">
    Nous vous remercions de votre intérêt pour séminaire du 25 aout à 11h. Veuiller remplir le formulaire d’inscription ci-dessous.
  </p>

  <h2 class="profile">Information de Profil</h2>

  <form>
    <div class="mb-3">
      <label for="email" class="form-label description">Email *</label>
      <input type="email" class="form-control" id="email" required>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="prenom" class="form-label description">Prénom *</label>
        <input type="text" class="form-control" id="prenom" required>
      </div>
      <div class="col-md-6 mb-3">
        <label for="nom" class="form-label description">Nom *</label>
        <input type="text" class="form-control" id="nom" required>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="naissance" class="form-label description">Date de Naissance *</label>
        <input type="date" class="form-control" id="naissance" required>
      </div>
      <div class="col-md-6 mb-3">
        <label for="sexe" class="form-label description">Sexe *</label>
        <select class="form-select" id="sexe" required>
          <option selected disabled>Choisir votre sexe</option>
          <option>Homme</option>
          <option>Femme</option>
        </select>
      </div>
    </div>

    <div class="mb-3">
      <label for="gouvernorat" class="form-label description">Gouvernorat *</label>
      <select class="form-select" id="gouvernorat" required>
        <option selected disabled>Choisir votre gouvernorat</option>
        <option>Tunis</option>
        <option>Sfax</option>
        <option>Sousse</option>
      </select>
    </div>

    <div class="mb-3">
      <label for="cite" class="form-label description">Cité *</label>
      <input type="text" class="form-control" id="cite" required>
    </div>

    <div class="mb-3">
      <label for="telephone" class="form-label description">Téléphone *</label>
      <input type="tel" class="form-control" id="telephone" required>
    </div>

    <div class="mb-3">
      <label for="education" class="form-label description">Niveau D’éducation *</label>
      <select class="form-select" id="education" required>
        <option selected disabled>Choisir une option</option>
        <option>Secondaire</option>
        <option>Licence</option>
        <option>Master</option>
        <option>Doctorat</option>
      </select>
    </div>

    <div class="mb-3">
      <label for="source" class="form-label description">
        Comment avez-vous connu la plateforme BA (Bank Academy) ?
      </label>
      <select class="form-select" id="source" required>
        <option selected disabled>Radio</option>
        <option>Facebook</option>
        <option>Instagram</option>
        <option>Amis</option>
      </select>
    </div>

    <h2 class="obligatoire">Champs Obligatoires</h2>

    <div class="form-check mb-4">
      <input class="form-check-input" type="checkbox" id="certifie" required>
      <label class="form-check-label description" for="certifie">
        Je certifie que toutes les informations fournies dans ce formulaire sont exactes et complètes. J’ai bien rempli l’ensemble des champs obligatoires et comprends que ces données sont indispensables pour valider mon inscription et accéder aux services, webinaires ou événements proposés par Bank Academy.
      </label>
    </div>

    <div class="d-flex gap-3">
      <button type="submit" class="btn btn-success inscription-btn">
        Inscription <span class="arrow">→</span>
      </button>
      <button type="reset" class="btn btn-warning annuler-btn">
        Annuler <span class="arrow">→</span>
      </button>
    </div>
  </form>
</div> <br><br><br>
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
      <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.js"></script>



</body></html>