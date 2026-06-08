<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Portfolio | Zero Gravity</title>
        <meta name="description" content="A zero-gravity inspired web portfolio">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <!-- Global Stars -->
        <div class="global-particles">
            <!-- Background Stars (Normal, Smaller) -->
            @for($i = 0; $i < 40; $i++)
                <div class="star star-bg" style="
                    width: {{ rand(1, 3) }}px; 
                    height: {{ rand(1, 3) }}px; 
                    top: {{ rand(0, 100) }}%; 
                    left: {{ rand(0, 100) }}%; 
                    animation: floatY {{ rand(6, 12) }}s infinite alternate;
                    animation-delay: -{{ rand(0, 5) }}s;
                "></div>
            @endfor

            <!-- Foreground Stars (Blurry, Slightly Larger) -->
            @for($i = 0; $i < 15; $i++)
                <div class="star star-fg" style="
                    width: {{ rand(4, 7) }}px; 
                    height: {{ rand(4, 7) }}px; 
                    top: {{ rand(0, 100) }}%; 
                    left: {{ rand(0, 100) }}%; 
                    animation: floatY {{ rand(3, 7) }}s infinite alternate;
                    animation-delay: -{{ rand(0, 5) }}s;
                "></div>
            @endfor
        </div>

        <!-- Navbar -->
        <nav class="navbar" id="navbar">
            <div class="container nav-content">
                <a href="#" class="logo">Rei<span>N</span></a>
                <ul class="nav-links">
                    <li><a href="#hero">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#portfolio">Portfolio</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <a href="#contact" class="btn-primary">Hire Me</a>
            </div>
        </nav>

        <!-- Hero Section -->
        <section id="hero" class="hero">
            <div class="container hero-grid">
                <div class="hero-content hidden">
                    <h1><span class="text-gradient">Achmad Rehan</span> <br>Kaifa Zayn</h1>
                    <p>Graphic Designer, Motion Graphic Designer, and Video Editor specializing in immersive visual experiences.</p>
                    <a href="https://drive.google.com/file/d/1SRkxj-eKDmRfyQzJ-Gwk0iYUZLu-Hxco/view?usp=drive_link" class="btn-primary">View CV</a>
                </div>
               <div class="hero-visual hidden">
    <div class="orbit-circle"></div>
    <img src="{{ asset('images/profile.png') }}" alt="Foto Rehan" class="avatar-abstract" style="object-fit: cover;">
</div>

        </section>

        <!-- Marquee 1 -->
        <div class="marquee-wrapper accent">
            <div class="marquee-content">
                <span>REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; </span>
                <span>REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; </span>
            </div>
        </div>

        <!-- About Section -->
        <section id="about">
            <div class="container about-grid">
                <div class="camera-icon-container hidden float-medium">
                    <img src="{{ asset('images/pictures.png') }}" alt="About Me" class="gyro-image" style="width: 300px; height: 300px; object-fit: cover; border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.5), 0 0 20px var(--accent-orange-glow); border: 2px solid var(--glass-border); position: relative; z-index: 2;">
                    <!-- Particles -->
                    <div class="particle" style="width:10px; height:10px; top:10%; left:20%; animation: floatY 4s infinite;"></div>
                    <div class="particle" style="width:15px; height:15px; top:80%; left:80%; animation: floatX 5s infinite;"></div>
                    <div class="particle" style="width:8px; height:8px; top:30%; left:85%; animation: floatY 3s infinite;"></div>
                </div>
                <div class="about-content hidden">
                    <h2 class="section-title" style="text-align: left;">About <span class="text-accent">Me</span></h2>
                    <p style="color: var(--text-secondary); font-size: 1.1rem; margin-bottom: 20px;">
                        I build products that float seamlessly between form and function. With a background in motion design and front-end architecture, I ensure every interaction feels weightless and fluid.
                    </p>
                    <p style="color: var(--text-secondary); font-size: 1.1rem; margin-bottom: 30px;">
                        My approach to design is rooted in the belief that digital spaces should be dynamic, reacting to the user much like objects reacting in a micro-gravity environment.
                    </p>
                    <div style="display: flex; gap: 20px;">
                        <div class="glass" style="padding: 20px; text-align: center; flex: 1;">
                            <h3 class="text-accent" style="font-size: 2rem;">5+</h3>
                            <p style="font-size: 0.9rem;">Years Exp.</p>
                        </div>
                        <div class="glass" style="padding: 20px; text-align: center; flex: 1;">
                            <h3 class="text-accent" style="font-size: 2rem;">50+</h3>
                            <p style="font-size: 0.9rem;">Projects</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Marquee 2 -->
        <div class="marquee-wrapper">
            <div class="marquee-content" style="animation-direction: reverse;">
                <span>REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; </span>
                <span>REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; </span>
            </div>
        </div>

        <!-- Services Section -->
        <section id="services">
            <div class="container">
                <h2 class="section-title hidden">My <span class="text-accent">Services</span></h2>
                <div class="services-grid">
                    <div class="service-card glass hidden float-slow" style="animation-delay: 0s;">
                        <div class="service-icon">✦</div>
                        <h3>Graphic Design</h3>
                        <div class="service-detail">
                            <p>Creating stunning visual concepts, branding, and layouts that communicate ideas effectively.</p>
                            <ul class="pricelist">
                                <li><span>Basic Poster</span> <strong>$30</strong></li>
                                <li><span>Brand Identity</span> <strong>$150</strong></li>
                                <li><span>Full Package</span> <strong>$300</strong></li>
                            </ul>
                        </div>
                    </div>
                    <div class="service-card glass hidden float-slow" style="animation-delay: 1s;">
                        <div class="service-icon">⟡</div>
                        <h3>Motion Graphic</h3>
                        <div class="service-detail">
                            <p>Animating graphics and text to create engaging and dynamic visual narratives.</p>
                            <ul class="pricelist">
                                <li><span>Logo Animation</span> <strong>$50</strong></li>
                                <li><span>Promo Teaser</span> <strong>$200</strong></li>
                                <li><span>Explainer Video</span> <strong>$400</strong></li>
                            </ul>
                        </div>
                    </div>
                    <div class="service-card glass hidden float-slow" style="animation-delay: 2s;">
                        <div class="service-icon">✧</div>
                        <h3>Video Editing</h3>
                        <div class="service-detail">
                            <p>Assembling and cutting video footage, adding effects, and producing polished final cuts.</p>
                            <ul class="pricelist">
                                <li><span>Shorts / Reels</span> <strong>$25</strong></li>
                                <li><span>YouTube Vlog</span> <strong>$80</strong></li>
                                <li><span>Cinematic Cut</span> <strong>$250</strong></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Marquee 3 -->
        <div class="marquee-wrapper accent">
            <div class="marquee-content">
                <span>REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; </span>
                <span>REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; </span>
            </div>
        </div>

        <!-- Portfolio Section -->
        <section id="portfolio">
            <div class="container">
                <h2 class="section-title hidden">My <span class="text-accent">Portfolio</span></h2>
                <div class="projects-gallery">
                    <div class="project-card hidden float-slow" style="animation-delay: 0.2s;">
                        <img src="{{ asset('images/brand.png') }}" alt="Project" class="project-img" onerror="this.src='https://picsum.photos/seed/port1/800/600'">
                        <div class="project-overlay">
                            <span class="project-category">Graphic Design</span>
                            <h3 class="project-title text-gradient">Brand Identity</h3>
                        </div>
                    </div>
                    <div class="project-card hidden float-fast" style="animation-delay: 1.5s;">
                        <img src="{{ asset('images/portfolio2.jpeg') }}" alt="Project" class="project-img" onerror="this.src='https://picsum.photos/seed/port2/800/600'">
                        <div class="project-overlay">
                            <span class="project-category">Motion Graphic</span>
                            <h3 class="project-title text-gradient">Esport Assets</h3>
                        </div>
                    </div>
                    <div class="project-card hidden float-medium" style="animation-delay: 0.8s;">
                        <img src="{{ asset('images/film.jpeg') }}" alt="Project" class="project-img" onerror="this.src='https://picsum.photos/seed/port3/800/600'">
                        <div class="project-overlay">
                            <span class="project-category">Video Editing</span>
                            <h3 class="project-title text-gradient">Short Film</h3>
                        </div>
                    </div>
                    <div class="project-card hidden float-fast" style="animation-delay: 2.1s;">
                        <img src="{{ asset('images/banner.png') }}" alt="Project" class="project-img" onerror="this.src='https://picsum.photos/seed/port4/800/600'">
                        <div class="project-overlay">
                            <span class="project-category">Graphic Design</span>
                            <h3 class="project-title text-gradient">Event Banner</h3>
                        </div>
                    </div>
                    <div class="project-card hidden float-slow" style="animation-delay: 1.1s;">
                        <img src="{{ asset('images/videotron.jpeg') }}" alt="Project" class="project-img" onerror="this.src='https://picsum.photos/seed/port5/800/600'">
                        <div class="project-overlay">
                            <span class="project-category">Motion Graphic</span>
                            <h3 class="project-title text-gradient">Video Backdrop</h3>
                        </div>
                    </div>
                    <div class="project-card hidden float-medium" style="animation-delay: 0.4s;">
                        <img src="{{ asset('images/ads.jpeg') }}" alt="Project" class="project-img" onerror="this.src='https://picsum.photos/seed/port6/800/600'">
                        <div class="project-overlay">
                            <span class="project-category">Video Editing</span>
                            <h3 class="project-title text-gradient">Commercial Ad</h3>
                        </div>
                    </div>
                    <div class="project-card hidden float-slow" style="animation-delay: 1.8s;">
                        <img src="{{ asset('images/poster.png') }}" alt="Project" class="project-img" onerror="this.src='https://picsum.photos/seed/port7/800/600'">
                        <div class="project-overlay">
                            <span class="project-category">Graphic Design</span>
                            <h3 class="project-title text-gradient">Event Poster</h3>
                        </div>
                    </div>
                    <div class="project-card hidden float-medium" style="animation-delay: 0.9s;">
                        <img src="{{ asset('images/portfolio8.jpg') }}" alt="Project" class="project-img" onerror="this.src='https://picsum.photos/seed/port8/800/600'">
                        <div class="project-overlay">
                            <span class="project-category">Motion Graphic</span>
                            <h3 class="project-title text-gradient">Promo Reel</h3>
                        </div>
                    </div>
                    <div class="project-card hidden float-fast" style="animation-delay: 1.3s;">
                        <img src="{{ asset('images/portfolio9.jpg') }}" alt="Project" class="project-img" onerror="this.src='https://picsum.photos/seed/port9/800/600'">
                        <div class="project-overlay">
                            <span class="project-category">Video Editing</span>
                            <h3 class="project-title text-gradient">Music Video</h3>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Marquee 4 -->
        <div class="marquee-wrapper">
            <div class="marquee-content" style="animation-direction: reverse;">
                <span>REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; </span>
                <span>REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; REIN &nbsp;&nbsp;&nbsp;&nbsp; </span>
            </div>
        </div>

        <!-- Contact Section -->
        <section id="contact">
            <div class="container contact-container hidden">
                <h2 class="section-title">Get In <span class="text-accent">Touch</span></h2>
                <form class="contact-form glass">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" class="form-control" placeholder="John Doe" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" class="form-control" placeholder="john@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" class="form-control" placeholder="Let's build something out of this world..." required></textarea>
                    </div>
                    <button type="button" class="btn-primary" style="width: 100%;">Send Transmission</button>
                </form>
            </div>
        </section>

        <footer>
            <div class="container footer-content">
                <div class="social-links">
                    <a href="#" target="_blank">Instagram</a>
                    <a href="#" target="_blank">LinkedIn</a>
                    <a href="#" target="_blank">YouTube</a>
                </div>
                <p>&copy; 2026 Rein. All rights reserved.</p>
            </div>
        </footer>
    </body>
</html>
