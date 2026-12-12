<?php include 'includes/header.php'; ?>

<main>

    <!-- HERO -->
    <section class="hero">
        <video class="hero-video" autoplay muted loop playsinline
               poster="assets/images/hero-poster.jpg">
            <source src="assets/videos/hero-video.mp4" type="video/mp4">
        </video>

        <div class="hero-overlay"></div>

        <div class="container hero-content reveal">
            <span class="eyebrow"><?= t('hero_label') ?></span>

            <h1><?= t('hero_title') ?></h1>

            <h2><?= t('hero_subtitle') ?></h2>

            <p><?= t('hero_description') ?></p>

            <div class="hero-actions">
                <a href="services.php" class="btn btn-gold">
                    <?= t('explore') ?> →
                </a>

                <a href="contact.php" class="btn btn-outline">
                    <?= t('consultation') ?>
                </a>
            </div>
        </div>

        <a href="#about" class="scroll-indicator">
            SCROLL TO EXPLORE ↓
        </a>
    </section>

    <!-- VALUE STRIP -->
    <section class="value-strip">
        <div class="container value-grid">
            <div>✧ <span>Innovation</span></div>
            <div>◎ <span>Strategy</span></div>
            <div>⌘ <span>Technology</span></div>
            <div>↗ <span>Growth</span></div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="section about-section" id="about">
        <div class="container two-column">

            <div class="about-visual reveal">
                <img src="assets/images/about-technology.jpg"
                     alt="Futuristic technology and innovation">
            </div>

            <div class="section-content reveal">
                <span class="eyebrow"><?= t('about_label') ?></span>

                <h2><?= t('about_title') ?></h2>

                <p><?= t('about_description') ?></p>

                <div class="mission-grid">
                    <div>
                        <h3>Our Mission</h3>
                        <p>Empowering businesses with intelligent digital solutions.</p>
                    </div>

                    <div>
                        <h3>Our Vision</h3>
                        <p>Building a future driven by technology and innovation.</p>
                    </div>
                </div>

                <a href="about.php" class="btn btn-outline">Discover Our Story →</a>
            </div>

        </div>
    </section>

    <!-- SERVICES -->
    <section class="section services-section" id="services">
        <div class="container">

            <div class="section-heading reveal">
                <span class="eyebrow"><?= t('services_label') ?></span>
                <h2><?= t('services_title') ?></h2>
            </div>

            <div class="service-grid">

                <?php
                $services = [
                    ['code' => '</>', 'title' => 'Software Development',
                     'desc' => 'Custom software and business applications.'],
                    ['code' => '⌘', 'title' => 'Web Development',
                     'desc' => 'High-performance websites and web applications.'],
                    ['code' => '✧', 'title' => 'AI & Machine Learning',
                     'desc' => 'Intelligent and data-driven solutions.'],
                    ['code' => '⚙', 'title' => 'Business Automation',
                     'desc' => 'Workflow automation and API integration.'],
                    ['code' => '↗', 'title' => 'Digital Marketing',
                     'desc' => 'Lead generation and digital growth strategies.'],
                    ['code' => '▥', 'title' => 'Data Analytics',
                     'desc' => 'Business intelligence and actionable insights.'],
                    ['code' => '◇', 'title' => 'Cybersecurity',
                     'desc' => 'Protecting digital systems and business assets.'],
                    ['code' => '✎', 'title' => 'Creative Branding',
                     'desc' => 'Graphic design and brand identity.']
                ];

                foreach ($services as $service):
                ?>

                <a href="services.php" class="service-card reveal">
                    <span class="service-icon">
                        <?= htmlspecialchars($service['code']) ?>
                    </span>

                    <h3><?= htmlspecialchars($service['title']) ?></h3>

                    <p><?= htmlspecialchars($service['desc']) ?></p>

                    <span class="card-arrow">Explore Service →</span>
                </a>

                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section class="section why-section">
        <div class="container two-column">
            <div class="section-content reveal">
                <span class="eyebrow"><?= t('why_label') ?></span>
                <h2><?= t('why_title') ?></h2>

                <p>
                    We combine technology, creativity and strategic thinking
                    to deliver solutions aligned with business goals.
                </p>

                <a href="about.php" class="btn btn-gold">Discover Our Advantage →</a>
            </div>

            <div class="benefit-grid">
                <?php
                $benefits = [
                    'Business-Focused Solutions',
                    'Customized Technology',
                    'Innovation-Led Execution',
                    'Integrated Services',
                    'Transparent Communication',
                    'Long-Term Support'
                ];

                foreach ($benefits as $benefit):
                ?>
                    <div class="benefit-card reveal">
                        <span>✧</span>
                        <h3><?= htmlspecialchars($benefit) ?></h3>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- INDUSTRIES -->
    <section class="section industries-section">
        <div class="container">
            <div class="section-heading reveal">
                <span class="eyebrow"><?= t('industries_label') ?></span>
                <h2><?= t('industries_title') ?></h2>
            </div>

            <div class="industry-grid">
                <?php
                $industries = [
                    'Education & EdTech',
                    'Healthcare',
                    'Finance',
                    'Manufacturing',
                    'Retail & E-commerce',
                    'Travel & Hospitality',
                    'Real Estate',
                    'Professional Services'
                ];

                foreach ($industries as $industry):
                ?>
                    <a href="industries.php" class="industry-card reveal">
                        <?= htmlspecialchars($industry) ?>
                        <span>→</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- PORTFOLIO -->
    <section class="section portfolio-section">
        <div class="container">
            <div class="section-heading reveal">
                <span class="eyebrow"><?= t('portfolio_label') ?></span>
                <h2><?= t('portfolio_title') ?></h2>
                <p>Showcasing selected work and digital solutions.</p>
            </div>

            <div class="portfolio-grid">
                <div class="portfolio-card reveal">
                    <img src="assets/images/project-1.jpg"
                         alt="Software development project">
                    <h3>Business Management Platform</h3>
                    <p>Software Development · Automation</p>
                </div>

                <div class="portfolio-card reveal">
                    <img src="assets/images/project-2.jpg"
                         alt="E-commerce website project">
                    <h3>E-commerce Solution</h3>
                    <p>Web Development · Integration</p>
                </div>

                <div class="portfolio-card reveal">
                    <img src="assets/images/project-3.jpg"
                         alt="Business analytics dashboard">
                    <h3>Data Analytics Dashboard</h3>
                    <p>Business Intelligence · Analytics</p>
                </div>
            </div>

            <a href="portfolio.php" class="btn btn-outline">View All Projects →</a>
        </div>
    </section>

    <!-- PROCESS -->
    <section class="section process-section">
        <div class="container">
            <div class="section-heading reveal">
                <span class="eyebrow"><?= t('process_label') ?></span>
                <h2><?= t('process_title') ?></h2>
            </div>

            <div class="process-grid">
                <?php
                $steps = [
                    'Discover',
                    'Strategize',
                    'Design',
                    'Develop',
                    'Launch',
                    'Grow'
                ];

                foreach ($steps as $index => $step):
                ?>
                    <div class="process-card reveal">
                        <span><?= $index + 1 ?></span>
                        <h3><?= $step ?></h3>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- GLOBAL COLLABORATION -->
    <section class="section global-section">
        <div class="container two-column">
            <div class="global-visual reveal">
                <img src="assets/images/global-network.jpg"
                     alt="Global digital collaboration network">
            </div>

            <div class="section-content reveal">
                <span class="eyebrow"><?= t('global_label') ?></span>
                <h2><?= t('global_title') ?></h2>

                <p>
                    We collaborate with businesses in India and across
                    international markets through flexible digital delivery.
                </p>

                <p>India-based delivery · International collaboration · Remote execution</p>
            </div>
        </div>
    </section>

    <!-- CONTACT CTA -->
    <section class="section contact-cta">
        <div class="container contact-inner reveal">
            <div>
                <span class="eyebrow"><?= t('contact_label') ?></span>
                <h2><?= t('contact_title') ?></h2>
                <p><?= t('contact_description') ?></p>
            </div>

            <a href="contact.php" class="btn btn-gold">
                Start Your Project →
            </a>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>