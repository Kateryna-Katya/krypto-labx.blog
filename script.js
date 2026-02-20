document.addEventListener('DOMContentLoaded', () => {
    // 1. Initialize Lucide Icons
    lucide.createIcons();

    // =========================================
    // HERO INTERACTIVE NETWORK ANIMATION (RESTORED)
    // =========================================
    const netCanvas = document.getElementById('hero-network-canvas');
    if (netCanvas) {
        const nCtx = netCanvas.getContext('2d');
        let dots = [];
        // На мобильных делаем меньше точек для производительности
        const dotsCount = window.innerWidth < 768 ? 40 : 80;
        const connectionDistance = 150;
        let mouse = { x: null, y: null };

        window.addEventListener('mousemove', (e) => {
            mouse.x = e.clientX;
            mouse.y = e.clientY;
        });

        function resizeNet() {
            netCanvas.width = netCanvas.parentElement.offsetWidth;
            netCanvas.height = netCanvas.parentElement.offsetHeight;
        }
        window.addEventListener('resize', resizeNet);
        resizeNet();

        class Dot {
            constructor() {
                this.x = Math.random() * netCanvas.width;
                this.y = Math.random() * netCanvas.height;
                this.vx = (Math.random() - 0.5) * 0.5;
                this.vy = (Math.random() - 0.5) * 0.5;
                this.radius = Math.random() * 2 + 1;
            }
            update() {
                this.x += this.vx; this.y += this.vy;
                if (this.x < 0 || this.x > netCanvas.width) this.vx *= -1;
                if (this.y < 0 || this.y > netCanvas.height) this.vy *= -1;

                // Mouse interaction
                if (mouse.x) {
                    let dx = mouse.x - this.x;
                    let dy = mouse.y - this.y;
                    let dist = Math.sqrt(dx*dx + dy*dy);
                    if (dist < 100) {
                        this.x -= dx * 0.02;
                        this.y -= dy * 0.02;
                    }
                }
            }
            draw() {
                nCtx.beginPath();
                nCtx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                nCtx.fillStyle = 'rgba(99, 102, 241, 0.8)';
                nCtx.fill();
            }
        }

        for (let i = 0; i < dotsCount; i++) dots.push(new Dot());

        function animateNet() {
            nCtx.clearRect(0, 0, netCanvas.width, netCanvas.height);
            for (let i = 0; i < dots.length; i++) {
                dots[i].update(); dots[i].draw();
                for (let j = i + 1; j < dots.length; j++) {
                    let dx = dots[i].x - dots[j].x;
                    let dy = dots[i].y - dots[j].y;
                    let dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < connectionDistance) {
                        nCtx.beginPath();
                        nCtx.strokeStyle = `rgba(255, 107, 53, ${1 - dist / connectionDistance})`;
                        nCtx.lineWidth = 0.5;
                        nCtx.moveTo(dots[i].x, dots[i].y);
                        nCtx.lineTo(dots[j].x, dots[j].y);
                        nCtx.stroke();
                    }
                }
            }
            requestAnimationFrame(animateNet);
        }
        animateNet();
    }

    // =========================================
    // CASES SLIDER LOGIC
    // =========================================
    const compareBox = document.querySelector('.compare-box');
    const beforePane = document.querySelector('.compare-pane--before');
    const handle = document.querySelector('.compare-handle');

    if (compareBox && beforePane && window.innerWidth > 768) {
        const move = (e) => {
            let x = e.type.includes('touch') ? e.touches[0].pageX : e.pageX;
            let boxRect = compareBox.getBoundingClientRect();
            let posX = x - boxRect.left;
            let width = boxRect.width;
            if (posX < 0) posX = 0;
            if (posX > width) posX = width;
            let percent = (posX / width) * 100;
            beforePane.style.width = `${percent}%`;
            handle.style.left = `${percent}%`;
        };
        compareBox.addEventListener('mousemove', move);
        compareBox.addEventListener('touchmove', move);
    }

    // =========================================
    // MOBILE MENU LOGIC
    // =========================================
    const burger = document.getElementById('burger');
    const mobileMenu = document.getElementById('mobileMenu');
    const menuLinks = document.querySelectorAll('.mobile-menu__link');

    const toggleMenu = () => {
        burger.classList.toggle('active');
        mobileMenu.classList.toggle('active');
        document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
    };
    burger.addEventListener('click', toggleMenu);
    menuLinks.forEach(link => link.addEventListener('click', toggleMenu));

    // =========================================
    // CONTACT FORM & CAPTCHA
    // =========================================
    const contactForm = document.getElementById('contactForm');
    if(contactForm) {
        const phoneInput = document.getElementById('phoneInput');
        const captchaLabel = document.getElementById('captchaLabel');
        const formMessage = document.getElementById('formMessage');
        let captchaResult;
        const generateCaptcha = () => {
            const a = Math.floor(Math.random() * 10) + 1;
            const b = Math.floor(Math.random() * 10) + 1;
            captchaResult = a + b;
            captchaLabel.innerText = `Решите пример: ${a} + ${b} = ?`;
        };
        generateCaptcha();
        phoneInput.addEventListener('input', (e) => { e.target.value = e.target.value.replace(/\D/g, ''); });

        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const userCaptcha = document.getElementById('captchaInput').value;
            if (parseInt(userCaptcha) !== captchaResult) {
                alert('Неверный ответ на капчу!'); generateCaptcha(); return;
            }
            // Simulate AJAX
            const submitBtn = contactForm.querySelector('button');
            submitBtn.disabled = true; submitBtn.innerText = 'Отправка...';
            setTimeout(() => {
                contactForm.reset();
                formMessage.innerText = 'Сообщение успешно отправлено! Мы свяжемся с вами в ближайшее время.';
                formMessage.classList.add('success');
                formMessage.style.display = 'block';
                submitBtn.disabled = false; submitBtn.innerText = 'Начать сейчас'; generateCaptcha();
                setTimeout(() => { formMessage.style.display = 'none'; }, 5000);
            }, 1500);
        });
    }

    // =========================================
    // COOKIE POPUP
    // =========================================
    const cookiePopup = document.getElementById('cookiePopup');
    if(cookiePopup) {
        const acceptBtn = document.getElementById('acceptCookies');
        if (!localStorage.getItem('cookieAccepted')) {
            setTimeout(() => cookiePopup.classList.add('active'), 2000);
        }
        acceptBtn.addEventListener('click', () => {
            localStorage.setItem('cookieAccepted', 'true');
            cookiePopup.classList.remove('active');
        });
    }
    
    // Scroll Reveal (Simple version)
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.method__step, .blog__card, .contact__info, .contact__form-wrapper').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease-out';
        observer.observe(el);
    });
});