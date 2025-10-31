<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Academy - Webinaires</title>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"><!--icon-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><!--link bootstrap-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@600&display=swap" rel="stylesheet"><!--font-->
    <link rel="stylesheet" href="../stylish/style.css" />
  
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
          <li class="nav-item"><a class="nav-link" href="bibliothéque.php" style="color: #014423;">Bibliothèque</a></li>
          <li class="nav-item"><a class="nav-link active" href="webinaiire.php" style="color: #014423; font-weight: bold ;">Webinaires</a></li>
          <li class="nav-item"><a class="nav-link" href="forum.php" style="color: #014423;">Forum</a></li>
          <li class="nav-item"><a class="nav-link" href="support.php" style="color: #014423;">Support</a></li>
        </ul>
  
        <!-- BOUTONS -->
        <div class="d-flex gap-3">
          <a href="singup.php"><button class="btn" style="border: 1px solid #FFBA49; color: #014423;">S'inscrire</button></a>
          <a href="login.php"><button class="btn" style="background-color: #FFBA49; color: white;">Se connecter</button></a>
        </div>
      </div>
    </div>
  </nav>
  
  <div class="container-principal">
    <!-- Hero Section -->
    <section class="py-5" style="background-color: rgba(107, 191, 89, 0.10);">
        <div class="container">
          <div class="row align-items-center">
            <!-- Texte à gauche -->
            <div class="col-md-4">
              <h2 class="mb-4" style="color: #014423; font-size: 30px; font-weight: bold;">
                Plongez au cœur de<br>l’actualité bancaire
              </h2>
      
              <ul class="list-unstyled mb-4">
                <li class="d-flex align-items-center mb-2">
                  <span class="me-2" style="width: 12px; height: 12px; background-color: #7FCA9D; border-radius: 50%; display: inline-block;"></span>
                  Gestion de patrimoine
                </li>
                <li class="d-flex align-items-center mb-2">
                  <span class="me-2" style="width: 12px; height: 12px; background-color: #7FCA9D; border-radius: 50%; display: inline-block;"></span>
                  Innovation digitale dans la banque
                </li>
                <li class="d-flex align-items-center">
                  <span class="me-2" style="width: 12px; height: 12px; background-color: #7FCA9D; border-radius: 50%; display: inline-block;"></span>
                  Financement des PME
                </li>
              </ul>
      
              <a href="inscriweb.php" class="btn text-white px-4 py-2" style="background-color: #009640; border-radius: 06px;">
                Commencez à apprendre
              </a>
            </div>
      
            <!-- Image à droite -->
            <div class="col-md-8 text-center mt-4 mt-md-0">
              <img src="../images/Group 71.png" alt="Webinaire" class="img-fluid" width="814px" height="474.23px">
            </div>
          </div>
        </div>
      </section>

       <!-- Calendar Section -->
    <section class="calendar bg-light py-5">
      <div class="container text-center mt-5">
        <h3 class="text-center mb-2" style="font-size: 40px; color: #014423; font-family: 'Roboto', sans-serif; font-weight: 600;">
          Ne manquez aucun webinaire ! Suivez notre calendrier <br>
          pour rester à jour et profiter de chaque session en direct.<br><br>
        </h3>
      
        <div class="calendar-container mt-5 flex-wrap d-flex gap-4 justify-content-center">
          <!-- Calendrier -->
          <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-center calendar-header">
              <span class="calendar-nav" onclick="changeMonth(-1)">&#8249;</span>
              <h5 class="calendar-title" id="monthYear">Juillet 2025</h5>
              <span class="calendar-nav" onclick="changeMonth(1)">&#8250;</span>
            </div>
            <div class="calendar-grid" id="calendarDays" style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 10px;">
              <!-- Jours générés dynamiquement -->
            </div>
          </div>
      
          <!-- Événements -->
          <div class="col-md-7 mt-4 mt-md-0">
            <center><div class="event-header mb-4" id="event-date" style="color: #333333; font-weight: bold;">Juillet 12, Lundi</div></center>
      
            <div class="mb-3">
              <div class="hour-label">2 PM</div>
              <div class="event-box" id="event1">gestion de l’argent au quotidien</div>
            </div>
      
            <div class="mb-3">
              <div class="hour-label ">4 PM</div>
              <div class="event-box" id="event2">Épargne et investissements</div>
            </div>
          </div>
        </div>
      </div>

     

    <!-- Séminaires -->
    <section class="seminars">
        <div class="container text-center mt-5">
          <h3 class="text-center mb-5" style="font-size: 40px; color: #014423; font-family: 'Roboto', sans-serif; font-weight: 600;">
            Découvrez les séminaires à venir <br>
            et enrichissez vos compétences financières en direct.
          </h3>
      
          <div class="row">
            <!-- Séminaire -->
            <div class="col-md-4 mb-4" style="transition: transform 0.3s;">
              <div class="seminar-card h-100">
                <a href=""><img src="../images/s1.png" alt="Education financière" class="w-100"></a>
                <div class="p-3 text-start">
                  <h5 class="seminar-title">L'éducation financière pour tous : comprendre, gérer, anticiper</h5>
                  <p class="seminar-desc">Sensibilisation aux bases de la gestion du crédit et de la planification financière.</p>
                  <div class="d-flex align-items-center gap-3 seminar-info">
                    <span><i class="fa-regular fa-clock me-1"></i>11:00am – 03:00pm</span>
                    <span><i class="fa-solid fa-location-dot me-1"></i>La Fayette</span>
                  </div>
                </div>
              </div>
            </div>
      
            <!-- Duplique cette structure pour chaque carte -->
            <div class="col-md-4 mb-4" style="transition: transform 0.3s;">
             <div class="seminar-card h-100">
           <a href=""><img src="../images/s2.png" alt="Transformation digitale" class="w-100"></a>      
                <div class="p-3 text-start">
                  <h5 class="seminar-title">La transformation digitale du secteur bancaire</h5>
                  <p class="seminar-desc">Comment les banques s’adaptent aux nouveaux outils numériques</p>
                  <div class="d-flex align-items-center gap-3 seminar-info">
                    <span><i class="fa-regular fa-clock me-1"></i>11:00am – 03:00pm</span>
                    <span><i class="fa-solid fa-location-dot me-1"></i>La Marsa</span>
                  </div>
                </div>
              </div>
            </div>
      
            <!-- Continue avec les autres blocs similaires... -->
             <!-- Duplique cette structure pour chaque carte -->
            <div class="col-md-4 mb-4" style="transition: transform 0.3s;">
                <div class="seminar-card h-100">
                  <a href=""><img src="../images/s3.png" alt="Transformation digitale" class="w-100"></a>
                  <div class="p-3 text-start">
                    <h5 class="seminar-title">La transformation digitale du secteur bancaire</h5>
                    <p class="seminar-desc">Comment les banques s’adaptent aux nouveaux outils numériques</p>
                    <div class="d-flex align-items-center gap-3 seminar-info">
                      <span><i class="fa-regular fa-clock me-1"></i>11:00am – 03:00pm</span>
                      <span><i class="fa-solid fa-location-dot me-1"></i>La Marsa</span>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Duplique cette structure pour chaque carte -->
            <div class="col-md-4 mb-4" style="transition: transform 0.3s;">
                <div class="seminar-card h-100">
                 <a href="semin.php"><img src="../images/s4.png" alt="Transformation digitale" class="w-100"></a>
                  <div class="p-3 text-start">
                    <h5 class="seminar-title">La transformation digitale du secteur bancaire</h5>
                    <p class="seminar-desc">Comment les banques s’adaptent aux nouveaux outils numériques</p>
                    <div class="d-flex align-items-center gap-3 seminar-info">
                      <span><i class="fa-regular fa-clock me-1"></i>11:00am – 03:00pm</span>
                      <span><i class="fa-solid fa-location-dot me-1"></i>La Marsa</span>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Duplique cette structure pour chaque carte -->
            <div class="col-md-4 mb-4" style="transition: transform 0.3s;">
                <div class="seminar-card h-100">
                  <a href=""><img src="../images/s5.png" alt="Transformation digitale" class="w-100"></a>
                  <div class="p-3 text-start">
                    <h5 class="seminar-title">La transformation digitale du secteur bancaire</h5>
                    <p class="seminar-desc">Comment les banques s’adaptent aux nouveaux outils numériques</p>
                    <div class="d-flex align-items-center gap-3 seminar-info">
                      <span><i class="fa-regular fa-clock me-1"></i>11:00am – 03:00pm</span>
                      <span><i class="fa-solid fa-location-dot me-1"></i>La Marsa</span>
                    </div>
                  </div>
                </div>
              </div>
      
            <!-- Dernier exemple -->
            <div class="col-md-4 mb-4" style="transition: transform 0.3s;">
              <div class="seminar-card h-100">
                <a href=""><img src="../images/s6.png" alt="Soft skills" class="w-100"></a>
                <div class="p-3 text-start">
                  <h5 class="seminar-title">Les soft skills essentiels dans les métiers bancaires</h5>
                  <p class="seminar-desc">Communication, prise de décision dans les environnements bancaires.</p>
                  <div class="d-flex align-items-center gap-3 seminar-info">
                    <span><i class="fa-regular fa-clock me-1"></i>11:00am – 03:00pm</span>
                    <span><i class="fa-solid fa-location-dot me-1"></i>La Marsa</span>
                  </div>
                </div>
              </div>
            </div>
      
          </div>
        </div>
      </section>
      

    <!-- Replay -->
    <section class="replay-section py-5">
        <div class="container">
          <div class="row align-items-center">
            
            <!-- Partie gauche : Texte + bouton -->
            <div class="col-md-6 mb-4 mb-md-0">
              <h2 style="color: #014423; font-family: 'Roboto', sans-serif; font-weight: 700;">
                Rattrapez les sessions passées
              </h2>
              <p style="font-family: 'Roboto', sans-serif; font-weight: 400; font-size: 1.1rem;">
                Revivez nos derniers webinaires à la demande <BR>et approfondissez vos connaissances quand vous le souhaitez.
              </p>
      
              <a href="replays.php" class="btn btn-outline-custom mt-3 d-inline-flex align-items-center">
                <span class="arrow-circle me-2">
                  <i class="fas fa-arrow-right"></i>
                </span>
                Explorer tous les replays
              </a>
            </div>
      
            <!-- Partie droite : Image -->
            <div class="col-md-6 text-center">
              <img src="../images/replays.png" alt="Webinaire replay" class="img-fluid" style="max-height: 400px;">
            </div>
      
          </div>
        </div>
      </section>

    <!-- Testimonials -->
    <section class="testimonial-section py-5">
        <div class="container">
          <div class="row align-items-center">
      
            <!-- Image à gauche -->
           <div class="col-md-6 mb-4 mb-md-0 text-center"> 
   <img 
    id="imageTemoignage" 
    src="../images/apprennants.png" 
    alt="Témoignage utilisateur" 
    class="img-fluid" 
    style="max-height: 600px;"
    onclick="changerImage()"
     >
    </div>
      
            <!-- Texte à droite -->
            <div class="col-md-6">
              <h2 style="color: #014423; font-family: 'Roboto', sans-serif; font-weight: 700;">
                Ce que nos apprenants ont à dire
              </h2>
              <p style="font-family: 'Roboto', regular; font-weight: 400; font-size: 1.1rem;">
                Bank Academy a reçu plus de 100 k évaluations positives <BR>de la part de ses utilisateurs à travers le monde.<br><br>
                Et vous ? Merci de partager votre avis.
              </p>
      
              <a href="#" class="btn btn-outline-custom mt-3 d-inline-flex align-items-center">
                <span class="arrow-circle me-2">
                  <i class="fas fa-arrow-right"></i>
                </span>
                Partagez votre évaluation
              </a>
            </div>
      
          </div>
        </div>
      </section>
       
  </div>

  <!--newsletter-->

      <section class="newsletter-section  ">
        <div class="container">
          <div class="row justify-content-between align-items-center">
      
            <!-- Partie gauche : texte -->
            <div class="col-md-4 mb-3 mb-md-0">
              <p style="font-family: 'Roboto', sans-serif; font-weight: 600; font-size: 1.2rem; color: #333333;">
                Inscrivez-vous à notre newsletter
              </p>
            </div>
      
            <!-- Partie centre : input -->
            <div class="col-md-5 mb-3 mb-md-0">
              <input type="email" class="form-control newsletter-input" placeholder="Commencez ici !" />
            </div>
      
            <!-- Partie droite : bouton -->
            <div class="col-md-3 text-md-end text-center">
              <button class="btn newsletter-btn">S’abonner</button>
            </div>
      
          </div>
        </div>
        </section>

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

       <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../scripts/scriptweb.js"></script>
      
</body>
</html>
