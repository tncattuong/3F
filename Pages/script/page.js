window.onload = function() {
  const greetingElement = document.getElementById('greeting');
  const currentHour = new Date().getHours();
  if (currentHour >= 5 && currentHour < 12) {
    greetingElement.textContent = 'Chào buổi sáng'; 
  } else if (currentHour >= 12 && currentHour < 18) {
    greetingElement.textContent = 'Chào buổi chiều';  
  } else {
    greetingElement.textContent = 'Chào buổi tối';  
  }
};

document.addEventListener('DOMContentLoaded', function () {
  const icon = document.querySelector('.user-dropdown');
  const menu = document.getElementById("user-menu");

  // Toggle khi click vào icon
  icon?.addEventListener('click', function (e) {
    e.stopPropagation(); // Ngăn không cho sự kiện lan ra ngoài document
    const isShown = menu.style.display === "block";
    menu.style.display = isShown ? "none" : "block";
  });

  // Click ngoài thì ẩn menu-login
  document.addEventListener('click', function (e) {
    if (!menu.contains(e.target)) {
      menu.style.display = "none";
    }
  });
});

    function showCartDropdown(show) {
      const dropdown = document.getElementById('cart-dropdown');
      if (dropdown) {
        dropdown.style.display = show ? 'block' : 'none';
      }
    }
