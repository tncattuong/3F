        function updateTotal() {
            let checkboxes = document.querySelectorAll('.item-checkbox');
            let total = 0;
            checkboxes.forEach(function(checkbox) {
                if (checkbox.checked) {
                    let row = checkbox.closest('tr');
                    let price = parseFloat(row.dataset.price);
                    let qty = parseInt(row.dataset.qty);
                    total += price * qty;
                }
            });
            document.getElementById('selected-total').innerText = total.toLocaleString('vi-VN') + 'đ';
        }

        function validateCheckout() {
            const anyChecked = [...document.querySelectorAll('.item-checkbox')].some(cb => cb.checked);
            if (!anyChecked) {
                alert("Vui lòng chọn ít nhất 1 món để thanh toán.");
                return false;
            }
            return true;
        }

        function toggleSelectAll(checkbox) {
            const checkboxes = document.querySelectorAll('.item-checkbox');
            checkboxes.forEach(function(cb) {
                cb.checked = checkbox.checked;
            });
            updateTotal();
        }

//update số lượng sản phẩm + -
function updateQuantity(cartId, action) {
    fetch('updateCartQuantity.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'cart_id=' + cartId + '&action=' + action
    })
    .then(res => res.text())
    .then(data => {
        if (!isNaN(data)) {
            document.getElementById('quantity_' + cartId).value = data;
            location.reload(); // Hoặc cập nhật DOM subtotal nếu muốn mượt
        } else {
            alert(data);
        }
    })
    .catch(err => console.error("Lỗi khi cập nhật:", err));
}
