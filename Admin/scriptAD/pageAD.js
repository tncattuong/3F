    function validatePrice() {
      const priceInput = document.getElementById('productPrice');
      const priceError = document.getElementById('priceError');
      const priceValue = priceInput.value;

      if (isNaN(priceValue) || priceValue === "") {
        priceError.textContent = "Vui lòng nhập số hợp lệ.";
        priceInput.style.borderColor = "red"; 
      } else {
        priceError.textContent = ""; 
        priceInput.style.borderColor = ""; 
      }
    }

    document.getElementById('productForm').addEventListener('reset', function () {
      document.getElementById('priceError').textContent = "";
      document.getElementById('productPrice').style.borderColor = "";
    });


    function toggleUserMenu() {
      const menu = document.getElementById('user-menu');
      menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
    }

    // Ẩn khi click ra ngoài
    document.addEventListener('click', function(e) {
      const dropdown = document.querySelector('.user-dropdown');
      if (!dropdown.contains(e.target)) {
        document.getElementById('user-menu').style.display = 'none';
      }
    });

