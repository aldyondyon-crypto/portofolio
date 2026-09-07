document.addEventListener('DOMContentLoaded', () => {

    /* ==========================================
       1. Typing Effect Preloader Logic
       ========================================== */
    const preloader = document.getElementById('preloader');
    const typingTextEl = document.getElementById('typing-text');
    
    if (preloader && typingTextEl) {
        const textToType = "Loading Portfolio...";
        let charIndex = 0;

        function typeEffect() {
            if (charIndex < textToType.length) {
                typingTextEl.textContent += textToType.charAt(charIndex);
                charIndex++;
                setTimeout(typeEffect, 80);
            }
        }

        typeEffect();

        const hidePreloader = () => {
            setTimeout(() => {
                preloader.classList.add('hidden');
            }, 600);
        };

        if (document.readyState === 'complete') {
            hidePreloader();
        } else {
            window.addEventListener('load', hidePreloader);
        }

        setTimeout(() => {
            preloader.classList.add('hidden');
        }, 3000);
    }

    /* ==========================================
       2. Animasi Progress Bar & Percentage
       ========================================== */
    function animateProgressBar(container) {
        const progressBars = container.querySelectorAll('.progress');
        progressBars.forEach(progressBar => {
            const targetWidth = progressBar.getAttribute('data-width');
            if (targetWidth) {
                progressBar.style.width = targetWidth;

                const skillItem = progressBar.closest('.skill-item');
                const percentText = skillItem ? skillItem.querySelector('.skill-percent') : null;

                if (percentText && (percentText.textContent === '0%' || percentText.textContent === '')) {
                    let startValue = 0;
                    const endValue = parseInt(targetWidth, 10);
                    const duration = 1500;
                    const stepTime = Math.max(Math.floor(duration / (endValue || 1)), 10);

                    const counter = setInterval(() => {
                        startValue += 1;
                        percentText.textContent = startValue + '%';
                        if (startValue >= endValue) {
                            percentText.textContent = endValue + '%';
                            clearInterval(counter);
                        }
                    }, stepTime);
                }
            }
        });
    }

    /* ==========================================
       3. Scroll Reveal Animation + Trigger Progress Bar
       ========================================== */
    const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');

    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    
                    // Jalankan animasi progress bar
                    animateProgressBar(entry.target);

                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -40px 0px'
        });

        revealElements.forEach(el => revealObserver.observe(el));
    } else {
        revealElements.forEach(el => {
            el.classList.add('active');
            animateProgressBar(el);
        });
    }

    /* ==========================================
       4. Mobile Navigation & ScrollSpy Active Link
       ========================================== */
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    const navLinks = document.querySelectorAll('.nav-link');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            const icon = navToggle.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-xmark');
            }
        });

        // Tutup menu mobile otomatis saat salah satu menu diklik
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
                const icon = navToggle.querySelector('i');
                if (icon) {
                    icon.classList.add('fa-bars');
                    icon.classList.remove('fa-xmark');
                }
            });
        });
    }

    // ScrollSpy: Menandai menu active sesuai section yang sedang di-scroll
    const sections = document.querySelectorAll('section[id], header[id]');
    function scrollActive() {
        const scrollY = window.pageYOffset;

        sections.forEach(current => {
            const sectionHeight = current.offsetHeight;
            const sectionTop = current.offsetTop - 150;
            const sectionId = current.getAttribute('id');
            const navItem = document.querySelector(`.nav-menu a[href*="${sectionId}"]`);

            if (navItem) {
                if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                    navItem.classList.add('active');
                } else {
                    navItem.classList.remove('active');
                }
            }
        });
    }
    window.addEventListener('scroll', scrollActive);
    scrollActive(); // Inisialisasi awal saat pertama kali dimuat

    /* ==========================================
       5. Client-side Contact Form Validation
       ========================================== */
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            const nama = document.getElementById('nama')?.value.trim();
            const email = document.getElementById('email')?.value.trim();
            const pesan = document.getElementById('pesan')?.value.trim();

            if (!nama || !email || !pesan) {
                e.preventDefault();
                alert('Harap isi semua kolom wajib!');
            }
        });
    }

    /* ==========================================
       6. Theme Toggle Logic
       ========================================== */
    const themeToggle = document.getElementById('themeToggle');

    if (localStorage.getItem('theme') === 'light') {
        document.documentElement.setAttribute('data-theme', 'light');
        if (themeToggle) {
            themeToggle.checked = true;
        }
    }

    if (themeToggle) {
        themeToggle.addEventListener('change', () => {
            if (themeToggle.checked) {
                document.documentElement.setAttribute('data-theme', 'light');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.removeAttribute('data-theme');
                localStorage.setItem('theme', 'dark');
            }
        });
    }

    /* ==========================================
       7. Vanilla Tilt 3D Card Animation
       ========================================== */
    if (typeof VanillaTilt !== 'undefined') {
        VanillaTilt.init(document.querySelectorAll(".project-card, .skill-category, .stat-card"), {
            max: 15,           // Tingkat kemiringan (derajat)
            speed: 400,        // Kecepatan animasi
            glare: true,       // Efek kilatan cahaya
            "max-glare": 0.25, // Intensitas kilatan
            scale: 1.03,       // Skala pembesaran saat di-hover
            perspective: 1000  // Kedalaman 3D
        });
    }

    /* ==========================================
       8. Spotlight Glowing Border Tracking Logic
       ========================================== */
    const spotlightCards = document.querySelectorAll('.project-card, .skill-category, .stat-card, .skill-card');
    
    spotlightCards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            card.style.setProperty('--mouse-x', `${x}px`);
            card.style.setProperty('--mouse-y', `${y}px`);
        });
    });

});