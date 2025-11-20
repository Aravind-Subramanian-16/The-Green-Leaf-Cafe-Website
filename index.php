 <?php
// Load cafe data
$cafeInfo = json_decode(file_get_contents('data/cafe-info.json'), true);
$menuItems = json_decode(file_get_contents('data/menu-items.json'), true);
$ambienceImages = json_decode(file_get_contents('data/ambience-images.json'), true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($cafeInfo['name']); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container nav-container">
            <div class="logo"><?php echo htmlspecialchars($cafeInfo['name']); ?></div>
            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="#story">Our Story</a></li>
                <li><a href="#menu">Menu</a></li>
                <li><a href="#gallery">Gallery</a></li>
                <li><a href="#location">Visit Us</a></li>
                <li><a href="admin/" class="admin-link">Admin</a></li>
            </ul>
            <div class="mobile-menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1 class="hero-title">
                From crop to cup,<br>
                <span class="highlight"><?php echo htmlspecialchars($cafeInfo['name']); ?></span><br>
                has been the expert<br>
                name trusted by<br>
                food aficionados.
            </h1>
            <p class="hero-subtitle"><?php echo htmlspecialchars($cafeInfo['description']); ?></p>
            <a href="#menu" class="cta-button">Explore Our Menu</a>
        </div>
        <div class="hero-image">
            <div class="hero-overlay"></div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section id="story" class="story-section">
        <div class="container">
            <div class="story-content">
                <div class="story-text">
                    <h2 class="section-title">Our Story</h2>
                    <div class="story-narrative">
                        <p><?php echo nl2br(htmlspecialchars($cafeInfo['about'])); ?></p>
                        <p class="story-highlight">From planters to growers, <?php echo htmlspecialchars($cafeInfo['name']); ?> is powered by a passion for exceptional vegetarian cuisine.</p>
                    </div>
                </div>
                <div class="story-image">
                    <div class="story-img-placeholder">
                        <span>🌱</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="menu-section">
        <div class="container">
            <h2 class="section-title centered">Our Vegetarian Menu</h2>
            <p class="section-subtitle">All our dishes are 100% vegetarian, made with fresh, locally sourced ingredients</p>
            
            <?php
            // Group menu items by category
            $groupedMenu = [];
            foreach ($menuItems as $item) {
                $category = $item['category'];
                if (!isset($groupedMenu[$category])) {
                    $groupedMenu[$category] = [];
                }
                $groupedMenu[$category][] = $item;
            }
            ?>
            
            <div class="menu-categories">
                <?php foreach ($groupedMenu as $category => $items): ?>
                <div class="menu-category-section">
                    <h3 class="category-title"><?php echo htmlspecialchars($category); ?></h3>
                    <div class="menu-grid">
                        <?php foreach ($items as $item): ?>
                        <div class="menu-card">
                            <div class="menu-card-icon">🍃</div>
                            <h4 class="menu-item-name"><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p class="menu-item-description"><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="menu-item-price">$<?php echo htmlspecialchars($item['price']); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="gallery-section">
        <div class="container">
            <h2 class="section-title centered">Our Ambience</h2>
            <p class="section-subtitle">Experience our warm and welcoming atmosphere</p>
            
            <div class="gallery-grid">
                <?php if (empty($ambienceImages)): ?>
                    <div class="no-images-message">
                        <p>No images available yet.</p>
                        <a href="admin/" class="cta-button">Add Images</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($ambienceImages as $image): ?>
                        <?php if (file_exists('uploads/' . $image['filename'])): ?>
                        <div class="gallery-card">
                            <img src="uploads/<?php echo htmlspecialchars($image['filename']); ?>" alt="<?php echo htmlspecialchars($image['caption']); ?>">
                            <div class="gallery-overlay">
                                <p class="gallery-caption"><?php echo htmlspecialchars($image['caption']); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Location Section -->
    <section id="location" class="location-section">
        <div class="container">
            <h2 class="section-title centered">Visit Us</h2>
            <div class="location-content">
                <div class="location-card">
                    <h3>📍 Address</h3>
                    <p><?php echo htmlspecialchars($cafeInfo['address']); ?></p>
                    <p><?php echo htmlspecialchars($cafeInfo['city']); ?></p>
                </div>
                
                <div class="location-card">
                    <h3>📞 Contact</h3>
                    <p><?php echo htmlspecialchars($cafeInfo['phone']); ?></p>
                    <p><?php echo htmlspecialchars($cafeInfo['email']); ?></p>
                </div>
                
                <div class="location-card hours-card">
                    <h3>🕐 Opening Hours</h3>
                    <div class="hours-list">
                        <?php foreach ($cafeInfo['hours'] as $day => $hours): ?>
                        <div class="hours-row">
                            <span class="day"><?php echo ucfirst($day); ?></span>
                            <span class="time"><?php echo htmlspecialchars($hours); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <h3><?php echo htmlspecialchars($cafeInfo['name']); ?></h3>
                    <p><?php echo htmlspecialchars($cafeInfo['description']); ?></p>
                </div>
                <div class="footer-links">
                    <a href="#home">Home</a>
                    <a href="#story">Our Story</a>
                    <a href="#menu">Menu</a>
                    <a href="#gallery">Gallery</a>
                    <a href="#location">Visit Us</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($cafeInfo['name']); ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Mobile menu toggle
        const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
        const navMenu = document.querySelector('.nav-menu');
        
        mobileMenuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            mobileMenuToggle.classList.toggle('active');
        });

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>