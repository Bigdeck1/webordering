// ===== GLOBAL INTERACTIONS =====

document.addEventListener('DOMContentLoaded', () => {
    // 1. Navbar Scroll Effect
    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
                navbar.style.background = 'rgba(255, 255, 255, 0.95)';
                navbar.style.padding = '10px 5%';
            } else {
                navbar.classList.remove('scrolled');
                navbar.style.background = 'transparent';
                navbar.style.padding = '15px 5%';
            }
        });
    }

    // 2. Intersection Observer for Animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.fade-in, .slide-up').forEach(el => {
        observer.observe(el);
    });
});

// 3. Cart Visibility (Global toggle)
function toggleCart() {
    const sidebar = document.querySelector('.cart-sidebar');
    if (sidebar) {
        sidebar.scrollIntoView({ behavior: 'smooth' });
    } else {
        window.location.href = 'menu.php';
    }
}

// 4. Mobile Menu Toggle
function toggleMobileMenu() {
    const navLinks = document.querySelector('.navbar-links');
    if (navLinks) {
        navLinks.classList.toggle('show');
    }
}
