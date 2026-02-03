// assets/js/script.js

document.addEventListener('DOMContentLoaded', () => {
    // Ajax Search
    const searchForm = document.getElementById('searchForm');
    if (searchForm) {
        // Debounce function to limit API calls
        let timeout = null;

        const performSearch = () => {
            const formData = new FormData(searchForm);
            const params = new URLSearchParams(formData);

            fetch(`../ajax/search.php?${params.toString()}`)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('menu-grid').innerHTML = html;
                })
                .catch(error => console.error('Error:', error));
        };

        const inputs = searchForm.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('input', () => {
                clearTimeout(timeout);
                timeout = setTimeout(performSearch, 300);
            });
        });
    }

    // Ajax Add to Cart
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('add-to-cart-btn')) {
            const btn = e.target;
            const id = btn.dataset.id;

            fetch('../ajax/cart_action.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=add&id=${id}`
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Update Cart Count
                        updateCartCount();
                        // Optional: Show success animation
                        btn.textContent = 'Added!';
                        setTimeout(() => btn.textContent = 'Add to Cart', 1000);
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => console.error('Error:', error));
        }
    });

    // Update Cart Count
    function updateCartCount() {
        fetch('../ajax/get_cart_count.php')
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('cart-count');
                if (badge) badge.textContent = data.count;
            });
    }

    // Initial load
    if (document.getElementById('cart-count')) updateCartCount();
});

function filterCategory(category, btn) {
    // Update active button
    document.querySelectorAll('.btn-category').forEach(b => {
        b.style.background = 'white';
        b.style.color = '#2d3436';
    });
    btn.style.background = '#ff6b6b';
    btn.style.color = 'white';

    // Update hidden input and trigger search
    document.getElementById('categoryInput').value = category;

    // Trigger search manually
    const searchForm = document.getElementById('searchForm');
    const formData = new FormData(searchForm);
    const params = new URLSearchParams(formData);

    fetch(`../ajax/search.php?${params.toString()}`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('menu-grid').innerHTML = html;
        })
        .catch(error => console.error('Error:', error));
}
