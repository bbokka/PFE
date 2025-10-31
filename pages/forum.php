<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Academy - Forum
    </title>
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"><!--icon-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><!--link bootstrap-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@600&display=swap" rel="stylesheet"><!--font-->
    <link rel="stylesheet" href="../stylish/forum.css" />
  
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
          <li class="nav-item"><a class="nav-link" href="webinaiire.php" style="color: #014423;">Webinaires</a></li>
          <li class="nav-item"><a class="nav-link " href="forum.php" style="color: #014423;  font-weight: bold ;">Forum</a></li>
          <li class="nav-item"><a class="nav-link active" href="support.php" style="color: #014423;">Support</a></li>
        </ul>
  
        <!-- BOUTONS -->
        <div class="d-flex gap-3">
            <a href="singup.php"> <button class="btn" style="border: 1px solid #FFBA49; color: #014423;">S'inscrire</button></a>
          <a href="login.php"><button class="btn" style="background-color: #FFBA49; color: white;">Se connecter</button></a>
        </div>
      </div>
    </div>
  </nav>


  

  <div class="container mt-4">
  <div class="row">
    
     <!-- Partie Gauche -->
    <div class="col-lg-3 mb-4">
     

      
  <div class="input-group mb-3 search-bar">
        <span class="input-group-text bg-white"><i class="fa fa-search text-muted"></i></span>
        <input type="text" class="form-control" placeholder="Recherche">
      </div>
      <p class="menu-title">Menu</p>

      
<div class="question-menu">
  <a href="#question" class="menu-item question-link mb-2">
    <img src="../images/list.png" alt="icon" class="me-2">
    <span>Question</span>
  </a>

  <a href="#tags" class="menu-item mb-2">
    <img src="../images/tag.png" alt="icon" class="me-2">
    <span>Tags</span>
  </a>

  <a href="#classement" class="menu-item">
    <img src="../images/award.png" alt="icon" class="me-2">
    <span>Classements</span>
  </a>
</div><br>

 <p class="menu-title">Menu</p>

      
<div class="question-menu">
  <a href="ajoutquest.php" class="menu-item   mb-2">
    <img src="../images/help-circle.png" alt="icon" class="me-2">
    <span>Vos questions</span>
  </a>

  <a href="#tags" class="menu-item mb-2">
    <img src="../images/message-circle.png" alt="icon" class="me-2">
    <span>Vos réponses</span>
  </a>

  <a href="#classement" class="menu-item">
    <img src="../images/heart.png" alt="icon" class="me-2">
    <span>Vos likes & votes</span>
  </a>
</div>
    </div>
   
    <!-- Partie Centre -->
    <div class="col-lg-6   mb-4">
      <div class="d-flex align-items-center mb-3">
        <span class="badge recent-btn me-2"><i class="fa fa-clock me-1"></i>Récents</span>
        <span class="badge haut-btn"><i class="fa fa-arrow-up me-1"></i>Haut</span>
      </div>

      <!-- Partie asaala 1 -->
      <a href="" style="text-decoration: none;"><div class="question-card  p-3 bg-white rounded">
        <div class="d-flex align-items-center mb-1">
          <img src="../images/emira.png" alt="avatar" class="me-2" width="32">
          <div>
            <p class="question-auteur mb-0">Emira Sallemi</p>
            <p class="question-date mb-0">5 minutes</p>
          </div>
        </div>
        <p class="question-titre">Comment commencer à gérer son argent quand j’ai peu de revenus ?</p>
        <p class="question-texte">Je suis étudiant, je n’ai pas de revenu stable. Par quoi commencer pour apprendre à bien gérer mon argent ?</p>
        <div class="d-flex align-items-center justify-content-between flex-wrap">
          <div class="d-flex gap-2">
            <span class="tag">étudiants</span>
            <span class="tag">budget</span>
            <span class="tag">débutants</span>
          </div>
          <div class="d-flex gap-3 align-items-center mt-2 mt-md-0">
            <i class="fa fa-eye text-muted"></i><span class="stat">125</span>
            <i class="fa fa-comment text-muted"></i><span class="stat">15</span>
            <i class="fa fa-heart text-muted"></i><span class="stat">155</span>
          </div>
        </div>
      </div></a>

       <!-- Partie asaala 2 -->
     <a href="" style="text-decoration: none;"> <div class="question-card  p-3 bg-white rounded">
        <div class="d-flex align-items-center mb-1">
          <img src="../images/fares.png" alt="avatar" class="me-2" width="32">
          <div>
            <p class="question-auteur mb-0">Fares Hannechi</p>
            <p class="question-date mb-0">25 minutes</p>
          </div>
        </div>
        <p class="question-titre">Comment accéder à un service bancaire quand on habite loin d’une agence ?</p>
        <p class="question-texte">Dans ma région, il n’y a pas de banque. Existe-t-il des solutions mobiles ou alternatives pour ouvrir un compte et faire des opérations ?</p>
        <div class="d-flex align-items-center justify-content-between flex-wrap">
          <div class="d-flex gap-2">
            <span class="tag">inclusion financière</span>
            <span class="tag">accès au crédit</span>
            <span class="tag">zones rurales</span>
          </div>
          <div class="d-flex gap-3 align-items-center mt-2 mt-md-0">
            <i class="fa fa-eye text-muted"></i><span class="stat">125</span>
            <i class="fa fa-comment text-muted"></i><span class="stat">15</span>
            <i class="fa fa-heart text-muted"></i><span class="stat">155</span>
          </div>
        </div>
      </div></a>

 <!-- Partie asaala 3 -->
     <a href="questionouvert.php" style="text-decoration: none;"> <div class="question-card  p-3 bg-white rounded">
        <div class="d-flex align-items-center mb-1">
          <img src="../images/ayhem.png" alt="avatar" class="me-2" width="32">
          <div>
            <p class="question-auteur mb-0">Ayhem Mhamdi</p>
            <p class="question-date mb-0">deux jours</p>
          </div>
        </div>
        <p class="question-titre">Quels sont les outils simples pour suivre les dépenses d’un petit commerce ?</p>
        <p class="question-texte">je viens de lancer une petite activité. Existe-t-il des outils gratuits ou simples pour suivre mes rentrées et sorties d’argent ?</p>
        <div class="d-flex align-items-center justify-content-between flex-wrap">
          <div class="d-flex gap-2">
            <span class="tag">entrepreneuriat</span>
            <span class="tag">petits commerçants</span>
            <span class="tag">Commerce</span>
          </div>
          <div class="d-flex gap-3 align-items-center mt-2 mt-md-0">
            <i class="fa fa-eye text-muted"></i><span class="stat">125</span>
            <i class="fa fa-comment text-muted"></i><span class="stat">15</span>
            <i class="fa fa-heart text-muted"></i><span class="stat">155</span>
          </div>
        </div>
      </div></a>

       <!-- Partie asaala 4 -->
     <a href="" style="text-decoration: none;"> <div class="question-card  p-3 bg-white rounded">
        <div class="d-flex align-items-center mb-1">
          <img src="../images/amal.png" alt="avatar" class="me-2" width="32">
          <div>
            <p class="question-auteur mb-0">Amal Abidi</p>
            <p class="question-date mb-0">55 minutes</p>
          </div>
        </div>
        <p class="question-titre">Comment éviter les pièges du crédit à la consommation ?</p>
        <p class="question-texte">On me propose souvent des crédits dans les magasins. Quels sont les risques à connaître avant de s’engager ?</p>
        <div class="d-flex align-items-center justify-content-between flex-wrap">
          <div class="d-flex gap-2">
            <span class="tag">crédit</span>
            <span class="tag">endettement</span>
            <span class="tag">éducation_financière</span>
          </div>
          <div class="d-flex gap-3 align-items-center mt-2 mt-md-0">
            <i class="fa fa-eye text-muted"></i><span class="stat">125</span>
            <i class="fa fa-comment text-muted"></i><span class="stat">15</span>
            <i class="fa fa-heart text-muted"></i><span class="stat">155</span>
          </div>
        </div>
      </div>
    </div></a>

    

    <!-- Partie Droite -->
    <div class="col-lg-3 shadow-sm p-3 bg-white rounded mb-4">
      <div class="d-flex align-items-center mb-2">
        <img src="../images/nejma.png" alt="icon" class="me-2">
        <span class="titre-gauche">Articles à lire</span>
      </div>
      <hr>
      <div class="lien-bloc mb-3">
        <a href="#" class="lien-vert">✔ Veuillez lire les règles avant de commencer à travailler sur la plateforme</a><br>
        <a href="#" class="lien-vert">✔ Vision et stratégie de Bank Academy</a>
      </div>

      <div class="d-flex align-items-center mb-2">
        <img src="../images/rabet.png" alt="icon" class="me-2">
        <span class="titre-gauche">Liens recommandés</span>
      </div>
      <hr>
      <!--podcast1-->
      <div class="lien-bloc mb-3">
        <a href="#" class="lien-vert">✔ Bibliothèque de Bank Academy</a><br>
        <a href="#" class="lien-vert">✔ Meilleurs cours pratiques</a><br>
        <a href="#" class="lien-vert">✔ Nos Webinaires vous attendent</a>
      </div>

      <div class="d-flex align-items-center mb-2 gap-2">
        <span class="titre-gauche">Podcasts</span>
        <img src="../images/ymin.png" alt="icon" class="me-2">
      </div>
<br>
      <div class="podcast-bloc d-flex align-items-start mt-2">
        <a href=""><img src="../images/tayara.png" alt="podcast" class="me-2" width="40"></a>
        <div>
          <p class="podcast-title mb-0">Les priorités des directeurs financiers</p>
          <p class="podcast-subtitle mb-0">Par Ahmed Sahnoun</p>
        </div>
      </div>
    
    <!--podcast2-->
      
      <div class="podcast-bloc d-flex align-items-start mt-2">
        <a href=""><img src="../images/p2.png" alt="podcast" class="me-2" width="40"></a>
        <div>
          <p class="podcast-title mb-0">Le rôle stratégique des banques publiques</p>
          <p class="podcast-subtitle mb-0">Par Zeineb Kassab Ennaifer</p>
        </div>
      </div>

      <!--podcast3-->
      
      <div class="podcast-bloc d-flex align-items-start mt-2">
        <a href=""><img src="../images/p3.png" alt="podcast" class="me-2" width="40"></a>
        <div>
          <p class="podcast-title mb-0">Taux d’intérêt et rentabilité bancaire </p>
          <p class="podcast-subtitle mb-0">Par Moez Hadidane</p>
        </div>
      </div>

      <!--podcast4-->
      
      <div class="podcast-bloc d-flex align-items-start mt-2">
        <a href=""><img src="../images/p4.png" alt="podcast" class="me-2" width="40"></a>
        <div>
          <p class="podcast-title mb-0">La résilience du secteur bancaire</p>
          <p class="podcast-subtitle mb-0">Par Neji Ghandri</p>
        </div>
      </div>

      
      <!--podcast5-->
      
      <div class="podcast-bloc d-flex align-items-start mt-2">
        <a href=""><img src="../images/p5.png" alt="podcast" class="me-2" width="40"></a>
        <div>
          <p class="podcast-title mb-0">Les monnaies numériques</p>
          <p class="podcast-subtitle mb-0">Par Hugo F</p>
        </div>
      </div>

      <!--podcast6-->
      
      <div class="podcast-bloc d-flex align-items-start mt-2">
        <a href=""><img src="../images/p6.png" alt="podcast" class="me-2" width="40"></a>
        <div>
          <p class="podcast-title mb-0">stratégie et management financier</p>
          <p class="podcast-subtitle mb-0">Par Mongi Ben Tkhayat</p>
        </div>
      </div>

        <!--podcast7-->
      
      <div class="podcast-bloc d-flex align-items-start mt-2">
        <a href=""><img src="../images/p7.png" alt="podcast" class="me-2" width="40"></a>
        <div>
          <p class="podcast-title mb-0">Discussions entre banquiers</p>
          <p class="podcast-subtitle mb-0">Par Amel Chouaib</p>
        </div>
      </div>

        <!--podcast8-->
      
      <div class="podcast-bloc d-flex align-items-start mt-2">
        <a href=""><img src="../images/p8.png" alt="podcast" class="me-2" width="40"></a>
        <div>
          <p class="podcast-title mb-0">Analyse des tendances dans les services bancaires </p>
          <p class="podcast-subtitle mb-0">Par Aymen Ktatfi</p>
        </div>
      </div>

        <!--podcast9-->
      
      <div class="podcast-bloc d-flex align-items-start mt-2">
        <a href=""><img src="../images/p9.png" alt="podcast" class="me-2" width="40"></a>
        <div>
          <p class="podcast-title mb-0">la transformation numérique des banques</p>
          <p class="podcast-subtitle mb-0">Par Amine Tayechi</p>
        </div>
      </div>

     </div>
  </div>
</div>

<script src="../scripts/ajoutquest.js"></script>
</body></html>