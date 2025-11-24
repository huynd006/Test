// Auto hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 300);
        }, 5000);
    });
});

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
        form.addEventListener('submit', function(e) {
            const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
            let isValid = true;
            
            inputs.forEach(function(input) {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#e74c3c';
                } else {
                    input.style.borderColor = '#ddd';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Vui lòng điền đầy đủ thông tin bắt buộc');
            }
        });
    }
}

// Initialize form validation
document.addEventListener('DOMContentLoaded', function() {
    validateForm('register-form');
    validateForm('login-form');
    validateForm('checkout-form');
});

// Quantity input validation
document.querySelectorAll('input[type="number"]').forEach(function(input) {
    input.addEventListener('change', function() {
        const min = parseInt(this.getAttribute('min')) || 1;
        const max = parseInt(this.getAttribute('max')) || 999;
        let value = parseInt(this.value) || min;
        
        if (value < min) value = min;
        if (value > max) value = max;
        
        this.value = value;
    });
});

// Image error handler
document.querySelectorAll('img').forEach(function(img) {
    img.addEventListener('error', function() {
        this.src = 'public/images/no-image.jpg';
    });
});

// Confirm delete
function confirmDelete(message) {
    return confirm(message || 'Bạn có chắc muốn xóa?');
}

// Format price
function formatPrice(price) {
    return new Intl.NumberFormat('vi-VN').format(price) + ' đ';
}

// Add to cart animation
function addToCartAnimation() {
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = 'Đã thêm!';
    btn.style.backgroundColor = '#27ae60';
    
    setTimeout(function() {
        btn.innerHTML = originalText;
        btn.style.backgroundColor = '';
    }, 2000);
}

// Smooth scroll
function smoothScroll(target) {
    document.querySelector(target).scrollIntoView({
        behavior: 'smooth'
    });
}

// Search functionality
function performSearch(query) {
    if (query.trim()) {
        window.location.href = 'index.php?action=products&search=' + encodeURIComponent(query);
    }
}

// Rating stars
function setRating(rating) {
    const stars = document.querySelectorAll('.rating-stars .fa-star');
    stars.forEach(function(star, index) {
        if (index < rating) {
            star.classList.add('active');
        } else {
            star.classList.remove('active');
        }
    });
}

// Cart update
function updateCartItem(itemId, quantity) {
    if (quantity > 0) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'index.php?action=cart_update';
        
        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'id';
        idInput.value = itemId;
        
        const quantityInput = document.createElement('input');
        quantityInput.type = 'hidden';
        quantityInput.name = 'quantity';
        quantityInput.value = quantity;
        
        form.appendChild(idInput);
        form.appendChild(quantityInput);
        document.body.appendChild(form);
        form.submit();
    }
}

// Remove cart item
function removeCartItem(itemId) {
    if (confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')) {
        window.location.href = 'index.php?action=cart_remove&id=' + itemId;
    }
}

// Initialize dropdown menu
document.addEventListener('DOMContentLoaded', function() {
    const dropdowns = document.querySelectorAll('.dropdown');
    dropdowns.forEach(function(dropdown) {
        dropdown.addEventListener('mouseenter', function() {
            this.querySelector('.dropdown-menu').style.display = 'block';
        });
        dropdown.addEventListener('mouseleave', function() {
            this.querySelector('.dropdown-menu').style.display = 'none';
        });
    });
});

// Mobile menu toggle (if needed)
function toggleMobileMenu() {
    const navMenu = document.querySelector('.nav-menu');
    navMenu.classList.toggle('active');
}











