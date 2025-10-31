<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Academy - Forum connecté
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
      <a class="navbar-brand" href="../index.php">
        <img src="../images/logo6....png" alt="Webinaire" class="img-fluid rounded" width="114" height="92" />
      </a>

      <!-- TOGGLER (pour mobile) -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- CONTENU NAVBAR -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-5 me-auto mb-2 mb-lg-0 gap-4">
          <li class="nav-item">
            <a class="nav-link active" style="color: #014423; font-size: 18px; margin-left: 150px; font-weight: bolder;">
              Question Ouvert
            </a>
          </li>
        </ul>
      </div>

      <!-- BOUTONS -->
      <div class="d-flex align-items-center gap-4">
        <a href="ajoutquest.php">
          <button class="btn" style="background-color: #FFBA49; color: white;">
            <i class="fa fa-plus me-2"></i> Ajouter une question
          </button>
        </a>
        <img src="../images/Notificatios.png" alt="icon1" />
        <img src="../images/Profile.png" alt="icon2" />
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
          <a href="forumcon.php" class="menu-item question-link  mb-2">
            <img src="../images/list.png" alt="icon" class="me-2" />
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
          <a href="ajoutquest.php" class="menu-item  mb-2">
            <img src="../images/help-circle.png" alt="icon" class="me-2" />
            <span>Vos questions</span>
          </a>
          <a href="#tags" class="menu-item mb-2">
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
        <!-- Question -->
        <div class="question-card p-3 bg-white rounded" >
          <div class="d-flex align-items-center mb-1">
            <img src="../images/ayhem.png" alt="avatar" class="me-2" width="32" />
            <div>
              <p class="question-auteur mb-0">Ayhem Mhamdi</p>
              <p class="question-date mb-0">deux jours</p>
            </div>
          </div>
          <p class="question-titre">Quels sont les outils simples pour suivre les dépenses d’un petit commerce ?</p>
          <p class="question-texte">
            Comment puis-je, en tant que petit entrepreneur sans formation comptable et sans accès régulier à une banque,
            utiliser des outils simples et accessibles pour suivre efficacement les dépenses et revenus de mon commerce au quotidien ?
          </p>
          <div class="d-flex align-items-center justify-content-between flex-wrap">
            <div class="d-flex gap-2">
              <span class="tag">entrepreneuriat</span>
              <span class="tag">petits commerçants</span>
              <span class="tag">Commerce</span>
            </div>
            <div class="d-flex gap-3 align-items-center mt-2 mt-md-0">
              <button class="btn d-flex align-items-center gap-2 text-white" style="background-color: #0A9446;">
                <i class="fa fa-arrow-up"></i> Vote
              </button>
            </div>
          </div>
        </div> <BR>

        <!-- Bloc Suggestions -->
        <div class="shadow-sm p-3 bg-white rounded mt-3" style="border-left-color:#F6A12A ;">
          <ul class="navbar-nav ms-5 me-auto mb-2 mb-lg-0 gap-4">
            <li class="nav-item">
              <a class="nav-link active" style="color: #014423; font-size: 18px; margin-left: 210px; font-weight: bolder;">
                Suggestions
              </a>
            </li>
          </ul>
          <br />
          <textarea class="form-control mb-3" id="suggestion" rows="3" placeholder="Tapez ici votre suggestion"></textarea>
          <div class="d-flex justify-content-end gap-2">
            <button class="btn" style="background-color: #EAEAEA; color: #808080;">Cancel</button>
            <button class="btn text-white" style="background-color: #F6A12A;">
              <i class="fa fa-paper-plane me-2"></i> Suggest
            </button>
          </div>
        </div>


        <div class="question-card p-3 bg-white rounded" style="border-left: 4px solid #F9BF91;">
   <div class="d-flex align-items-center mb-1">
    <img src="../images/farah.png" alt="avatar" class="me-2" width="32" />
    <div>
      <p class="question-auteur mb-0">@Farah Khmiri</p>
      <p class="question-date mb-0">01 November 2024 17:35</p>
    </div>
   </div>

   <p class="question-texte">
    Tu peux utiliser des formules SUMIF pour additionner les dépenses par catégorie, et la fonction VLOOKUP pour rechercher des montants spécifiques dans des feuilles de données séparées. Pour un suivi plus avancé, tu pourrais également utiliser des tableaux croisés 
    dynamiques (TCD) pour visualiser les données de manière plus claire et pour générer des rapports mensuels sur les dépenses.
   </p>

   <div class="d-flex align-items-center justify-content-between flex-wrap">
    <!-- Zone Like/Dislike -->
   <div class="d-flex align-items-center gap-3" style="font-size: 16px;">
   <div class="d-flex align-items-center gap-1">
    <a href="#" style=" text-decoration: none;">
      <i class="far fa-thumbs-up" style="color: #808080;"></i>
    </a>
    <span style="color: #808080;">15</span>
   </div>
   <div class="d-flex align-items-center gap-1">
    <a href="#" style=" text-decoration: none;">
      <i class="far fa-thumbs-down" style="color: #808080;"></i>
    </a>
    <span style="color: #808080;">3</span>
   </div>
   </div>
    <!-- Zone Masquer / Répondre -->
    <div class="d-flex align-items-center gap-3 mt-2 mt-md-0">
   <a href="#" style="color: #0A9446; text-decoration: none;" class="d-flex align-items-center">
    <img src="../images/chevrons-down.png" alt="Masquer" />
    <span class="ms-1">Masquer les réponses (2)</span>
   </a>
   <a href="#" style="color: #0A9446; text-decoration: none;" class="d-flex align-items-center">
    <img src="../images/corner-down-right.png" alt="Répondre" />
    <span class="ms-1">Répondre</span>
    </a>
   </div>
   </div>
   </div> <br>

   <!--repondre 1-->


   <div class="question-card p-3 bg-white rounded" style="border-left: 4px solid #84C9A3;">
    <div class="d-flex align-items-center mb-1">
     
    <div>
      <p class="question-auteur mb-0">@Farah Khmiri</p> 
       
      
    </div>
    </div>

    <p class="question-texte">
     je trouve que cela peut rapidement devenir complexe, surtout si tu n’as pas de formation en comptabilité ou en gestion des données.
    </p>

    <div class="d-flex align-items-center justify-content-between flex-wrap">
    <!-- Zone Like/Dislike -->
    <div class="d-flex align-items-center gap-3" style="font-size: 16px;">
    <div class="d-flex align-items-center gap-1">
    <a href="#" style=" text-decoration: none;">
      <i class="far fa-thumbs-up" style="color: #808080;"></i>
    </a>
    <span style="color: #808080;">3</span>
    </div>
    <div class="d-flex align-items-center gap-1">
    <a href="#" style=" text-decoration: none;">
      <i class="far fa-thumbs-down" style="color: #808080;"></i>
    </a>
    <span style="color: #808080;">1</span>
   </div>
   </div>
    <!-- Zone Masquer / Répondre -->
    <div class="d-flex align-items-center gap-3 mt-2 mt-md-0">
 
    <a href="#" style="color: #0A9446; text-decoration: none;" class="d-flex align-items-center">
    <img src="../images/corner-down-right.png" alt="Répondre" />
    <span class="ms-1">Répondre</span>
    </a>
    </div>
    </div>
   </div><br>

<!--repondre 2-->


<div class="question-card p-3 bg-white rounded" style="border-left: 4px solid #84C9A3;">
  <div class="d-flex align-items-center mb-1">
     
    <div>
      <p class="question-auteur mb-0">@Aziz Medfai</p> 
       
      
    </div>
  </div>

  <p class="question-texte">
     l’utilisation des formules SUMIF et VLOOKUP dans Excel est vraiment pratique pour organiser et analyser les dépenses d’un commerce.
  </p>

  <div class="d-flex align-items-center justify-content-between flex-wrap">
    <!-- Zone Like/Dislike -->
  <div class="d-flex align-items-center gap-3" style="font-size: 16px;">
  <div class="d-flex align-items-center gap-1">
    <a href="#" style=" text-decoration: none;">
      <i class="far fa-thumbs-up" style="color: #808080;"></i>
    </a>
    <span style="color: #808080;">4</span>
  </div>
  <div class="d-flex align-items-center gap-1">
    <a href="#" style=" text-decoration: none;">
      <i class="far fa-thumbs-down" style="color: #808080;"></i>
    </a>
    <span style="color: #808080;">2</span>
  </div>
</div>
    <!-- Zone Masquer / Répondre -->
    <div class="d-flex align-items-center gap-3 mt-2 mt-md-0">
 
  <a href="#" style="color: #0A9446; text-decoration: none;" class="d-flex align-items-center">
    <img src="../images/corner-down-right.png" alt="Répondre" />
    <span class="ms-1">Répondre</span>
  </a>
</div>
  </div>
</div> <br>

<div class="question-card p-3 bg-white rounded" style="border-left: 4px solid #F9BF91;">
  <div class="d-flex align-items-center mb-1">
    <img src="../images/moez.png" alt="avatar" class="me-2" width="32" />
    <div>
      <p class="question-auteur mb-0">@Moez Derbali</p>
      <p class="question-date mb-0">12 Janvier 2025 19:00</p>
    </div>
  </div>

  <p class="question-texte">
    Tu peux utiliser des formules SUMIF pour additionner les dépenses par catégorie, et la fonction VLOOKUP pour rechercher des montants spécifiques dans des feuilles de données séparées. Pour un suivi plus avancé, tu pourrais également utiliser des tableaux croisés 
    dynamiques (TCD) pour visualiser les données de manière plus claire et pour générer des rapports mensuels sur les dépenses.
  </p>

  <div class="d-flex align-items-center justify-content-between flex-wrap">
    <!-- Zone Like/Dislike -->
  <div class="d-flex align-items-center gap-3" style="font-size: 16px;">
  <div class="d-flex align-items-center gap-1">
    <a href="#" style=" text-decoration: none;">
      <i class="far fa-thumbs-up" style="color: #808080;"></i>
    </a>
    <span style="color: #808080;">25</span>
  </div>
  <div class="d-flex align-items-center gap-1">
    <a href="#" style=" text-decoration: none;">
      <i class="far fa-thumbs-down" style="color: #808080;"></i>
    </a>
    <span style="color: #808080;">3</span>
  </div>
</div>
    <!-- Zone Masquer / Répondre -->
    <div class="d-flex align-items-center gap-3 mt-2 mt-md-0">
  <a href="#" style="color: #0A9446; text-decoration: none;" class="d-flex align-items-center">
    <img src="../images/chevrons-down.png" alt="Masquer" />
    <span class="ms-1">Afficher les réponses (2)</span>
  </a>
  <a href="#" style="color: #0A9446; text-decoration: none;" class="d-flex align-items-center">
    <img src="../images/corner-down-right.png" alt="Répondre" />
    <span class="ms-1">Répondre</span>
  </a>
</div>
  </div>
</div> <br>


<div class="question-card p-3 bg-white rounded" style="border-left: 4px solid #F9BF91;">
  <div class="d-flex align-items-center mb-1">
    <img src="../images/yosra.png" alt="avatar" class="me-2" width="32" />
    <div>
      <p class="question-auteur mb-0">@Yosra Fekih</p>
      <p class="question-date mb-0">12 November 2024 19:35</p>
    </div>
  </div>

  <p class="question-texte">
    Pour une gestion encore plus poussée, 
    tu peux aussi configurer un système de gestion de dépenses basé sur un ERP (Enterprise Resource Planning), comme Odoo.
  </p>

  <div class="d-flex align-items-center justify-content-between flex-wrap">
    <!-- Zone Like/Dislike -->
  <div class="d-flex align-items-center gap-3" style="font-size: 16px;">
  <div class="d-flex align-items-center gap-1">
    <a href="#" style=" text-decoration: none;">
      <i class="far fa-thumbs-up" style="color: #808080;"></i>
    </a>
    <span style="color: #808080;">5</span>
  </div>
  <div class="d-flex align-items-center gap-1">
    <a href="#" style=" text-decoration: none;">
      <i class="far fa-thumbs-down" style="color: #808080;"></i>
    </a>
    <span style="color: #808080;">0</span>
  </div>
</div>
    <!-- Zone Masquer / Répondre -->
     
  
  <a href="#" style="color: #0A9446; text-decoration: none;" class="d-flex align-items-center">
    <img src="../images/corner-down-right.png" alt="Répondre" />
    <span class="ms-1">Répondre</span>
  </a>
 
  </div>
</div> <br>
 

      </div>

      
      <!-- Partie Droite -->
<div class="col-lg-3 mb-4">
  <div class="bg-white shadow-sm rounded p-3 text-center">
    <!-- Image principale -->
    <img src="../images/improfil.png" alt="image principale" class="img-fluid mb-3" />

    <!-- Nom centré -->
    <p class="fw-bold mb-2" style="font-size: 18px;">@Ayhem Mhamdi</p>

    <!-- Ligne avec image et texte -->
    <div class="d-flex align-items-center justify-content-center gap-2">
      <img src="../images/awardo.png" alt="icon" width="20" height="20" />
      <span style="color: #F6A12A;">125 [ 8 ]</span>
    </div>


  </div>
</div>
    </div>

    
  </div>








</body>
</html>