// Script pour le carrousel de la section Articles
const carousel = document.querySelector('.carousel');
const leftBtn = document.querySelector('.nav-button.left');
const rightBtn = document.querySelector('.nav-button.right');

function updateNavButtons() {
  const scrollLeft = carousel.scrollLeft;
  const maxScrollLeft = carousel.scrollWidth - carousel.clientWidth;

  if (scrollLeft <= 0) {
    leftBtn.style.backgroundColor = 'rgba(0, 150, 64, 0.5)';
    rightBtn.style.backgroundColor = '#009640';
  } else if (scrollLeft >= maxScrollLeft) {
    leftBtn.style.backgroundColor = '#009640';
    rightBtn.style.backgroundColor = 'rgba(0, 150, 64, 0.5)';
  } else {
    leftBtn.style.backgroundColor = '#009640';
    rightBtn.style.backgroundColor = '#009640';
  }
}

leftBtn.addEventListener('click', () => {
  carousel.scrollBy({
    left: -740,
    behavior: 'smooth'
  });
});

rightBtn.addEventListener('click', () => {
  carousel.scrollBy({
    left: 740,
    behavior: 'smooth'
  });
});

carousel.addEventListener('scroll', updateNavButtons);
window.addEventListener('load', updateNavButtons);
