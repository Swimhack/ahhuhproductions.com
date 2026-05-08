// Ahhuh Productions - Interaction & Motion Graphics
// Handles scroll reveals and production-style counters

document.addEventListener('DOMContentLoaded', () => {
    
    // 0. Mobile Menu Toggle
    const menuBtn = document.getElementById('menu-btn');
    const navLinks = document.getElementById('nav-links');
    let menuOpen = false;

    if (menuBtn && navLinks) {
        menuBtn.addEventListener('click', () => {
            if(!menuOpen) {
                menuBtn.classList.add('open');
                navLinks.classList.add('active');
                menuOpen = true;
            } else {
                menuBtn.classList.remove('open');
                navLinks.classList.remove('active');
                menuOpen = false;
            }
        });

        // Close menu when clicking a link
        const links = navLinks.querySelectorAll('a');
        links.forEach(link => {
            link.addEventListener('click', () => {
                menuBtn.classList.remove('open');
                navLinks.classList.remove('active');
                menuOpen = false;
            });
        });
    }
    
    // 1. Scroll Reveal Logic
    const revealElements = document.querySelectorAll('.reveal, .reveal-left');
    
    const revealOnScroll = () => {
        const triggerBottom = window.innerHeight / 5 * 4;
        
        revealElements.forEach(el => {
            const elTop = el.getBoundingClientRect().top;
            
            if (elTop < triggerBottom) {
                el.classList.add('active');
            }
        });
    };
    
    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll(); // Initial check

    // 2. Vertical Social Interaction
    // Could add hover effects here if needed

    // 3. Fake Counter (To add production "stats" credibility)
    const counters = document.querySelectorAll('.counter-number');
    counters.forEach(counter => {
        const target = +counter.getAttribute('data-target');
        const updateCount = () => {
            const count = +counter.innerText;
            const inc = target / 100;
            
            if (count < target) {
                counter.innerText = Math.ceil(count + inc);
                setTimeout(updateCount, 20);
            } else {
                counter.innerText = target + '+';
            }
        };
        
        // Trigger counter when it reveals
        const observer = new IntersectionObserver((entries) => {
            if(entries[0].isIntersecting) updateCount();
        }, { threshold: 0.5 });
        
        observer.observe(counter);
    });
});
