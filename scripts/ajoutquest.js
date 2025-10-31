const categorie = document.getElementById('categorie');
  const hashtags = document.getElementById('hashtags');
  const question = document.getElementById('question');
  const btnPublier = document.getElementById('btnPublier');

  function checkFields() {
    const isFilled = categorie.value || hashtags.value.trim() || question.value.trim();
    btnPublier.classList.toggle('active', !!isFilled);
  }

  categorie.addEventListener('input', checkFields);
  hashtags.addEventListener('input', checkFields);
  question.addEventListener('input', checkFields);