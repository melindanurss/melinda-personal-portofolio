<nav class="navbar">
    <div class="container">
        <div class="nav-content">
            <!-- Logo -->
            <a href="/" class="logo">
                <div class="logo-icon">M</div>
                <span class="logo-text">Melinda<span class="highlight">Sahira</span></span>
            </a>

            <!-- Desktop Menu -->
            <div class="nav-menu">
                <a href="#home" class="nav-link active">
                    <span class="nav-text">Home</span>
                </a>
                <a href="#about" class="nav-link">
                    <span class="nav-text">About</span>
                </a>
                <a href="#skills" class="nav-link">
                    <span class="nav-text">Skills</span>
                </a>
                <a href="#projects" class="nav-link">
                    <span class="nav-text">Projects</span>
                </a>
                <a href="#experience" class="nav-link">
                    <span class="nav-text">Experience</span>
                </a>
                <a href="#contact" class="nav-link">
                    <span class="nav-text">Contact</span>
                </a>
            </div>

            <!-- Actions -->
            <div class="nav-actions">
                <a href="{{ route('download.cv') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-download"></i>
                    <span>Download CV</span>
                </a>
                <button class="mobile-toggle" aria-label="Toggle navigation">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </div>
</nav>