<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Academy - Webinaires</title>
     <!-- affichage de l'icon toggler  -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

     <!-- Bootstrap Icons de verification -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Font Awesome (réseaux sociaux, etc.) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

 
    <link rel="stylesheet" href="stylish/index.css">

 
</head>
  
</head>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php"><img src="images/logo6....png" alt="Webinaire" class="img-fluid rounded" width="114px" height="92px"></a>
            
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
  <span class="navbar-toggler-icon"></span>
</button>
  
      <!-- CONTENU NAVBAR -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-5 me-auto mb-2 mb-lg-0 gap-4"> <!-- liens poussés à droite avec ms-auto s heya left et gap-5 espace entre les liens -->
          <li class="nav-item"><a class="nav-link" href="pages/cours.php" style="color: #014423;">Cours</a></li>
          <li class="nav-item"><a class="nav-link" href="pages/bibliothéque.php" style="color: #014423;">Bibliothèque</a></li>
          <li class="nav-item"><a class="nav-link active" href="pages/webinaiire.php" style="color: #014423;">Webinaires</a></li>
          <li class="nav-item"><a class="nav-link" href="pages/forum.php" style="color: #014423;">Forum</a></li>
          <li class="nav-item"><a class="nav-link" href="pages/support.php" style="color: #014423;">Support</a></li>
        </ul>
  
        <!-- BOUTONS -->
        <div class="d-flex gap-3">
          <a href="pages/singup.php"><button class="btn"  id="signupBtn"  style="border: 1px solid #FFBA49; color: #014423;">S'inscrire</button></a>
          <a href="pages/login.php"><button class="btn" id="loginBtn" style="background-color: #FFBA49; color: white;">Se connecter</button></a>
        </div>
        <button id="logoutBtn" style="display:none;">Se déconnecter</button>
      </div>
    </div>
  </nav>


<body>

     <section class="header-section container"><!--centre le contenu et ajoute des marges sur les côtés.-->
    <div class="row align-items-center">
      <!-- Partie gauche -->
      <div class="col-md-6"><!--m taille meduim wenty mechi dima tekhou 6 colonnes m ligne-->
        <h1 class="header-title">Gère ton capital <br>avec  génie</h1>
        <p class="header-paragraph">
          Accède à des modules interactifs, des outils concrets<br>
           et des certificats reconnus pour piloter tes finances <br>en toute confiance.
        </p>


        <button class="cta-button">Explorer les cours</button>
      </div>

      <!-- Partie droite -->
      <div class="col-md-6 header-image text-center">
        <img src="images/headerimg.png" alt="Image illustrative">
      </div>
    </div>
  </section>


  <div class="transition-image text-center">
  <img src="images/transition.png" alt="Image transitoire" class="img-fluid">
</div>

<section class="section-cours container">
  <!-- Titre -->
  <h2 style="color: #014423;">Cours populaires</h2>

  <!-- Boutons de filtre -->
  <div class="filter-buttons mb-5">
    <button class="btn btn-all">Tous les cours</button>
    <button class="btn btn-filter">Finance</button>
    <button class="btn btn-filter">Entrepreneuriat</button>
    <button class="btn btn-filter">Économie</button>
    <button class="btn btn-filter">Budget</button>
  </div>

  <!-- 4 blocs de cours -->
  <div class="row text-start">
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="course-image" >
      <img src="images/c1.png" alt="Cours 1" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1); " > <!--2 shadow vertical w 6 flow-->
    </div>


     <div class="course-card">
  <div class="text-14">+ 40 Étudiants</div><br>
  <div class="text-10">5 - 05 Mai 2025</div>
  <div class="title-15">Services financiers numériques</div>
  <div class="paragraph-14">
    Apprenez à gérer vos revenus, suivre vos dépenses et construire un budget simple mais efficace.
  </div>

  <div class="bottom-course">
    <img src="images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
        <div class="course-image">
      <img src="images/c2.png" alt="Cours 2" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0,0,0,0.1); ">
    </div>
      <div class="course-card">
        <div class="text-14">+ 11 Etudiants</div><br>
        <div class="text-10">1 - 20 Mai 2025</div>
        <div class="title-15">Investissement intelligent</div>
        <div class="paragraph-14">
          Découvrez les bases de l’investissement actions, obligations, risques et stratégies pour débutants.
        </div>

         <div class="bottom-course">
    <img src="images/njoum.png" alt="Illustration" >
    <div class="number">(20)</div>
    <button class="btn-voir">Voir les cours</button>
  </div>
      </div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
        <div class="course-image">
      <img src="images/c3.png" alt="Cours 3" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
    </div>
      <div class="course-card">
       
        <div class="text-14">+ 23 Etudiants</div><br>
        <div class="text-10">1 - 28 Mai 2025</div>
        <div class="title-15">Comprendre les crédits et les dettes</div>
        <div class="paragraph-14">
          Explorez les différents types de crédits, comment les utiliser de façon responsable et éviter le surendettement.
        </div>


         <div class="bottom-course">
    <img src="images/njoum.png" alt="Illustration"  >
    <div class="number">(30)</div>
    <button class="btn-voir">Voir les cours</button>
  </div>
      </div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
     <div class="course-image">
      <img src="images/c4.png" alt="Cours 4" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
    </div>
      <div class="course-card">
        <div class="text-14">+ 34 Etudiants</div><br>
        <div class="text-10">2 - 07 Mai 2025</div>
        <div class="title-15">L’épargne et ses objectifs</div>
        <div class="paragraph-14">
         Mettez en place une stratégie d’épargne réaliste et motivante pour réaliser vos projets personnels.
        </div>
         <div class="bottom-course">
    <img src="images/njoum.png" alt="Illustration" >
    <div class="number">(9)</div>
    <button class="btn-voir">Voir les cours</button>
  </div>
      </div>
      
    </div>
  </div>
</section>


<section class="section-benefits py-5"><!--py padding vertical-->
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Partie gauche -->
      <div class="col-lg-6 mb-5">
        <h2 class="section-title">Nos avantages clés</h2><br><br>
        <p class="section-subtitle">BankAcademy vous offre un apprentissage sur-mesure,
             pensé pour allier expertise, flexibilité et impact professionnel.</p><br>

  <div class="row mb-4">
    <!-- Bloc 1 -->
    <div class="col-sm-6 mb-4">
      <div class="benefit-box">
        <div class="benefit-icon"><i class="bi bi-check-circle-fill"></i></div>
        <div>
          <h3 class="benefit-title">Formateurs experts</h3>
          <p class="benefit-text">Des professionnels du secteur financier partagent leurs meilleures 
            pratiques et retours d’expérience concrets.</p>
        </div>
      </div>
    </div>

    <!-- Bloc 2 -->
    <div class="col-sm-6 mb-4">
      <div class="benefit-box">
        <div class="benefit-icon"><i class="bi bi-check-circle-fill"></i></div>
        <div>
          <h3 class="benefit-title">Flexibilité totale</h3>
          <p class="benefit-text">Accès 24/7 sur tous vos appareils, hors-ligne ou en mobilité, 
            selon votre rythme et vos contraintes.</p>
        </div>
      </div>
    </div>

    <!-- Bloc 3 -->
    <div class="col-sm-6 mb-4">
      <div class="benefit-box">
        <div class="benefit-icon"><i class="bi bi-check-circle-fill"></i></div>
        <div>
          <h3 class="benefit-title">Certifications valorisantes</h3>
          <p class="benefit-text">Obtenez un certificat reconnu qui valorise vos compétences, renforce votre 
            crédibilité et donne un nouvel élan à votre carrière.</p>
        </div>
      </div>
    </div>

    <!-- Bloc 4 -->
    <div class="col-sm-6 mb-4">
      <div class="benefit-box">
        <div class="benefit-icon"><i class="bi bi-check-circle-fill"></i></div>
        <div>
          <h3 class="benefit-title">Se préparer au succès</h3>
          <p class="benefit-text">Suivez des parcours adaptés à votre profil pour 
            booster votre carrière et atteindre plus rapidement vos objectifs.</p>
        </div>
      </div>
    </div>
   </div>
   </div>

      <!-- Partie droite -->
      <div class="col-lg-6 text-center">
        <img src="images/avantage.png" alt="Illustration" class="img-fluid">
      </div>
    </div>
  </div>
</section>



<section class="section-about py-5">
  <div class="container">
    <div class="row align-items-center">
      <!-- Partie gauche : Image principale -->
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="images/mrakeb.png" alt="Image à gauche" class="img-fluid rounded">
      </div>

      <!-- Partie droite : Contenu à propos -->
      <div class="col-md-6">
        <!-- Intro -->
         <div class="d-flex align-items-center mb-3">
  <img src="images/propos.svg" alt="Icône" class="me-2" style="width: 24px; height: 24px;">
  <p class="about-label mb-0">À PROPOS DE NOUS</p>
</div>
        <h2 class="about-title">Nous rendons l’apprentissage financier simple, accessible et engageant</h2>
        <p class="about-subtitle">
          Notre mission est de démocratiser l’éducation financière à travers des cours interactifs, des webinaires pratiques, des quiz engageants et des certifications reconnues. 
          Que vous soyez étudiant, entrepreneur ou curieux, notre plateforme vous guide pas à pas avec des contenus pensés pour vous.
        </p>

        <!-- Bloc 1 -->
        <div class="about-feature d-flex mb-4">
          <img src="images/apprentiss.png" alt="Icone 1" class="me-3" style="width: 40px; height: 40px;">
          <div>
            <h3 class="feature-title">Apprentissage visuel et interactif</h3>
            <p class="feature-text">Des supports clairs, vidéos courtes et illustrations concrètes pour mieux retenir et pratiquer.</p>
          </div>
        </div>

        <!-- Bloc 2 -->
        <div class="about-feature d-flex mb-4">
          <img src="images/maitrise.png" alt="Icone 2" class="me-3" style="width: 40px; height: 40px;">
          <div>
            <h3 class="feature-title">Maîtrise à votre rythme</h3>
            <p class="feature-text">Grâce à nos outils intuitifs, vous suivez votre parcours où vous voulez, quand vous voulez.</p>
          </div>
        </div>

        <!-- Bouton -->
        <button class="btn btn-commencer">Commencer</button>
      </div>
    </div>
  </div>
</section>

<section class="section-stats text-center">
  <h2 class="stats-title">Maîtrisez la banque digitale</h2>
  <p class="stats-subtitle">Notre plateforme ne se limite pas à réduire les déchets alimentaires : elle génère un impact positif pour tous.
     Que vous soyez un partenaire ou un utilisateur, voici les bénéfices clés que vous pouvez attendre.</p>

  <div class="container">
    <div class="row gx-4 gy-4 justify-content-center">

      <!-- Block 1 -->
      <div class="col-md-4">
        <div class="stat-box" style="background-color: #F0FAF3;">
          <div class="stat-number">01</div>
          <h3 class="stat-heading">Une révolution en marche</h3>
          <p class="stat-desc">La banque passe au digital, rendant les services plus rapides et accessibles.</p>
        </div>
      </div>

      <!-- Block 2 - bordered -->
      <div class="col-md-4">
        <div class="stat-box bordered">
          <div class="stat-number">02</div>
          <h3 class="stat-heading">Des outils à portée de main</h3>
          <p class="stat-desc">Applications, paiements mobiles, et virements instantanés simplifient la vie.</p>
        </div>
      </div>

      <!-- Block 3 -->
      <div class="col-md-4">
        <div class="stat-box" style="background-color: #F0FAF3;">
          <div class="stat-number">03</div>
          <h3 class="stat-heading">La sécurité avant tout</h3>
          <p class="stat-desc">Les banques renforcent la protection des données et des transactions.</p>
        </div>
      </div>

      <!-- Block 4 - bordered -->
      <div class="col-md-4">
        <div class="stat-box bordered">
          <div class="stat-number">04</div>
          <h3 class="stat-heading">Plus d’inclusion</h3>
          <p class="stat-desc">Le digital ouvre la banque à ceux qui en étaient exclus, surtout en zones rurales.</p>
        </div>
      </div>

      <!-- Block 5 -->
      <div class="col-md-4">
        <div class="stat-box" style="background-color: #F0FAF3;">
          <div class="stat-number">05</div>
          <h3 class="stat-heading">De nouveaux acteurs</h3>
          <p class="stat-desc">Les néo-banques et fintechs réinventent la relation bancaire.</p>
        </div>
      </div>

      <!-- Block 6 - bordered -->
      <div class="col-md-4">
        <div class="stat-box bordered">
          <div class="stat-number">06</div>
          <h3 class="stat-heading">Se former pour suivre</h3>
          <p class="stat-desc">Comprendre la banque digitale devient essentiel pour gérer son argent efficacement.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="module-section py-5">
  <div class="container">
    <div class="row align-items-center" style="margin-top:-100px;">
      
      <!-- Image à gauche -->
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="images/flexible.png" alt="Illustration" class="img-fluid" style="width: 596.28px; height: 698.23px; margin-left: 20px;">
      </div>

      <!-- Contenu à droite -->
      <div class="col-md-6">
        <div class="module-content mx-auto">
          <h2 class="module-title">Apprentissage flexible et complet</h2>
          <p class="module-subtitle">
            Explorez des cours interactifs, des quiz engageants, 
            des webinaires en direct et des certificats valorisants — accessibles à votre rythme, où que vous soyez.
          </p>
          <button class="btn-explorer">Explorer les modules</button>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="module-section py-5">
  <div class="container">
    <div class="row align-items-center" style="margin-top:-50px;">
      
     

      <!-- Contenu à gauche  -->
      <div class="col-md-6">
        <div class="module-content2 mx-auto">
          <h2 class="module-title" style="max-width: 423px;">Webinaires interactifs et en direct</h2>
          <p class="module-subtitle">
            Participez à des sessions animées par des experts du secteur, posez vos questions en temps réel 
            et échangez avec la communauté pour approfondir vos connaissances et rester à la pointe des bonnes pratiques.<br><br>
            Les webinaires vous permettent d’accéder en direct à l’expertise de professionnels du secteur,de poser vos questions en 
            temps réel, d’échanger avec la communauté et de suivre des contenus constamment mis à jour, le tout depuis votre 
            ordinateur ou votre mobile, sans contrainte géographique.
          </p>
           <div class="d-flex flex-wrap gap-3">
  <button class="btn-explorer">Explorer les modules</button>
  <a href="pages/replays.php"><button class="btn-replays">Regarder les replays</button></a>
</div>
        </div>
      </div>

       <!-- Image à droite -->
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="images/interactif.png" alt="Illustration" class="img-fluid" style="cursor: pointer; margin-left:95px;"  >
      </div>

    </div>
  </div>
</section>

<section class="section-stats text-center">
  <h2 class="stats-title">Rencontrez nos formateurs</h2>
  <p class="stats-subtitle2">Nos instructeurs sont des experts . Ils partagent leur savoir avec clarté, accompagnent chaque apprenant avec bienveillance, 
    et transforment des notions complexes en apprentissages concrets et accessibles. </p>
 
    <div class="trainers-images" style="display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; margin-top: 30px;">
 <a href="pages/expert.php"><img src="images/Instructor1.png" alt="Formateur 1" class="trainer-img"></a>
  <a href=""><img src="images/Instructor2.png" alt="Formateur 2" class="trainer-img"></a>
  <a href=""><img src="images/Instructor3.png" alt="Formateur 3" class="trainer-img"></a>
  <a href=""><img src="images/Instructor4.png" alt="Formateur 4" class="trainer-img"></a>
</div>


</section>


<section class="story-section text-center py-5">
  <div class="container">
    <p class="story-text">
     La finance n’a jamais été aussi simple ! Vidéos courtes, quiz ludiques et
      webinaires dynamiques m’ont vraiment donné confiance pour gérer mes comptes.
    </p>
    
     <img id="story-image" src="images/sabrina.png"  alt="Illustration" class="img-fluid my-4" onclick="changeStoryImage()">

    <!--ici-->
  
  </div>
 <button class="btn-share">Partager vos histoires</button>
</section>

 <script>
  const images = [
    "images/sabrina.png",
    "images/aziz.png",
    "images/salma.png",
    "images/imed.png"
  ];

  let currentImageIndex = 0;

  function changeStoryImage() {
    currentImageIndex = (currentImageIndex + 1) % images.length;
    document.getElementById("story-image").src = images[currentImageIndex];
  }
</script>

<!--newsletter-->

      <section class="newsletter-section py-5" style="background-color: #f8f9fa;">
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
      </section><br><br>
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
              <img src="images/logo6....png" alt="Logo" style="width: 78px; height: 63px;">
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

 <!-- JavaScript Bootstrap (bundle inclut Popper.js) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> <!--tsehem f dropdown link-->
  <!-- <script src="app.js"></script> -->
</body></html>