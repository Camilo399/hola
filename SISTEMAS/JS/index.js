document.addEventListener('DOMContentLoaded', () => {
    
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');

    const toggleMenu = () => {
        navMenu.classList.toggle('active');
        hamburger.classList.toggle('active');
    };

    hamburger.addEventListener('click', toggleMenu);

    document.querySelectorAll('.nav-menu a').forEach(n => n.addEventListener('click', () => {
        if (navMenu.classList.contains('active')) {
            toggleMenu(); 
        }
    }));

    const elementsToAnimate = document.querySelectorAll('[class*="animate-"]');

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                
                element.style.opacity = '1';
                element.style.transform = 'none';

                const delayClass = Array.from(element.classList).find(cls => cls.startsWith('delay-'));
                if (delayClass) {
                    const delayMs = parseInt(delayClass.replace('delay-', ''));
                    element.style.transitionDelay = `${delayMs / 1000}s`;
                }
                
                observer.unobserve(element);
            }
        });
    }, {
        rootMargin: '0px',
        threshold: 0.2
    });

    elementsToAnimate.forEach(element => {
        observer.observe(element);
    });
});



