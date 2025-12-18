// Enhanced SafariLearn JavaScript with Mobile Support

document.addEventListener('DOMContentLoaded', function () {
    // Create and add mobile menu toggle if it doesn't exist
    const header = document.querySelector('header .container');
    const nav = document.querySelector('nav');

    if (nav && !document.querySelector('.mobile-menu-toggle')) {
        const mobileToggle = document.createElement('div');
        mobileToggle.className = 'mobile-menu-toggle';
        mobileToggle.innerHTML = '<span></span><span></span><span></span>';

        // Insert after logo
        const logo = document.querySelector('.logo');
        if (logo) {
            logo.after(mobileToggle);
        }

        // Mobile menu toggle functionality
        mobileToggle.addEventListener('click', function () {
            this.classList.toggle('active');
            nav.classList.toggle('active');
        });

        // Close menu when clicking nav links
        const navLinks = document.querySelectorAll('nav a');
        navLinks.forEach(link => {
            link.addEventListener('click', function () {
                mobileToggle.classList.remove('active');
                nav.classList.remove('active');
            });
        });

        // Close menu when clicking outside
        document.addEventListener('click', function (e) {
            if (!nav.contains(e.target) && !mobileToggle.contains(e.target)) {
                mobileToggle.classList.remove('active');
                nav.classList.remove('active');
            }
        });
    }

    // Auth Buttons
    const loginBtn = document.getElementById('loginBtn');
    const signupBtn = document.getElementById('signupBtn');
    const adminSection = document.getElementById('adminSection');

    if (loginBtn) {
        loginBtn.addEventListener('click', function () {
            window.location.href = 'login.html';
        });
    }

    if (signupBtn) {
        signupBtn.addEventListener('click', function () {
            window.location.href = 'signup.html';
        });
    }

    // Quiz option selection (for demo/static pages only, not quizzes.html)
    const pageFileName = window.location.pathname.split('/').pop() || 'Index.html';
    if (pageFileName !== 'quizzes.html') {
        const quizOptions = document.querySelectorAll('.quiz-option');
        quizOptions.forEach(option => {
            option.addEventListener('click', function () {
                // Remove selected class from all options
                quizOptions.forEach(opt => opt.classList.remove('selected'));
                // Add selected class to clicked option
                this.classList.add('selected');
            });
        });
    }

    // Filter buttons
    const filterButtons = document.querySelectorAll('.filter-btn');
    filterButtons.forEach(button => {
        button.addEventListener('click', function () {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');

            // Filter animals (if on animals page)
            const category = this.textContent.toLowerCase();
            const animalCards = document.querySelectorAll('.animal-card');

            animalCards.forEach(card => {
                if (category === 'all') {
                    card.style.display = 'block';
                } else {
                    // This is a simplified filter - in a real app, you'd filter based on data attributes
                    card.style.display = 'block';
                }
            });
        });
    });

    // Add fade-in animation to animal cards
    const animalCards = document.querySelectorAll('.animal-card');
    animalCards.forEach((card, index) => {
        card.style.opacity = '0';
        setTimeout(() => {
            card.classList.add('fade-in');
        }, 300 + (index * 100));
    });

    // Add fade-in to feature cards
    const featureCards = document.querySelectorAll('.feature-card');
    featureCards.forEach((card, index) => {
        card.style.opacity = '0';
        setTimeout(() => {
            card.classList.add('fade-in');
        }, 500 + (index * 150));
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && document.querySelector(href)) {
                e.preventDefault();
                document.querySelector(href).scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

    // View Profile buttons functionality
    const viewProfileBtns = document.querySelectorAll('.animal-card .btn-primary');
    viewProfileBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            window.location.href = 'profile.html';
        });
    });

    // Quiz navigation is now handled in quizzes.html
    // Removed old demo code that was conflicting with actual quiz functionality

    // Admin form submission
    const adminForm = document.querySelector('.admin-form');
    // Enhanced Admin Form Submission
    if (adminForm) {
        const submitBtn = adminForm.querySelector('button.btn-primary'); // More specific selector
        if (submitBtn) {
            submitBtn.addEventListener('click', async function (e) {
                e.preventDefault();

                // Get form values
                const animalData = {
                    name: document.getElementById('animalName')?.value,
                    scientific_name: document.getElementById('scientificName')?.value,
                    category: document.getElementById('category')?.value,
                    conservation: document.getElementById('conservation')?.value,
                    habitat: document.getElementById('habitat')?.value,
                    diet: document.getElementById('diet')?.value,
                    description: document.getElementById('description')?.value,
                    behavior: document.getElementById('behavior')?.value,
                    conservation_efforts: document.getElementById('conservationEfforts')?.value,
                    threats: document.getElementById('threats')?.value,
                    lifespan: document.getElementById('lifespan')?.value,
                    weight: document.getElementById('weight')?.value,
                    size: document.getElementById('size')?.value,
                    speed: document.getElementById('speed')?.value,
                    population: document.getElementById('population')?.value,
                    gestation: document.getElementById('gestation')?.value,
                    image_url: document.getElementById('imageUrl')?.value
                };

                // Basic validation
                if (!animalData.name || !animalData.scientific_name) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Information',
                        text: 'Please fill in at least the Name and Scientific Name.',
                        confirmButtonColor: '#2a6b44'
                    });
                    return;
                }

                try {
                    const response = await fetch('../php/save_animal.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(animalData)
                    });

                    const result = await response.json();

                    if (result.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: result.message,
                            confirmButtonColor: '#2a6b44'
                        });
                        // Clear inputs
                        adminForm.querySelectorAll('input, textarea').forEach(field => field.value = '');
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: result.message,
                            confirmButtonColor: '#2a6b44'
                        });
                    }
                } catch (error) {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Connection Error',
                        text: 'Failed to save animal. Please try again.',
                        confirmButtonColor: '#2a6b44'
                    });
                }
            });
        }
    }

    // Badge hover effect enhancement
    const badgeCards = document.querySelectorAll('.badge-card');
    badgeCards.forEach(badge => {
        badge.addEventListener('click', function () {
            const badgeName = this.querySelector('.badge-name').textContent;
            Swal.fire({
                icon: 'info',
                title: badgeName,
                text: 'This badge is currently locked. Complete related quizzes to unlock it!',
                confirmButtonColor: '#2a6b44'
            });
        });
    });

    // Lazy loading for images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.classList.add('fade-in');
                    observer.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // Back to top button
    const createBackToTop = () => {
        const backToTop = document.createElement('button');
        backToTop.innerHTML = '<i class="fas fa-arrow-up"></i>';
        backToTop.className = 'back-to-top';
        backToTop.style.cssText = `
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            border: none;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
            z-index: 999;
        `;

        document.body.appendChild(backToTop);

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTop.style.display = 'flex';
            } else {
                backToTop.style.display = 'none';
            }
        });

        backToTop.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        backToTop.addEventListener('mouseenter', () => {
            backToTop.style.transform = 'translateY(-5px)';
            backToTop.style.boxShadow = '0 6px 16px rgba(0,0,0,0.2)';
        });

        backToTop.addEventListener('mouseleave', () => {
            backToTop.style.transform = 'translateY(0)';
            backToTop.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
        });
    };

    createBackToTop();

    // Active navigation highlighting based on current page
    const currentPage = window.location.pathname.split('/').pop() || 'Index.html';
    document.querySelectorAll('nav a').forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage ||
            (currentPage === '' && linkPage === 'Index.html') ||
            (currentPage === 'Index.html' && linkPage === '#home')) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });

    // Touch device optimization
    if ('ontouchstart' in window) {
        document.body.classList.add('touch-device');
    }

    // Responsive table handling (if any tables exist)
    const tables = document.querySelectorAll('table');
    tables.forEach(table => {
        const wrapper = document.createElement('div');
        wrapper.style.overflowX = 'auto';
        table.parentNode.insertBefore(wrapper, table);
        wrapper.appendChild(table);
    });

    console.log('SafariLearn enhanced features loaded successfully!');
});