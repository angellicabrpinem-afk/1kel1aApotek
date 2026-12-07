/**
 * PILDIR Polinef - Main JavaScript Engine
 * Pemilihan Direktur Politeknik Negeri Fakfak (2025-2029)
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Dynamic Animated Text Typing Effect
    initTypingEffect();

    // 2. Navbar Scroll Behavior
    initNavbarScroll();

    // 3. Document & Candidate Search Filter
    initSearchFilter();

    // 4. Smooth Scroll for Nav Links
    initSmoothScroll();
});

/**
 * Animated Typing Effect for "Who the next?"
 */
function initTypingEffect() {
    const targetEl = document.querySelector('.changecontent');
    if (!targetEl) return;

    const words = [
        "Bakal Calon",
        "Direktur",
        "Politeknik Negeri Fakfak",
        "Periode 2025 - 2029"
    ];

    let wordIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    const typingSpeed = 100;
    const erasingSpeed = 50;
    const delayBetweenWords = 2000;

    function type() {
        const currentWord = words[wordIndex];

        if (isDeleting) {
            targetEl.textContent = currentWord.substring(0, charIndex - 1);
            charIndex--;
        } else {
            targetEl.textContent = currentWord.substring(0, charIndex + 1);
            charIndex++;
        }

        let delta = isDeleting ? erasingSpeed : typingSpeed;

        if (!isDeleting && charIndex === currentWord.length) {
            delta = delayBetweenWords;
            isDeleting = true;
        } else if (isDeleting && charIndex === 0) {
            isDeleting = false;
            wordIndex = (wordIndex + 1) % words.length;
            delta = 500;
        }

        setTimeout(type, delta);
    }

    type();
}

/**
 * Navbar Elevation & Active Link Handler on Scroll
 */
function initNavbarScroll() {
    const navbar = document.getElementById('navbar');
    const sections = document.querySelectorAll('section[id], div[id]');
    const navLinks = document.querySelectorAll('.nav-link');

    window.addEventListener('scroll', () => {
        // Sticky Shadow
        if (window.scrollY > 50) {
            navbar.classList.add('navbar-scrolled', 'shadow-sm');
        } else {
            navbar.classList.remove('navbar-scrolled', 'shadow-sm');
        }

        // Active Link Spy
        let currentSectionId = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 100;
            const sectionHeight = section.offsetHeight;
            if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
                currentSectionId = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${currentSectionId}` || 
               (currentSectionId === 'home' && link.getAttribute('href') === 'index.php')) {
                link.classList.add('active');
            }
        });
    });
}

/**
 * Live Search Filter for Documents and Candidate Cards
 */
function initSearchFilter() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;

    searchInput.addEventListener('input', (e) => {
        const term = e.target.value.toLowerCase().trim();
        
        // Filter Download Documents
        const docItems = document.querySelectorAll('.download-card');
        docItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(term)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });

        // Filter Candidates
        const candidateCards = document.querySelectorAll('.candidate-card-wrapper');
        candidateCards.forEach(card => {
            const title = card.getAttribute('data-name')?.toLowerCase() || '';
            if (title.includes(term) || term === '') {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
}

/**
 * Smooth Scroll Implementation
 */
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });

                // Auto collapse mobile menu if open
                const myNavbar = document.getElementById('mynavbar');
                if (myNavbar && myNavbar.classList.contains('show')) {
                    const bsCollapse = bootstrap.Collapse.getInstance(myNavbar);
                    if (bsCollapse) bsCollapse.hide();
                }
            }
        });
    });
}
