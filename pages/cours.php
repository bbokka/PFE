<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Academy - Webinaires</title>
  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"><!--icon-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><!--link bootstrap-->
     
    <link rel="stylesheet" href="../stylish/index.css" />
  
</head>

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
          <li class="nav-item"><a class="nav-link active" href="cours.php" style="color: #014423; font-weight: bold ;">Cours</a></li>
          <li class="nav-item"><a class="nav-link" href="bibliothéque.php" style="color: #014423;">Bibliothèque</a></li>
          <li class="nav-item"><a class="nav-link" href="webinaiire.php" style="color: #014423; ">Webinaires</a></li>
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
<?php
include("config.php"); // Connexion base de données

// Récupération des cours depuis la base
$stmt = $pdo->query("SELECT c.CourseID, c.CourseName, c.Description, cat.CategoryName 
                     FROM course c
                     JOIN coursecategory cat ON c.CategoryID = cat.CategoryID");
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
  <body>

      <section class="header-section container">
    <div class="row align-items-center">
      <!-- Partie gauche -->
      <div class="col-md-6">
        <h1 class="header-title">Découvrez nos  <br>formations</h1>
        <p class="header-paragraph">
          Parcourez notre catalogue de cours interactifs, quiz, <br>
           webinaires et certifications pour développer vos  <br>compétences financières, à votre rythme et gratuitement.
        </p>
        <button class="cta-button">Explorer les cours</button>
      </div>

      <!-- Partie droite -->
      <div class="col-md-6 header-image text-center">
        <img src="../images/information.png" alt="Image illustrative">
      </div>
    </div>
  </section>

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
      <img src="../images/c1.png" alt="Cours 1" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1); " >
    </div>


     <div class="course-card">
  <div class="text-14">+ 40 Étudiants</div><br>
  <div class="text-10">5 - 05 Mai 2025</div>
  <div class="title-15">Services financiers numériques</div>
  <div class="paragraph-14">
    Apprenez à gérer vos revenus, suivre vos dépenses et construire un budget simple mais efficace.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
        <div class="course-image">
      <img src="../images/c2.png" alt="Cours 2" style="   border-top-left-radius: 14px;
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
    <img src="../images/njoum.png" alt="Illustration" >
    <div class="number">(20)</div>
    <button class="btn-voir">Voir les cours</button>
  </div>
      </div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
        <div class="course-image">
      <img src="../images/c3.png" alt="Cours 3" style="   border-top-left-radius: 14px;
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
    <img src="../images/njoum.png" alt="Illustration"  >
    <div class="number">(30)</div>
    <button class="btn-voir">Voir les cours</button>
  </div>
      </div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
     <div class="course-image">
      <img src="../images/c4.png" alt="Cours 4" style="   border-top-left-radius: 14px;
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
    <img src="../images/njoum.png" alt="Illustration" >
    <div class="number">(9)</div>
    <button class="btn-voir">Voir les cours</button>
  </div>
      </div>
      
    </div>
  </div>
</section>

<!--debutant-->

  <section class="section-cours container">
  <!-- Titre -->
  <h2 style="color: #014423;">Niveau Débutant</h2>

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
      <img src="../images/c1.png" alt="Cours 1" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1); " >
    </div>


     <div class="course-card">
  
  <div class="title-15" style="color: black;">Services financiers numériques</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  Kitani Smail
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    Découvrez comment fonctionnent les services bancaires en ligne et comment les utiliser en toute sécurité.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
        <div class="course-image">
      <img src="../images/c2.png" alt="Cours 2" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0,0,0,0.1); ">
    </div>

      <div class="course-card">
  
  <div class="title-15" style="color: black;">la Gestion Financière Personnelles</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  1 - 20 Mai 2025
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    Comprenez vos revenus, vos dépenses et apprenez à construire un budget simple et efficace.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
        <div class="course-image">
      <img src="../images/c3.png" alt="Cours 3" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
    </div>

     <div class="course-card">
  
  <div class="title-15" style="color: black;">Épargner Facilement</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  1 - 20 Mai 2025
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    Apprenez des stratégies pratiques pour mettre de l’argent de côté, même avec un petit revenu.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
     <div class="course-image">
      <img src="../images/c4.png" alt="Cours 4" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
    </div>

     <div class="course-card">
  
  <div class="title-15" style="color: black;">Comprendre le Crédit et les Prêts</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  1 - 20 Mai 2025
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    More than 8yr Experience as Illustrator. Learn how to becoming professional Illustrator Now...
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank"> <!--ancien bouton </div>
    <button class="btn-voir">Voir les cours</button>
  </div>-->
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
      
    </div>
  </div>
</section>

<center><a href=""><button class="btn-replays">Charger plus de cours</button></a></center>

<!--intermediaire-->




  <section class="section-cours container">
  <!-- Titre -->
  <h2 style="color: #014423;">Niveau Intermédiaire</h2>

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
      <img src="../images/c1.png" alt="Cours 1" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1); " >
    </div>


     <div class="course-card">
  
  <div class="title-15" style="color: black;">Services financiers numériques</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  1 - 20 Mai 2025
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    Apprenez à gérer vos revenus, suivre vos dépenses et construire un budget simple mais efficace.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
        <div class="course-image">
      <img src="../images/c2.png" alt="Cours 2" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0,0,0,0.1); ">
    </div>

      <div class="course-card">
  
  <div class="title-15" style="color: black;">Services financiers numériques</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  1 - 20 Mai 2025
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    Apprenez à gérer vos revenus, suivre vos dépenses et construire un budget simple mais efficace.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
        <div class="course-image">
      <img src="../images/c3.png" alt="Cours 3" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
    </div>

     <div class="course-card">
  
  <div class="title-15" style="color: black;">Services financiers numériques</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  1 - 20 Mai 2025
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    Apprenez à gérer vos revenus, suivre vos dépenses et construire un budget simple mais efficace.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
     <div class="course-image">
      <img src="../images/c4.png" alt="Cours 4" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
    </div>

     <div class="course-card">
  
  <div class="title-15" style="color: black;">Services financiers numériques</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  1 - 20 Mai 2025
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    Apprenez à gérer vos revenus, suivre vos dépenses et construire un budget simple mais efficace.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
      
    </div>
  </div>
</section>
<center><a href=""><button class="btn-replays">Charger plus de cours</button></a></center>

<!--avancé-->


  <section class="section-cours container">
  <!-- Titre -->
  <h2 style="color: #014423;">Niveau Avancé</h2>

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
      <img src="../images/c1.png" alt="Cours 1" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1); " >
    </div>


     <div class="course-card">
  
  <div class="title-15" style="color: black;">Services financiers numériques</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  1 - 20 Mai 2025
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    Apprenez à gérer vos revenus, suivre vos dépenses et construire un budget simple mais efficace.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
        <div class="course-image">
      <img src="../images/c2.png" alt="Cours 2" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0,0,0,0.1); ">
    </div>

      <div class="course-card">
  
  <div class="title-15" style="color: black;">Services financiers numériques</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  1 - 20 Mai 2025
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    Apprenez à gérer vos revenus, suivre vos dépenses et construire un budget simple mais efficace.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
        <div class="course-image">
      <img src="../images/c3.png" alt="Cours 3" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
    </div>

     <div class="course-card">
  
  <div class="title-15" style="color: black;">Services financiers numériques</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  1 - 20 Mai 2025
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    Apprenez à gérer vos revenus, suivre vos dépenses et construire un budget simple mais efficace.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
     <div class="course-image">
      <img src="../images/c4.png" alt="Cours 4" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
    </div>

     <div class="course-card">
  
  <div class="title-15" style="color: black;">Services financiers numériques</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  1 - 20 Mai 2025
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    Apprenez à gérer vos revenus, suivre vos dépenses et construire un budget simple mais efficace.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
      
    </div>
  </div>
</section>
<center><a href=""><button class="btn-replays">Charger plus de cours</button></a></center>


<!--expert-->

  <section class="section-cours container">
  <!-- Titre -->
  <h2 style="color: #014423;">Niveau Expert</h2>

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
      <img src="../images/c1.png" alt="Cours 1" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1); " >
    </div>


     <div class="course-card">
  
  <div class="title-15" style="color: black;">Services financiers numériques</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  1 - 20 Mai 2025
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    Apprenez à gérer vos revenus, suivre vos dépenses et construire un budget simple mais efficace.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
        <div class="course-image">
      <img src="../images/c2.png" alt="Cours 2" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0,0,0,0.1); ">
    </div>

      <div class="course-card">
  
  <div class="title-15" style="color: black;">Services financiers numériques</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  1 - 20 Mai 2025
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    Apprenez à gérer vos revenus, suivre vos dépenses et construire un budget simple mais efficace.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
        <div class="course-image">
      <img src="../images/c3.png" alt="Cours 3" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
    </div>

     <div class="course-card">
  
  <div class="title-15" style="color: black;">Services financiers numériques</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  1 - 20 Mai 2025
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    Apprenez à gérer vos revenus, suivre vos dépenses et construire un budget simple mais efficace.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
    </div>

    <div class="col-md-3 col-sm-6 mb-4">
     <div class="course-image">
      <img src="../images/c4.png" alt="Cours 4" style="   border-top-left-radius: 14px;
   border-top-right-radius:14px ; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
    </div>

     <div class="course-card">
  
  <div class="title-15" style="color: black;">Services financiers numériques</div>
  <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
  <img src="../images/profile-icon.png" alt="Profil" >
  1 - 20 Mai 2025
</div>
  
  <div class="paragraph-14" style="margin-bottom: -20px;">
    Apprenez à gérer vos revenus, suivre vos dépenses et construire un budget simple mais efficace.
  </div>

  <div class="bottom-course">
    <img src="../images/njoum.png" alt="Illustration">
    <div class="number">(35)</div>
    <a href="https://canvas.instructure.com/courses/12071324?display=borderless" target="_blank">
      <button class="btn-voir">Voir les cours</button>
    </a>
  </div>
</div>
      
    </div>
  </div>
</section>
<center><a href=""><button class="btn-replays">Charger plus de cours</button></a></center>
</br>
<h2 class="text-center" style="color: #014423;">Niveau Débutant</h2>

<!-- Boutons de filtre -->
  <div class="filter-buttons mb-5  d-flex justify-content-center flex-wrap gap-2">
    <button class="btn btn-all">Tous les cours</button>
    <button class="btn btn-filter">Finance</button>
    <button class="btn btn-filter">Entrepreneuriat</button>
    <button class="btn btn-filter">Économie</button>
    <button class="btn btn-filter">Budget</button>
  </div>

<!-- Bloc dynamique -->
<div class="row text-start justify-content-center">
  <?php
  $images = ['c1.png', 'c2.png', 'c3.png', 'c4.png']; // à adapter ou aléatoire
  $i = 0;
  foreach ($courses as $course):
    $image = "../images/" . $images[$i % count($images)];
    $i++;
  ?>
    <div class="col-md-3 col-sm-6 mb-4">
      <div class="course-image">
        <img src="<?= $image ?>" alt="Cours" style="border-top-left-radius: 14px; border-top-right-radius:14px; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);">
      </div>

      <div class="course-card">
        <div class="title-15" style="color: black;"><?= htmlspecialchars($course['CourseName']) ?></div>
        <div class="d-flex align-items-center text-10" style="color: #0A9446; font-size: 12px; font-weight: 500;">
          <img src="../images/profile-icon.png" alt="Profil">
          Bank Academy
        </div>
        <div class="paragraph-14" style="margin-bottom: -20px;">
          <?= htmlspecialchars($course['Description']) ?>
        </div>
        <div class="bottom-course">
          <img src="../images/njoum.png" alt="Illustration">
          <div class="number">(35)</div>
          <a href="https://canvas.instructure.com/courses/<?= $course['CourseID'] ?>?display=borderless" target="_blank">
            <button class="btn-voir">Voir les cours</button>
          </a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<center><a href="#"><button class="btn-replays">Charger plus de cours</button></a></center>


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



</body></html>