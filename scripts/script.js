// Sélectionne tous les boutons de pagination (les numéros de page)
const pageButtons = document.querySelectorAll('.page-btn');

// Sélectionne la flèche gauche
const prevBtn = document.getElementById('prevBtn');

// Sélectionne la flèche droite
const nextBtn = document.getElementById('nextBtn');

// Compte le nombre total de pages (boutons)
const totalPages = pageButtons.length;

// --- Détection de la page actuelle ---
// Récupère le chemin de l'URL (ex : /page2.html ou /replays.html)
const path = window.location.pathname;

// Par défaut, la page actuelle est 1
let currentPage = 1;

// Si l'URL contient "page" (ex: page2.html)
if (path.includes("page")) {
  // Extrait le numéro de page avec une expression régulière
  const match = path.match(/page(\d+)/);
  if (match) currentPage = parseInt(match[1]); // Convertit en nombre
}
// Si l'URL contient "replays", on est sur la page 1
else if (path.includes("replays")) {
  currentPage = 1;
}

// --- Fonction qui met à jour l'affichage de la pagination ---
function updatePagination() {
  // Pour chaque bouton, on ajoute ou retire la classe "active"
  pageButtons.forEach((btn, index) => {
    if (index + 1 === currentPage) {
      btn.classList.add('active'); // Bouton actif (coloré)
    } else {
      btn.classList.remove('active'); // Sinon, on l'enlève
    }
  });

  // Désactive la flèche gauche si on est sur la page 1
  prevBtn.classList.toggle('disabled', currentPage === 1);

  // Désactive la flèche droite si on est sur la dernière page
  nextBtn.classList.toggle('disabled', currentPage === totalPages);
}

// --- Quand on clique sur un numéro de page ---
pageButtons.forEach((btn, index) => {
  btn.addEventListener('click', (e) => {
    e.preventDefault(); // Empêche le lien de s’exécuter immédiatement

    const targetPage = index + 1; // Calcule le numéro de la page cible

    // Redirige vers la page correspondante
    if (targetPage === 1) {
      window.location.href = 'replays.html'; // Page 1
    } else {
      window.location.href = `page${targetPage}.html`; // Autres pages
    }
  });
});

// --- Quand on clique sur la flèche droite ---
nextBtn.addEventListener('click', () => {
  if (currentPage < totalPages) {
    const nextPage = currentPage + 1; // Page suivante

    // Redirige vers la page suivante
    if (nextPage === 1) {
      window.location.href = 'replays.html';
    } else {
      window.location.href = `page${nextPage}.html`;
    }
  }
});

// --- Quand on clique sur la flèche gauche ---
prevBtn.addEventListener('click', () => {
  if (currentPage > 1) {
    const prevPage = currentPage - 1; // Page précédente

    // Redirige vers la page précédente
    if (prevPage === 1) {
      window.location.href = 'replays.html';
    } else {
      window.location.href = `page${prevPage}.html`;
    }
  }
});

// Met à jour l'affichage au chargement de la page
updatePagination();
