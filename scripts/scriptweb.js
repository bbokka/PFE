 const calendarDays = document.getElementById('calendarDays');
        const monthYear = document.getElementById('monthYear');
        const eventDate = document.getElementById('event-date');
        const event1 = document.getElementById('event1');
        const event2 = document.getElementById('event2');
      
        let currentDate = new Date(2025, 6); // Juillet 2025
      
        function renderCalendar(date) {
          calendarDays.innerHTML = '';
          const year = date.getFullYear();
          const month = date.getMonth();
      
          const firstDay = new Date(year, month, 1).getDay();
          const lastDate = new Date(year, month + 1, 0).getDate();
      
          monthYear.textContent = date.toLocaleDateString('fr-FR', { month: 'long', year: 'numeric' });
      
          const blanks = (firstDay + 6) % 7;
          for (let i = 0; i < blanks; i++) {
            const emptyDiv = document.createElement('div');
            calendarDays.appendChild(emptyDiv);
          }
      
          for (let d = 1; d <= lastDate; d++) {
            const day = document.createElement('div');
            day.className = 'calendar-day';
            day.textContent = d;
      
            // Juillet 12
            if (month === 6 && d === 12) {
              day.classList.add('active');
            }
      
            // Août 18
            if (month === 7 && d === 18) {
              day.classList.add('active');
            }
      
            calendarDays.appendChild(day);
          }
      
          updateEvents(month);
        }
      
        function updateEvents(month) {
          if (month === 6) {
            eventDate.textContent = "Juillet 12, Lundi";
            event1.textContent = "gestion de l’argent au quotidien";
            event2.textContent = "Épargne et investissements";
          } else if (month === 7) {
            eventDate.textContent = "Août 18, Lundi";
            event1.textContent = "Services Financiers Numériques";
            event2.textContent = "Comprendre le Crédit et les Prêts";
          } else {
            eventDate.textContent = "Aucun événement prévu";
            event1.textContent = "";
            event2.textContent = "";
          }
        }
      
        function changeMonth(offset) {
          currentDate.setMonth(currentDate.getMonth() + offset);
          renderCalendar(currentDate);
        }
      
        renderCalendar(currentDate);
function updateEvents(month) {
  if (month === 6) {
    eventDate.textContent = "Juillet 12, Lundi";
    event1.textContent = "gestion de l’argent au quotidien";
    event2.textContent = "Épargne et investissements";
  } else if (month === 7) {
    eventDate.textContent = "Août 18, Lundi";
    event1.textContent = "Services Financiers Numériques";
    event2.textContent = "Comprendre le Crédit et les Prêts";
  } else {
    eventDate.textContent = "Aucun séminaire prévu";
    event1.textContent = "";
    event2.textContent = "";
  }
}

function changeMonth(offset) {
  currentDate.setMonth(currentDate.getMonth() + offset);
  renderCalendar(currentDate);
}

renderCalendar(currentDate);


  const images = [
    '../images/apprennants.png',
    '../images/image2.png',    // Remplace par le nom réel de ta 2e image
    '../images/image3.png',     // Remplace par le nom réel de ta 3e image
    '../images/image4.png',
    '../images/image5.png'
  ];
  let index = 0;

  function changerImage() {
    index = (index + 1) % images.length; // Passe à l’image suivante, et revient à 0 après la dernière
    document.getElementById('imageTemoignage').src = images[index];
  }