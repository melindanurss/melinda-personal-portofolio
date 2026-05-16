// ===========================================
// PORTFOLIO APPLICATION - GHIBLI STYLE
// ===========================================

class PortfolioApp {
    constructor() {
        this.init();
    }

    async init() {
        console.log('🎀 Portfolio Application Initialized');
        
        // Initialize components
        await this.initPreloader();
        this.initBackgroundEffects();
        this.initTypingEffect();
        this.initNavigation();
        this.initScrollAnimations();
        this.initSkillProgress();
        this.initContactForm();
        this.initInteractiveElements();
        this.initMobileMenu();
        this.initParallax();
        
        // Mark as ready
        this.markPageReady();
    }

    // Preloader with Ghibli effects
    async initPreloader() {
        return new Promise((resolve) => {
            window.addEventListener('load', () => {
                setTimeout(() => {
                    const preloader = document.getElementById('preloader');
                    if (preloader) {
                        preloader.style.opacity = '0';
                        preloader.style.visibility = 'hidden';
                        setTimeout(() => {
                            preloader.remove();
                            resolve();
                        }, 500);
                    }
                }, 800);
            });
        });
    }

    // Background effects with floating elements
    initBackgroundEffects() {
        const background = document.querySelector('.background-elements');
        if (!background) return;

        // Create floating stars
        for (let i = 0; i < 30; i++) {
            const star = document.createElement('div');
            star.className = 'star';
            star.style.cssText = `
                position: absolute;
                width: ${Math.random() * 4 + 2}px;
                height: ${Math.random() * 4 + 2}px;
                background: linear-gradient(135deg, #FF85C8, #E57BFF);
                border-radius: 50%;
                top: ${Math.random() * 100}%;
                left: ${Math.random() * 100}%;
                opacity: ${Math.random() * 0.5 + 0.3};
                animation: starTwinkle ${Math.random() * 3 + 2}s ease-in-out infinite;
                animation-delay: ${Math.random() * 3}s;
                filter: blur(0.5px);
            `;
            background.appendChild(star);
            
            // Interactive stars
            star.addEventListener('mouseover', () => {
                star.style.transform = 'scale(2)';
                star.style.opacity = '1';
            });
            
            star.addEventListener('mouseout', () => {
                star.style.transform = 'scale(1)';
                star.style.opacity = `${Math.random() * 0.5 + 0.3}`;
            });
        }

        // Add star twinkle animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes starTwinkle {
                0%, 100% {
                    opacity: 0.3;
                    transform: scale(1);
                }
                50% {
                    opacity: 1;
                    transform: scale(1.5);
                    box-shadow: 0 0 20px #FF85C8;
                }
            }
        `;
        document.head.appendChild(style);
    }

    // Typing effect for hero subtitle
    initTypingEffect() {
        const typingElement = document.getElementById('typing-text');
        if (!typingElement) return;

        const texts = [
            "Full Stack Developer",
            "IoT Specialist",
            "Machine Learning Enthusiast",
            "Creative Problem Solver"
        ];

        let textIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let speed = 100;

        const type = () => {
            const currentText = texts[textIndex];

            if (isDeleting) {
                typingElement.textContent = currentText.substring(0, charIndex - 1);
                charIndex--;
                speed = 50;
            } else {
                typingElement.textContent = currentText.substring(0, charIndex + 1);
                charIndex++;
                speed = 100;
            }

            if (!isDeleting && charIndex === currentText.length) {
                speed = 2000;
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                textIndex = (textIndex + 1) % texts.length;
                speed = 500;
            }

            setTimeout(type, speed);
        };

        // Start after delay
        setTimeout(type, 1500);
    }

    // Navigation and scroll effects
    initNavigation() {
        const navbar = document.querySelector('.navbar');
        const navLinks = document.querySelectorAll('.nav-link');

        if (!navbar) return;

        let lastScroll = 0;
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;

            // Navbar hide/show on scroll
            if (currentScroll > lastScroll && currentScroll > 100) {
                navbar.style.transform = 'translateY(-100%)';
            } else {
                navbar.style.transform = 'translateY(0)';
            }

            // Navbar background on scroll
            if (currentScroll > 50) {
                navbar.style.background = 'rgba(255, 255, 255, 0.98)';
                navbar.style.boxShadow = '0 4px 30px rgba(255, 182, 239, 0.1)';
            } else {
                navbar.style.background = 'rgba(255, 255, 255, 0.98)';
                navbar.style.boxShadow = 'none';
            }

            lastScroll = currentScroll;
            this.updateActiveNavLink(navLinks);
        });

        // Smooth scrolling for anchor links
        navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const targetId = link.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    const navbarHeight = navbar.offsetHeight;
                    const targetPosition = targetElement.offsetTop - navbarHeight + 20;

                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });

                    // Update active link
                    navLinks.forEach(l => l.classList.remove('active'));
                    link.classList.add('active');
                }
            });
        });
    }

    updateActiveNavLink(navLinks) {
        const sections = document.querySelectorAll('section[id]');
        const scrollPosition = window.scrollY + 100;

        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            const sectionId = section.getAttribute('id');

            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${sectionId}`) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }

    // Scroll animations
    initScrollAnimations() {
        const animatedElements = document.querySelectorAll('.card, .section-header, .stat-item, .skill-card, .project-card, .timeline-item');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                    observer.unobserve(entry.target);
                    
                    // Add sparkle effect
                    this.createSparkle(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        animatedElements.forEach(element => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(40px)';
            element.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
            observer.observe(element);
        });

        // Add animation class
        const style = document.createElement('style');
        style.textContent = `
            .animate-in {
                opacity: 1 !important;
                transform: translateY(0) !important;
            }
        `;
        document.head.appendChild(style);
    }

    // Skill progress bars animation
    initSkillProgress() {
        const progressBars = document.querySelectorAll('.skill-progress');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const bar = entry.target;
                    const targetWidth = bar.getAttribute('data-width') || '90%';
                    bar.style.width = '0%';
                    
                    setTimeout(() => {
                        bar.style.transition = 'width 1.5s cubic-bezier(0.34, 1.56, 0.64, 1)';
                        bar.style.width = targetWidth;
                        this.createProgressSparkle(bar);
                    }, 300);
                    
                    observer.unobserve(bar);
                }
            });
        }, { threshold: 0.3 });

        progressBars.forEach(bar => {
            const computedWidth = getComputedStyle(bar).width;
            bar.setAttribute('data-width', computedWidth);
            observer.observe(bar);
        });
    }

    // Contact form handling
    initContactForm() {
        const contactForm = document.getElementById('contactForm');
        if (!contactForm) return;

        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            if (!this.validateForm(contactForm)) return;

            const submitButton = contactForm.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;

            // Show loading state
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            submitButton.disabled = true;

            // Add sending animation
            this.createFormSparkle(contactForm);

            try {
                // Simulate API call
                await new Promise(resolve => setTimeout(resolve, 2000));

                // Show success
                this.showNotification('✨ Your message has been sent successfully! I will get back to you soon.', 'success');
                contactForm.reset();
                
                // Add success animation
                this.createSuccessSparkle(contactForm);
            } catch (error) {
                this.showNotification('⚠️ Something went wrong. Please try again.', 'error');
            } finally {
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
            }
        });

        // Form validation on blur
        const inputs = contactForm.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', () => {
                this.validateField(input);
            });
        });
    }

    validateForm(form) {
        const name = form.querySelector('input[type="text"]');
        const email = form.querySelector('input[type="email"]');
        const message = form.querySelector('textarea');
        let isValid = true;

        // Reset styles
        [name, email, message].forEach(input => {
            input.style.borderColor = '';
        });

        // Validate name
        if (name.value.trim() === '') {
            name.style.borderColor = '#FF6B6B';
            this.showNotification('Please enter your name.', 'error');
            isValid = false;
        }

        // Validate email
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email.value.trim())) {
            email.style.borderColor = '#FF6B6B';
            this.showNotification('Please enter a valid email address.', 'error');
            isValid = false;
        }

        // Validate message
        if (message.value.trim() === '') {
            message.style.borderColor = '#FF6B6B';
            this.showNotification('Please enter your message.', 'error');
            isValid = false;
        }

        return isValid;
    }

    validateField(input) {
        if (input.value.trim() === '') {
            input.style.borderColor = '#FF6B6B';
        } else {
            input.style.borderColor = '#E57BFF';
        }
    }

    // Interactive elements with Ghibli effects
    initInteractiveElements() {
        // Cards hover effect
        const cards = document.querySelectorAll('.card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                this.createHoverSparkle(card);
            });

            card.addEventListener('click', (e) => {
                if (e.target.tagName !== 'A' && e.target.tagName !== 'BUTTON') {
                    this.createClickSparkle(card);
                }
            });
        });

        // Buttons ripple effect
        const buttons = document.querySelectorAll('.btn');
        buttons.forEach(button => {
            button.addEventListener('click', (e) => {
                this.createRippleEffect(e, button);
            });
        });

        // Social icons hover
        const socialIcons = document.querySelectorAll('.social-icon, .social-link');
        socialIcons.forEach(icon => {
            icon.addEventListener('mouseenter', () => {
                this.createSocialSparkle(icon);
            });
        });
    }

    // Mobile menu functionality
    initMobileMenu() {
        const mobileToggle = document.querySelector('.mobile-toggle');
        const navMenu = document.querySelector('.nav-menu');

        if (!mobileToggle || !navMenu) return;

        mobileToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            mobileToggle.classList.toggle('active');
            
            const icon = mobileToggle.querySelector('i');
            if (icon) {
                icon.className = navMenu.classList.contains('active') ? 'fas fa-times' : 'fas fa-bars';
            }
            
            // Prevent body scroll when menu is open
            document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
        });

        // Close menu when clicking a link
        const navLinks = navMenu.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
                mobileToggle.classList.remove('active');
                document.body.style.overflow = '';
                
                const icon = mobileToggle.querySelector('i');
                if (icon) {
                    icon.className = 'fas fa-bars';
                }
            });
        });

        // Close menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.nav-content') && navMenu.classList.contains('active')) {
                navMenu.classList.remove('active');
                mobileToggle.classList.remove('active');
                document.body.style.overflow = '';
                
                const icon = mobileToggle.querySelector('i');
                if (icon) {
                    icon.className = 'fas fa-bars';
                }
            }
        });
    }

    // Parallax effect for background
    initParallax() {
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const clouds = document.querySelectorAll('.cloud');
            
            clouds.forEach((cloud, index) => {
                const speed = 0.3 + (index * 0.1);
                const yPos = -(scrolled * speed * 0.3);
                cloud.style.transform = `translateY(${yPos}px)`;
            });
        });
    }

    // Mark page as ready
    markPageReady() {
        document.addEventListener('pageLoaded', () => {
            document.body.classList.add('page-ready');
            
            // Add initial animations
            setTimeout(() => {
                document.querySelectorAll('.section-header').forEach(header => {
                    header.classList.add('animate-in');
                });
            }, 300);
        });
    }

    // ===========================================
    // GHIBLI EFFECTS CREATION METHODS
    // ===========================================

    createSparkle(element) {
        if (!element) return;

        const sparkle = document.createElement('div');
        const rect = element.getBoundingClientRect();
        
        sparkle.className = 'ghibli-sparkle';
        sparkle.style.cssText = `
            position: fixed;
            width: 20px;
            height: 20px;
            background: radial-gradient(circle, #FF85C8 0%, #E57BFF 50%, transparent 70%);
            border-radius: 50%;
            left: ${rect.left + rect.width / 2}px;
            top: ${rect.top + rect.height / 2}px;
            pointer-events: none;
            z-index: 9998;
            transform: translate(-50%, -50%) scale(0);
            animation: sparklePop 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        `;
        
        document.body.appendChild(sparkle);
        
        setTimeout(() => {
            if (sparkle.parentNode) {
                sparkle.remove();
            }
        }, 600);
    }

    createHoverSparkle(element) {
        this.createSparkle(element);
    }

    createClickSparkle(element) {
        for (let i = 0; i < 3; i++) {
            setTimeout(() => this.createSparkle(element), i * 150);
        }
    }

    createProgressSparkle(element) {
        setTimeout(() => this.createSparkle(element), 800);
    }

    createFormSparkle(element) {
        for (let i = 0; i < 5; i++) {
            setTimeout(() => this.createSparkle(element), i * 100);
        }
    }

    createSuccessSparkle(element) {
        for (let i = 0; i < 8; i++) {
            setTimeout(() => this.createSparkle(element), i * 80);
        }
    }

    createSocialSparkle(element) {
        this.createSparkle(element);
    }

    createRippleEffect(event, element) {
        const ripple = document.createElement('span');
        const rect = element.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;
        
        ripple.style.cssText = `
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.6) 0%, transparent 70%);
            transform: scale(0);
            animation: ripple 0.6s linear;
            width: ${size}px;
            height: ${size}px;
            top: ${y}px;
            left: ${x}px;
            pointer-events: none;
        `;
        
        element.appendChild(ripple);
        
        setTimeout(() => {
            if (ripple.parentNode) {
                ripple.remove();
            }
        }, 600);
    }

    // Notification system
    showNotification(message, type = 'success') {
        const existing = document.querySelector('.notification');
        if (existing) existing.remove();

        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            </div>
            <button class="notification-close">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        notification.style.cssText = `
            position: fixed;
            top: 24px;
            right: 24px;
            background: ${type === 'success' ? 
                'linear-gradient(135deg, #FF85C8, #E57BFF)' : 
                'linear-gradient(135deg, #FF6B6B, #FF8585)'
            };
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(255, 182, 239, 0.2);
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 12px;
            max-width: 400px;
            animation: slideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        `;

        const closeBtn = notification.querySelector('.notification-close');
        closeBtn.addEventListener('click', () => {
            notification.style.animation = 'slideOut 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards';
            setTimeout(() => notification.remove(), 400);
        });

        document.body.appendChild(notification);

        // Add animation styles
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(100%) translateY(-20px);
                    opacity: 0;
                }
                to {
                    transform: translateX(0) translateY(0);
                    opacity: 1;
                }
            }
            @keyframes slideOut {
                from {
                    transform: translateX(0) translateY(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%) translateY(-20px);
                    opacity: 0;
                }
            }
            @keyframes sparklePop {
                0% {
                    transform: translate(-50%, -50%) scale(0) rotate(0deg);
                    opacity: 1;
                }
                100% {
                    transform: translate(-50%, -50%) scale(1) rotate(180deg);
                    opacity: 0;
                }
            }
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.style.animation = 'slideOut 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards';
                setTimeout(() => notification.remove(), 400);
            }
        }, 5000);
    }
}

// Initialize application when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    const app = new PortfolioApp();
    
    // Add keyboard shortcuts
    document.addEventListener('keydown', (e) => {
        // Escape to close mobile menu
        if (e.key === 'Escape') {
            const navMenu = document.querySelector('.nav-menu');
            const mobileToggle = document.querySelector('.mobile-toggle');
            if (navMenu && navMenu.classList.contains('active')) {
                navMenu.classList.remove('active');
                mobileToggle.classList.remove('active');
                document.body.style.overflow = '';
                
                const icon = mobileToggle.querySelector('i');
                if (icon) {
                    icon.className = 'fas fa-bars';
                }
            }
        }
        
        // Space to scroll down (when not in input/textarea)
        if (e.key === ' ' && !e.target.matches('input, textarea')) {
            e.preventDefault();
            window.scrollBy({ top: window.innerHeight * 0.8, behavior: 'smooth' });
        }
    });
});