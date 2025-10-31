<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Academy - Webinaires</title>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"><!--icon-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><!--link bootstrap-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@600&display=swap" rel="stylesheet"><!--font-->
     
    <link rel="stylesheet" href="../stylish/support.css" />
  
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
          <li class="nav-item"><a class="nav-link" href="cours.php" style="color: #014423;">Cours</a></li>
          <li class="nav-item"><a class="nav-link" href="bibliothéque.php" style="color: #014423;">Bibliothèque</a></li>
          <li class="nav-item"><a class="nav-link " href="webinaiire.php" style="color: #014423; ">Webinaires</a></li>
          <li class="nav-item"><a class="nav-link" href="forum.php" style="color: #014423;">Forum</a></li>
          <li class="nav-item"><a class="nav-link active" href="support.php" style="color: #014423; font-weight: bold ;">Support</a></li>
        </ul>
  
        <!-- BOUTONS -->
        <div class="d-flex gap-3">
          <a href="singup.php"><button class="btn" style="border: 1px solid #FFBA49; color: #014423;">S'inscrire</button></a>
          <a href="login.php"><button class="btn" style="background-color: #FFBA49; color: white;">Se connecter</button></a>
        </div>
      </div>
    </div>
  </nav>

  <body>

    <div class="container py-5">

  <!-- Section Titre + Paragraphe -->
  <div class="row mb-5">
    <div class="col-md-6">
      <h1 class="support-title">Contactez Nous</h1>
    </div>
    <div class="col-md-6 d-flex align-items-center">
      <p class="support-description">
        Vous avez une question ? Nous sommes à votre écoute.Que vous souhaitiez en savoir plus sur nos formations, proposer un partenariat ou simplement
         partager vos idées, notre équipe se tient prête à vous répondre rapidement.
      </p>
    </div>
  </div>

  <!-- Section Formulaire + Infos -->
  <div class="row">

    <!-- Formulaire de Contact -->
    <div class="col-md-7 contact-form">
      <form>
        <div class="row">
          <div class="col-md-6">
            <label for="nom">Nom</label>
            <input type="text" class="form-control" id="nom" placeholder="Entrez votre nom">
          </div>
          <div class="col-md-6">
            <label for="prenom">Prénom</label>
            <input type="text" class="form-control" id="prenom" placeholder="Entrez votre prénom">
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" placeholder="Entrez votre email">
          </div>
          <div class="col-md-6">
            <label for="telephone">Téléphone</label>
            <input type="text" class="form-control" id="telephone" placeholder="Entrez votre téléphone">
          </div>
        </div>
        <label for="sujet">Sujet</label>
        <input type="text" class="form-control" id="sujet" placeholder="Sujet du message">

        <label for="message">Message</label>
        <textarea class="form-control" id="message" rows="5" placeholder="Écrivez votre message ici..."></textarea>

        <button type="submit" class="send-button mt-3">Envoyer votre message</button>
      </form>
    </div>

    <!-- Infos Contact & Réseaux -->
    <div class="col-md-5 mt-4 mt-md-0 d-flex flex-column align-items-center justify-content-center text-center">

      <div class="info-block">
        <i class="fas fa-envelope me-2"></i><p> contact@bankacademy.tn</p>
      </div><br>
      <div class="info-block">
        <i class="fas fa-phone me-2"></i><p> +216 12 345 678</p>
      </div><br>
      <div class="info-block">
        <i class="fas fa-map-marker-alt me-2"></i> <p>123 Avenue de la Finance, Tunis, Tunisie</p>
      </div><br>
      <div class="social-icons mb-2">
        <i class="fab fa-facebook-f"></i>
        <i class="fab fa-twitter"></i>
        <i class="fab fa-linkedin-in"></i>
      </div>
      <p class="support-description"><p>Réseaux sociaux</p>
    </div><br>

  </div>
</div><br><br>


<div class="container py-5">

  <!-- Titre FAQ -->
  <div class="row mb-4">
    <div class="col-md-6">
      <h2 class="faq-title">FAQ Bank Academy</h2>
    </div>
  </div><br><br>

  <!-- Bloc Questions -->
  <div id="faq-container">

    <div class="faq-item">
      <div class="faq-question">
        <span style="font-size: 22px;">Est-ce que les cours sont vraiment gratuits ?</span>
        <div class="faq-icon"><i class="fas fa-chevron-right"></i></div>
      </div>
      <div class="faq-answer">
       Oui ! Tous nos modules, quiz, webinaires et certificats sont 100 % gratuits, sans période d’essai ni abonnement caché.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <span style="font-size: 22px;">Comment m’inscrire sur BankAcademy ?</span>
        <div class="faq-icon"><i class="fas fa-chevron-right"></i></div>
      </div>
      <div class="faq-answer">
        L’inscription se fait directement en ligne via notre site en remplissant un simple formulaire.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <span style="font-size: 22px;">Puis-je suivre les cours hors‑ligne ?</span>
        <div class="faq-icon"><i class="fas fa-chevron-right"></i></div>
      </div>
      <div class="faq-answer">
        Oui, une grande partie des contenus est accessible gratuitement.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <span style="font-size: 22px;"> Comment obtenir mon certificat ?</span>
        <div class="faq-icon"><i class="fas fa-chevron-right"></i></div>
      </div>
      <div class="faq-answer">
        Oui, des experts peuvent vous accompagner selon vos besoins spécifiques.
      </div>
    </div>

  </div>

</div>
<script>
  // JS minimal pour toggle les blocs
  document.querySelectorAll('.faq-question').forEach(item => {
    item.addEventListener('click', () => {
      const parent = item.closest('.faq-item');
      parent.classList.toggle('active');
    });
  });


   function toggleChatBox() {
  const chatBox = document.getElementById('chat-box');
  chatBox.classList.toggle('active');
}

</script>


<!-- Bouton chat flottant -->
<div id="chat-widget">
  <div id="chat-icon" onclick="toggleChatBox()">
    <img src="../images/chat.png" alt="Chat Icon" />
  </div>

  <div id="chat-box" class="hidden">
    <div class="chat-content">
      <img src="../images/bot.png" alt="Avatar" class="chat-avatar" />
      <div class="chat-message">
        <h4>Bienvenue sur notre site web !</h4>
        <p>Enchanté ! Pour toute question concernant nos services, n'hésitez pas à nous contacter. Discutez avec nous.</p>
        <button class="chat-button">Chat with us</button>
      </div>
    </div>
  </div>
</div>
  </body></html>