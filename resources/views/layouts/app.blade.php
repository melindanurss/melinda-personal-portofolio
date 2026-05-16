<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Melinda Nur Sahira - Full Stack Developer & IoT Specialist Portfolio">
    <meta name="keywords" content="web developer, IoT, machine learning, portfolio, Indonesia">
    <meta name="author" content="Melinda Nur Sahira">
    
    <title>Melinda Nur Sahira | Full Stack Developer & IoT Specialist</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22 fill=%22%23FF85C8%22>💻</text></svg>">
    
    <style>
        /* Preloader Styles */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #FFFFFF 0%, #FFFAFD 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }
        
        .preloader-content {
            text-align: center;
        }
        
        .preloader-logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #FF85C8, #E57BFF, #9D4EFF);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
            font-weight: bold;
            margin: 0 auto 20px;
            animation: logoFloat 2s ease-in-out infinite;
        }
        
        @keyframes logoFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(5deg); }
        }
        
        .preloader-text {
            color: #E57BFF;
            font-size: 1.125rem;
            font-weight: 600;
            letter-spacing: 1px;
            font-family: 'Poppins', sans-serif;
        }
        
        /* Selection Color */
        ::selection {
            background: rgba(255, 133, 200, 0.3);
            color: #4A3C5D;
        }
        
        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div id="preloader">
        <div class="preloader-content">
            <div class="preloader-logo">M</div>
            <div class="preloader-text">Loading Portfolio...</div>
        </div>
    </div>

    <!-- Background Elements -->
    <div class="background-elements">
        <div class="cloud cloud-1"></div>
        <div class="cloud cloud-2"></div>
        <div class="cloud cloud-3"></div>
        <!-- Sparkles will be added by JavaScript -->
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-content">
                <!-- Logo -->
                <a href="/" class="logo">
                    <div class="logo-icon">M</div>
                    <span class="logo-text">Melinda<span class="highlight">Sahira</span></span>
                </a>

                <!-- Menu -->
                <div class="nav-menu">
                    <a href="#home" class="nav-link active">
                        <i class="fas fa-home"></i> Home
                    </a>
                    <a href="#about" class="nav-link">
                        <i class="fas fa-user"></i> About
                    </a>
                    <a href="#skills" class="nav-link">
                        <i class="fas fa-code"></i> Skills
                    </a>
                    <a href="#projects" class="nav-link">
                        <i class="fas fa-project-diagram"></i> Projects
                    </a>
                    <a href="#experience" class="nav-link">
                        <i class="fas fa-briefcase"></i> Experience
                    </a>
                    <a href="#contact" class="nav-link">
                        <i class="fas fa-envelope"></i> Contact
                    </a>
                </div>

                <!-- Actions -->
                <div class="nav-actions">
                    <a href="{{ route('download.cv') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-download"></i> Download CV
                    </a>
                    <button class="mobile-toggle" aria-label="Toggle navigation">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <a href="/" class="logo">
                        <div class="logo-icon">M</div>
                        <span class="logo-text">Melinda<span class="highlight">Sahira</span></span>
                    </a>
                    <p class="footer-description">
                        Full Stack Developer & IoT Specialist passionate about creating 
                        innovative digital solutions with elegant design and user experience.
                    </p>
                    <div class="social-links">
                        <a href="https://github.com/melindanurss" target="_blank" class="social-link" aria-label="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/mnsahira" target="_blank" class="social-link" aria-label="LinkedIn">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="https://www.instagram.com/mnsahira" target="_blank" class="social-link" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://x.com/szasahira" target="_blank" class="social-link" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="mailto:melindanursahira13@gmail.com" class="social-link" aria-label="Email">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul class="footer-menu">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#skills">Skills</a></li>
                        <li><a href="#projects">Projects</a></li>
                        <li><a href="#experience">Experience</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Ponorogo, East Java, Indonesia</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>melindanursahira13@gmail.com</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>+62 831-1447-2024</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 Melinda Nur Sahira. All rights reserved. | Designed with <i class="fas fa-heart" style="color: #FF85C8;"></i></p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="{{ asset('js/app.js') }}"></script>
    
    <!-- Preloader Script -->
    <script>
        // Hide preloader when page is loaded
        window.addEventListener('load', function() {
            setTimeout(() => {
                const preloader = document.getElementById('preloader');
                if (preloader) {
                    preloader.style.opacity = '0';
                    preloader.style.visibility = 'hidden';
                    
                    // Dispatch custom event for animations
                    setTimeout(() => {
                        document.dispatchEvent(new Event('pageLoaded'));
                    }, 500);
                }
            }, 800);
        });
    </script>
    
    @yield('scripts')
</body>
</html>