@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">
                    <span class="badge-dot"></span>
                    <span>Available for opportunities</span>
                </div>
                
                <h1 class="hero-title">
                    Hi, I'm <span class="gradient-text">Melinda Nur Sahira</span>
                </h1>
                
                <div class="hero-subtitle" id="typing-text"></div>
                
                <p class="hero-description">
                    Final semester Computer Engineering student specializing in Full Stack Development, 
                    IoT Systems, and Machine Learning. Passionate about creating innovative solutions 
                    that bridge technology and exceptional user experiences.
                </p>
                
                <div class="hero-actions">
                    <a href="#contact" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Contact Me
                    </a>
                    <a href="#projects" class="btn btn-outline">
                        <i class="fas fa-code"></i> View Projects
                    </a>
                </div>
                
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">20+</div>
                        <div class="stat-label">Projects Completed</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">3.54</div>
                        <div class="stat-label">GPA Score</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">15+</div>
                        <div class="stat-label">Happy Clients</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">10+</div>
                        <div class="stat-label">Technologies</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
        <div class="container">
            <div class="section-header">
                <h2>About <span class="gradient-text">Me</span></h2>
                <p class="section-description">
                    Get to know more about my background, education, and journey in technology
                </p>
            </div>
            
            <div class="about-content">
                <div class="card">
                    <h3 class="mb-4">Education</h3>
                    <div class="education-item">
                        <div class="edu-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="edu-details">
                            <h4>Universitas Muhammadiyah Ponorogo</h4>
                            <p>Bachelor of Computer Engineering | 2022 - 2026</p>
                            <p class="gpa">GPA: 3.54/4.00 | Magna Cum Laude</p>
                        </div>
                    </div>
                    <div class="education-item">
                        <div class="edu-icon">
                            <i class="fas fa-school"></i>
                        </div>
                        <div class="edu-details">
                            <h4>SMAN 1 Slahung</h4>
                            <p>Mathematics and Natural Sciences | 2019 - 2022</p>
                            <p>Graduated with Honors</p>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <h3 class="mb-4">Personal Information</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Full Name</span>
                            <span class="info-value">Melinda Nur Sahira</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Location</span>
                            <span class="info-value">Ponorogo, East Java, Indonesia</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email</span>
                            <span class="info-value">melindanursahira13@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Phone</span>
                            <span class="info-value">+62 831-1447-2024</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Languages</span>
                            <span class="info-value">Indonesian, English</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Interests</span>
                            <span class="info-value">Technology, Design, IoT, AI</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="section">
        <div class="container">
            <div class="section-header">
                <h2>My <span class="gradient-text">Skills</span></h2>
                <p class="section-description">
                    Technologies and tools I work with to bring innovative ideas to life
                </p>
            </div>
            
            <div class="skills-grid">
                <div class="skill-card card">
                    <div class="skill-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h4>Web Development</h4>
                    <div class="skill-bar-container">
                        <div class="skill-bar">
                            <div class="skill-progress" style="width: 90%"></div>
                        </div>
                        <span class="skill-percent">90%</span>
                    </div>
                    <p class="text-subtle mt-2">Laravel, PHP, MySQL, JavaScript, Vue.js</p>
                </div>
                
                <div class="skill-card card">
                    <div class="skill-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h4>Mobile Development</h4>
                    <div class="skill-bar-container">
                        <div class="skill-bar">
                            <div class="skill-progress" style="width: 80%"></div>
                        </div>
                        <span class="skill-percent">80%</span>
                    </div>
                    <p class="text-subtle mt-2">Android, Java, Kotlin, React Native</p>
                </div>
                
                <div class="skill-card card">
                    <div class="skill-icon">
                        <i class="fas fa-microchip"></i>
                    </div>
                    <h4>IoT Systems</h4>
                    <div class="skill-bar-container">
                        <div class="skill-bar">
                            <div class="skill-progress" style="width: 85%"></div>
                        </div>
                        <span class="skill-percent">85%</span>
                    </div>
                    <p class="text-subtle mt-2">Arduino, Raspberry Pi, Sensors, MQTT</p>
                </div>
                
                <div class="skill-card card">
                    <div class="skill-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h4>Machine Learning</h4>
                    <div class="skill-bar-container">
                        <div class="skill-bar">
                            <div class="skill-progress" style="width: 75%"></div>
                        </div>
                        <span class="skill-percent">75%</span>
                    </div>
                    <p class="text-subtle mt-2">Python, TensorFlow, OpenCV, Scikit-learn</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="section">
        <div class="container">
            <div class="section-header">
                <h2>My <span class="gradient-text">Projects</span></h2>
                <p class="section-description">
                    Selected projects that showcase my skills and creativity
                </p>
            </div>
            
            <div class="projects-grid">
                <div class="project-card card">
                    <div class="project-image"></div>
                    <div class="project-content">
                        <span class="project-category">Web & IoT</span>
                        <h3>Hospital Monitoring System</h3>
                        <p>Real-time IoT monitoring platform for hospital rooms with temperature control and patient tracking using Laravel and Arduino.</p>
                        <div class="project-tech">
                            <span>Laravel</span>
                            <span>PHP</span>
                            <span>MySQL</span>
                            <span>IoT</span>
                            <span>JavaScript</span>
                        </div>
                    </div>
                </div>
                
                <div class="project-card card">
                    <div class="project-image"></div>
                    <div class="project-content">
                        <span class="project-category">AI/ML</span>
                        <h3>Melon Disease Classifier</h3>
                        <p>Deep learning system for classifying melon leaf diseases using computer vision and TensorFlow with 95% accuracy rate.</p>
                        <div class="project-tech">
                            <span>Python</span>
                            <span>TensorFlow</span>
                            <span>OpenCV</span>
                            <span>Flask</span>
                        </div>
                    </div>
                </div>
                
                <div class="project-card card">
                    <div class="project-image"></div>
                    <div class="project-content">
                        <span class="project-category">Mobile</span>
                        <h3>EduKids Learning App</h3>
                        <p>Interactive educational mobile application for children with gamified learning content and progress tracking features.</p>
                        <div class="project-tech">
                            <span>Android</span>
                            <span>Java</span>
                            <span>Firebase</span>
                            <span>UI/UX</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Experience Section -->
    <section id="experience" class="section">
        <div class="container">
            <div class="section-header">
                <h2>My <span class="gradient-text">Experience</span></h2>
                <p class="section-description">
                    Professional journey and achievements throughout my career
                </p>
            </div>
            
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content card">
                        <div class="timeline-date">October 2025 - January 2026</div>
                        <h3>IT Web Developer</h3>
                        <h4>Rumah Sakit Paru Manguharjo Madiun</h4>
                        <p>Developed and maintained hospital monitoring system with IoT integration. Created real-time dashboards for patient tracking and room management. Improved system efficiency by 40% through optimization.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content card">
                        <div class="timeline-date">2023 - Present</div>
                        <h3>Full Stack Developer</h3>
                        <h4>Freelance Projects</h4>
                        <p>Created various web and mobile applications for clients across different industries. Focused on user experience, performance optimization, and scalable architecture. Delivered 15+ successful projects.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content card">
                        <div class="timeline-date">2023 - 2025</div>
                        <h3>Organization Division Head</h3>
                        <h4>Informatics Student Association</h4>
                        <p>Managed organization administration, finances, and event planning. Organized major IT workshops and seminars with 500+ participants. Improved organizational efficiency by 30%.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section">
        <div class="container">
            <div class="section-header">
                <h2>Get In <span class="gradient-text">Touch</span></h2>
                <p class="section-description">
                    Let's collaborate and create something amazing together
                </p>
            </div>
            
            <div class="contact-content">
                <div class="card">
                    <h3 class="mb-4">Contact Information</h3>
                    <div class="contact-details">
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <div class="contact-label">Email</div>
                                <div class="contact-value">melindanursahira13@gmail.com</div>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <div class="contact-label">Phone</div>
                                <div class="contact-value">+62 831-1447-2024</div>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <div class="contact-label">Location</div>
                                <div class="contact-value">Ponorogo, East Java, Indonesia</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="social-contact mt-5">
                        <h4 class="mb-3">Follow Me</h4>
                        <div class="social-icons">
                            <a href="https://github.com/melindanurss" target="_blank" class="social-icon" aria-label="GitHub Profile">
                                <i class="fab fa-github"></i>
                            </a>
                            <a href="https://www.linkedin.com/in/mnsahira" target="_blank" class="social-icon" aria-label="LinkedIn Profile">
                                <i class="fab fa-linkedin"></i>
                            </a>
                            <a href="https://www.instagram.com/mnsahira" target="_blank" class="social-icon" aria-label="Instagram Profile">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://x.com/szasahira" target="_blank" class="social-icon" aria-label="Twitter Profile">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <h3 class="mb-4">Send Message</h3>
                    <form id="contactForm">
                        <div class="form-group">
                            <input type="text" placeholder="Your Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" placeholder="Your Email" required>
                        </div>
                        <div class="form-group">
                            <textarea placeholder="Your Message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    // Additional page-specific JavaScript can be added here
    document.addEventListener('pageLoaded', function() {
        console.log('Portfolio page fully loaded and ready!');
        
        // Add any page-specific initialization here
        const stats = document.querySelectorAll('.stat-number');
        stats.forEach(stat => {
            const finalNumber = stat.textContent;
            stat.textContent = '0';
            
            let count = 0;
            const increment = finalNumber.includes('+') ? 
                parseInt(finalNumber) / 50 : 
                parseFloat(finalNumber) / 50;
            
            const timer = setInterval(() => {
                count += increment;
                if (count >= parseFloat(finalNumber)) {
                    stat.textContent = finalNumber;
                    clearInterval(timer);
                } else {
                    stat.textContent = finalNumber.includes('+') ? 
                        Math.floor(count) + '+' : 
                        count.toFixed(2);
                }
            }, 30);
        });
    });
</script>
@endsection