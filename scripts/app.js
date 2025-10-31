document.addEventListener("DOMContentLoaded", () => {
  const loginBtn = document.getElementById("loginBtn");
  const signupBtn = document.getElementById("signupBtn");
  const logoutBtn = document.getElementById("logoutBtn");

  const isLoggedIn = localStorage.getItem("isLoggedIn") === "true";

  if (isLoggedIn) {
    loginBtn.style.display = "none";
    signupBtn.style.display = "none";
    logoutBtn.style.display = "inline";
  } else {
    loginBtn.style.display = "inline";
    signupBtn.style.display = "inline";
    logoutBtn.style.display = "none";
  }

  // Simuler connexion
  loginBtn.addEventListener("click", () => {
    localStorage.setItem("isLoggedIn", "true");
    location.reload();
  });

  // Simuler déconnexion
  logoutBtn.addEventListener("click", () => {
    localStorage.removeItem("isLoggedIn");
    location.reload();
  });
});
