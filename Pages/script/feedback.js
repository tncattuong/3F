  const labels = document.querySelectorAll('.stars label');

  labels.forEach(label => {
    const value = parseInt(label.getAttribute('data-value'));

    label.addEventListener('mouseover', () => {
      highlightStars(value);
    });

    label.addEventListener('mouseout', () => {
      const checked = document.querySelector('input[name="rating"]:checked');
      highlightStars(checked ? parseInt(checked.value) : 0);
    });

    label.addEventListener('click', () => {
      document.getElementById('star' + value).checked = true;
      highlightStars(value);
    });
  });

  function highlightStars(value) {
    labels.forEach(label => {
      const starValue = parseInt(label.getAttribute('data-value'));
      if (starValue <= value) {
        label.classList.add('hover');
      } else {
        label.classList.remove('hover');
      }
    });
  }
