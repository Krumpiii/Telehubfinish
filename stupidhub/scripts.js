document.addEventListener('DOMContentLoaded', function() {
    // Define functions first
    function setActive(id) {
        document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
        const targetSection = document.getElementById(id);
        if (targetSection) {
            targetSection.classList.add('active');
        }
    }
    
    function setNavActive(navId) {
        document.querySelectorAll('.sidebar ul li a').forEach(a => a.classList.remove('active'));
        document.getElementById(navId).classList.add('active');
    }
    
    function setMobileNavActive(navId) {
        document.querySelectorAll('.mobile-nav ul li a').forEach(a => a.classList.remove('active'));
        const activeLink = document.getElementById(navId);
        if (activeLink) {
            activeLink.classList.add('active');
        }
    }
    
    function fadeIn(el) {
        el.style.opacity = 0;
        el.style.transition = 'opacity 0.5s';
        setTimeout(() => { el.style.opacity = 1; }, 10);
    }
    
    function loadBookings() {
        fetch('bookings.php').then(r => r.text()).then(html => {
            document.getElementById('bookings-list').innerHTML = html;
            fadeIn(document.getElementById('bookings-list'));
        });
    }
    
    function loadAutoShop() {
        fetch('autoshop.php').then(r => r.text()).then(html => {
            document.getElementById('autoshop-list').innerHTML = html;
            fadeIn(document.getElementById('autoshop-list'));
        });
    }
    
    function loadCategories() {
        fetch('autoshop_categories.php')
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const select = document.getElementById('product-category');
                    // Keep the first option (Select category...)
                    const firstOption = select.querySelector('option[value=""]');
                    select.innerHTML = '';
                    select.appendChild(firstOption);
                    
                    // Add categories from database
                    data.categories.forEach(category => {
                        const option = document.createElement('option');
                        option.value = category;
                        option.textContent = category;
                        select.appendChild(option);
                    });
                }
            })
            .catch(err => {
                console.log('Error loading categories:', err);
            });
    }
    
    // Mobile navigation now handled by PHP - no JavaScript needed
    
    // Sidebar navigation
    document.getElementById('nav-chats').onclick = function() {
        setActive('section-chats');
        setNavActive('nav-chats');
    };
    document.getElementById('nav-bookings').onclick = function() {
        setActive('section-bookings');
        setNavActive('nav-bookings');
        loadBookings(); // Ensure bookings load when switching tab
    };
    document.getElementById('nav-autoshop').onclick = function() {
        setActive('section-autoshop');
        setNavActive('nav-autoshop');
        loadAutoShop(); // Load AutoShop content when switching to AutoShop tab
    };
    // Load chats
    if (document.getElementById('chats-list')) loadChats && loadChats();
    // Load bookings on page load (optional)
    if (document.getElementById('bookings-list')) loadBookings && loadBookings();
    // Load AutoShop on page load if AutoShop section is active
    if (document.getElementById('autoshop-list')) loadAutoShop && loadAutoShop();
    // Delegate chat link click
    document.body.addEventListener('click', function(e) {
        if (e.target.classList.contains('chat-link')) {
            const bookingId = e.target.getAttribute('data-booking');
            setActive('section-bookings');
            setNavActive('nav-bookings');
            loadBookings(); // Ensure bookings are loaded if not already
            // Scroll to booking
            setTimeout(() => {
                const bookingEl = document.getElementById('booking-' + bookingId);
                if (bookingEl) {
                    bookingEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    bookingEl.classList.add('highlight');
                    setTimeout(() => bookingEl.classList.remove('highlight'), 1500);
                }
            }, 300);
        }
    });
    // Booking delete handler
    document.body.addEventListener('click', function(e) {
        if (e.target.closest('.booking-delete-btn')) {
            const btn = e.target.closest('.booking-delete-btn');
            const bookingId = btn.getAttribute('data-booking-id');
            if (confirm('Are you sure you want to delete this booking and all related chats?')) {
                fetch('booking_delete.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'booking_id=' + encodeURIComponent(bookingId)
                }).then(r => r.json()).then(res => {
                    if (res.success) {
                        if (typeof loadBookings === 'function') loadBookings();
                        if (typeof loadChats === 'function') loadChats();
                    } else {
                        alert('Failed to delete booking.');
                    }
                });
            }
        }
    });
    // Chat delete handler
    document.body.addEventListener('click', function(e) {
        if (e.target.closest('.chat-delete-btn')) {
            const btn = e.target.closest('.chat-delete-btn');
            const chatId = btn.getAttribute('data-chat-id');
            if (confirm('Delete this chat message?')) {
                fetch('chat_delete.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'chat_id=' + encodeURIComponent(chatId)
                }).then(r => r.json()).then(res => {
                    if (res.success) {
                        if (typeof loadChats === 'function') loadChats();
                    } else {
                        alert('Failed to delete chat.');
                    }
                });
            }
        }
    });
    // Booking 'View Chat' button handler
    document.body.addEventListener('click', function(e) {
        const btn = e.target.closest('.booking-view-chat-btn');
        if (btn) {
            const userId = btn.getAttribute('data-user-id');
            setActive('section-chats');
            setNavActive('nav-chats');
            // Wait for users to load, then select the user
            setTimeout(() => {
                const userItems = document.querySelectorAll('.chat-user-item');
                let found = false;
                userItems.forEach(item => {
                    if (item.getAttribute('data-user-id') === userId) {
                        item.classList.add('active');
                        item.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        found = true;
                        item.querySelector('span').click();
                    } else {
                        item.classList.remove('active');
                    }
                });
                if (!found) {
                    alert('User for this booking not found in chat list.');
                }
            }, 200);
        }
    });
    
    // AutoShop form submission handler
    document.body.addEventListener('submit', function(e) {
        if (e.target.id === 'add-product-form') {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const category = formData.get('category').trim();
            const message = formData.get('message').trim();
            
            if (!category || !message) {
                alert('Please fill in both category and message fields.');
                return;
            }
            
            fetch('autoshop_add_product.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'category=' + encodeURIComponent(category) + '&message=' + encodeURIComponent(message)
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    e.target.reset();
                    loadAutoShop(); // Reload AutoShop content
                    closeAddProductModal();
                    alert('Product added successfully!');
                } else {
                    alert('Error adding product: ' + data.error);
                }
            })
            .catch(err => {
                alert('Error adding product. Please try again.');
            });
        }
    });
    
    // AutoShop modal functions
    window.showAddProductModal = function() {
        const modal = document.getElementById('add-product-modal');
        if (modal) {
            modal.style.display = 'flex';
            loadCategories(); // Load categories when opening modal
        }
    };
    
    window.closeAddProductModal = function() {
        const modal = document.getElementById('add-product-modal');
        if (modal) {
            modal.style.display = 'none';
        }
    };
    
    window.editProduct = function(productId) {
        // For now, just show an alert. You can implement edit functionality later
        alert('Edit functionality will be implemented soon! Product ID: ' + productId);
    };
    
    window.deleteProduct = function(productId) {
        if (confirm('Are you sure you want to delete this product?')) {
            fetch('autoshop_delete_product.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'product_id=' + encodeURIComponent(productId)
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    loadAutoShop(); // Reload AutoShop content
                    alert('Product deleted successfully!');
                } else {
                    alert('Error deleting product: ' + data.error);
                }
            })
            .catch(err => {
                alert('Error deleting product. Please try again.');
            });
        }
    };
    
    // Category management handlers
    document.body.addEventListener('click', function(e) {
        if (e.target.id === 'add-category-btn') {
            const newCategory = prompt('Enter new category name:');
            if (newCategory && newCategory.trim()) {
                const categoryName = newCategory.trim();
                const select = document.getElementById('product-category');
                
                // Check if category already exists
                const existingOption = Array.from(select.options).find(option => 
                    option.value.toLowerCase() === categoryName.toLowerCase()
                );
                
                if (existingOption) {
                    alert('Category "' + categoryName + '" already exists!');
                    return;
                }
                
                const option = document.createElement('option');
                option.value = categoryName;
                option.textContent = categoryName;
                select.appendChild(option);
                select.value = categoryName;
                alert('Category "' + categoryName + '" added successfully!');
            }
        }
        
        if (e.target.id === 'remove-category-btn') {
            const select = document.getElementById('product-category');
            const selectedValue = select.value;
            if (selectedValue && selectedValue !== '') {
                if (confirm('Are you sure you want to remove the "' + selectedValue + '" category?\n\nNote: This will only remove it from the dropdown, not from existing products.')) {
                    select.removeChild(select.selectedOptions[0]);
                    select.value = '';
                    alert('Category removed from dropdown successfully!');
                }
            } else {
                alert('Please select a category to remove.');
            }
        }
    });
}); 