<?php
require_once 'config.php';

$message = '';
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($username) || empty($email) || empty($password)) {
        $message = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Adresse email non valide.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE Email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetchColumn() > 0) {
                $message = "Cet email est déjà utilisé.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare("
                    INSERT INTO users (Username, Email, Password, UserType)
                    VALUES (?, ?, ?, 'student')
                ");
                $stmt->execute([$username, $email, $hash]);

                $userId = $pdo->lastInsertId();

                $stmt = $pdo->prepare("INSERT INTO student (UserID) VALUES (?)");
                $stmt->execute([$userId]);

                header("Location: login.php");
                exit;
            }
        } catch (PDOException $e) {
            $message = "Erreur base de données : " . $e->getMessage();
        }
    }
}

require_once 'canvas_config.php';

$canvas_user_data = [
    'user[name]' => $username,
    'user[short_name]' => $username,
    'user[sortable_name]' => $username,
    'pseudonym[unique_id]' => $email,
    'pseudonym[password]' => $password,
    'communication_channel[type]' => 'email',
    'communication_channel[address]' => $email,
    'communication_channel[confirmation_url]' => true
];

list($canvas_response, $canvas_status) = canvas_api_post('/api/v1/accounts/self/users', $canvas_user_data);

// Tu peux logger le résultat en cas de debug
if ($canvas_status != 200 && $canvas_status != 201) {
    error_log("Erreur Canvas : " . $canvas_response);
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up
    </title>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"><!--icon-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><!--link bootstrap-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@600&display=swap" rel="stylesheet"><!--font-->
    <link rel="stylesheet" href="../stylish/logsign.css" />
  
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
<br><br><br>
<center>
    <div class="form-container">
      <div class="text-center mb-4">
        <div class="login-title">Créer un compte</div>
        <div class="login-subtitle mt-1">
          Vous avez déjà un compte ?<a href="login.php"> Se connecter</a>
        </div>
      </div>

      <form method="POST" action="" >
        <div class="mb-3">
          <label for="email" class="form-label" style="display: flex;">votre email</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email address">
        </div>
<br>

<div class="mb-3">
          <label for="username" class="form-label" style="display: flex;">Nom et prénom</label>
         <input type="text" class="form-control" id="username" name="username" placeholder="Entrer votre nom">
          
        </div>
        <br>

        <div class="mb-3">
  <label for="password" class="form-label d-flex align-items-center gap-2">
   
    Créer votre mot de passe
    <div  class="khabi">
    <i class="fas fa-eye-slash eye-icon" id="togglePassword"></i>
    <span class="hide-text ">masquer</span></div>
  </label>
  <div class="input-group">
    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password">
  </div>
  <p class="terms mb-3" style="display: flex; font-family: Arial,sans-serif;" >
          Utilisez 8 caractères ou plus avec un mélange de lettres, de chiffres et de symboles
        </p>
</div>
<br><br>
        <p class="terms mb-3" style="display: flex;">
          En créant un compte, vous acceptez les conditions d'utilisation et la politique de confidentialité.
        </p>

        <button class="btn-custom">Créer un compte</button>
      </form><br><br>

      <div class="text-center mb-3 fw-medium" style="display: flex;">OU Continuez avec</div>

      <div class="d-flex justify-content-between gap-2">
        <div class="social-button flex-fill">
          <img src="../images/fb.png" alt="Facebook" height="20">
          Facebook
        </div>
        <div class="social-button flex-fill">
          <img src="../images/gog.png" alt="Google" height="20">
          Google
        </div>
        <div class="social-button flex-fill">
          <img src="../images/app.png" alt="Apple" height="20">
          Apple
        </div>
      </div>
    </div>
  </center><br><br><br><br>

 <script>
  const togglePassword = document.getElementById("togglePassword");
  const passwordInput = document.getElementById("password");
  const hideText = document.querySelector(".hide-text");

  togglePassword.addEventListener("click", function () {
    const isPassword = passwordInput.getAttribute("type") === "password";
    passwordInput.setAttribute("type", isPassword ? "text" : "password");

    this.classList.toggle("fa-eye");
    this.classList.toggle("fa-eye-slash");
    hideText.textContent = isPassword ? "Afficher" : "Masquer";
  });
</script>


 
    
</body>
</html>