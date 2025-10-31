<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Academy - Forum connecté
    </title>
   
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><!--link bootstrap-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@600&display=swap" rel="stylesheet"><!--font-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"><!--icon-->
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
       
        <ul class="navbar-nav ms-5 me-auto mb-2 mb-lg-0 gap-4"> <!-- liens poussés à droite avec ms-auto et gap-5 -->
        
          <li class="nav-item "><a class="nav-link active"   style="color: #014423; font-size: 18px;margin-left: 150px; font-weight: bolder ;">Nouvelle Question</a></li>
       
        </ul>
  
        <!-- BOUTONS -->
      
    <div class="d-flex align-items-center gap-4">
  <a href="ajoutquest.php"><button class="btn" style="background-color: #FFBA49; color: white;">
    <i class="fa fa-plus me-2"></i> Ajouter une question
  </button></a>
  
  <img src="../images/Notificatios.png" alt="icon1" >
  <img src="../images/Profile.png" alt="icon2"  >
</div>
      
    </div>
  </nav>


  <div class="container mt-4">
    <div class="row">
      <!-- Partie Gauche -->
      <div class="col-lg-3 mb-4">
        <div class="input-group mb-3 search-bar">
          <span class="input-group-text bg-white"><i class="fa fa-search text-muted"></i></span>
          <input type="text" class="form-control" placeholder="Recherche" />
        </div>

        <p class="menu-title">Menu</p>

        <div class="question-menu">
          <a href="forumcon.php" class="menu-item   mb-2">
            <img src="../images/list noir.png" alt="icon" class="me-2" />
            <span>Questions</span>
          </a>
          <a href="#tags" class="menu-item mb-2">
            <img src="../images/tag.png" alt="icon" class="me-2" />
            <span>Tags</span>
          </a>
          <a href="#classement" class="menu-item">
            <img src="../images/award.png" alt="icon" class="me-2" />
            <span>Classements</span>
          </a>
        </div>
        <br />

        <p class="menu-title">Menu</p>

        <div class="question-menu">
          <a href="#question" class="menu-item vosquestion-link mb-2">
            <img src="../images/intero.png" alt="icon" class="me-2" />
            <span>Vos questions</span>
          </a>
          <a href="#tags" class="menu-item  mb-2">
            <img src="../images/message-circle.png" alt="icon" class="me-2" />
            <span>Vos réponses</span>
          </a>
          <a href="#classement" class="menu-item">
            <img src="../images/heart.png" alt="icon" class="me-2" />
            <span>Vos likes & votes</span>
          </a>
        </div>
       </div>

     <!-- Partie Centre -->
   <div class="col-lg-6 mb-4">
  <div class="d-flex flex-column gap-3 p-3 border rounded shadow-sm">

    <!-- Liste déroulante -->
    <select id="categorie" class="form-select">
      <option value="">Choisir une catégorie</option>
      <option value="finance">Finance</option>
      <option value="entrepreneuriat">Entrepreneuriat</option>
      <option value="éducation">Éducation</option>
    </select>

    <!-- Champ hashtags -->
    <input type="text" id="hashtags" class="form-control" placeholder="Vos hashtags">

    <!-- Champ question -->
    <textarea id="question" class="form-control" rows="4" placeholder="Tapez votre question"></textarea>

    <!-- Boutons -->
    <div class="d-flex justify-content-between align-items-center mt-3">
      <!-- Bouton image -->
      <button class="btn btn-image d-flex align-items-center">
        <i class="bi bi-image me-2"></i> image
      </button>

      <div class="d-flex gap-2">
        <!-- Bouton sauvegarder -->
        <button class="btn btn-save">Sauvegarder</button>

        <!-- Bouton publier -->
        <button id="btnPublier" class="btn btn-publier d-flex align-items-center">
          <i class="bi bi-upload me-2"></i> Publier
        </button>
      </div>
    </div>
  </div>
</div>
    
<!--partie droite-->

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
       
      <div class="lien-bloc mb-3">
        <a href="#" class="lien-vert">✔ Bibliothèque de Bank Academy</a><br>
        <a href="#" class="lien-vert">✔ Meilleurs cours pratiques</a><br>
        <a href="#" class="lien-vert">✔ Nos Webinaires vous attendent</a>
      </div></div>
       






    </div></div>

<script src="../scripts/ajoutquest.js"></script>

</body></html>

