document.addEventListener('DOMContentLoaded', () => {
    // Navbar Scroll Effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Intersection Observer for scroll animations (fade in / slide up)
    const observerOptions = {
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px"
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                // Optional: Stop observing once animated
                // observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const hiddenElements = document.querySelectorAll('.hidden');
    hiddenElements.forEach((el) => observer.observe(el));

    // Light Parallax Effect on Mouse Move for "Zero-Gravity" feel
    document.addEventListener('mousemove', (e) => {
        const mouseX = e.clientX / window.innerWidth - 0.5;
        const mouseY = e.clientY / window.innerHeight - 0.5;

        // Animate elements with specific classes
        const slowElements = document.querySelectorAll('.float-slow');
        const mediumElements = document.querySelectorAll('.float-medium');
        const fastElements = document.querySelectorAll('.float-fast, .particle');

        slowElements.forEach(el => {
            el.style.transform = `translate(${mouseX * -10}px, ${mouseY * -10}px)`;
        });

        mediumElements.forEach(el => {
            // Check if it already has rotation or base transforms and keep them smooth
            // For simplicity, we just apply a subtle translate
            el.style.transform = `translate(${mouseX * 20}px, ${mouseY * 20}px)`;
        });

        fastElements.forEach(el => {
            el.style.transform = `translate(${mouseX * -40}px, ${mouseY * -40}px)`;
        });
    });

    // Gyroscope Effect for specific images
    const gyroImages = document.querySelectorAll('.gyro-image');
    gyroImages.forEach(img => {
        img.addEventListener('mousemove', (e) => {
            const rect = img.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = ((y - centerY) / centerY) * -15;
            const rotateY = ((x - centerX) / centerX) * 15;
            
            img.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.05)`;
            img.style.transition = 'transform 0.1s ease';
        });

        img.addEventListener('mouseleave', () => {
            img.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) scale(1)`;
            img.style.transition = 'transform 0.5s ease';
        });
    });
});
