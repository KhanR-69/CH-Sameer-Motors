<?php
$site_name = "CH Sameer Motors";
$tagline = "Your Trusted Auto Partner in Chakwal";
$phone1 = "03455467099";
$phone2 = "03170558897";
$owner1 = "Ch. Mehboob Ellahi";
$owner2 = "Ch. Sameer Ellahi";
$address = "Choa Chowk, Near Bandhan Marriage Hall, Sutwal, Chakwal";
$year = date("Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="CH Sameer Motors Chakwal - Premium vehicles, trusted service. Located at Choa Chowk, near Bandhan Marriage Hall, Sutwal, Chakwal." />
  <title><?= $site_name ?> | Chakwal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<!-- ===== NAVBAR ===== -->
<header class="navbar" id="navbar">
  <div class="container nav-inner">
    <a href="#home" class="logo">
      <span class="logo-icon">&#9670;</span>
      <div>
        <span class="logo-main">CH SAMEER MOTORS</span>
        <span class="logo-sub">CHAKWAL</span>
      </div>
    </a>
    <nav class="nav-links" id="navLinks">
      <a href="#home">Home</a>
      <a href="#about">About</a>
      <a href="#services">Services</a>
      <a href="#inventory">Inventory</a>
      <a href="#contact">Contact</a>
      <a href="#location">Location</a>
    </nav>
    <button class="hamburger" id="hamburger" aria-label="Toggle Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<!-- ===== HERO ===== -->
<section class="hero" id="home">
  <div class="hero-overlay"></div>
  <div class="hero-bg-pattern"></div>
  <div class="container hero-content">
    <p class="hero-eyebrow">&#9670; Welcome to</p>
    <h1 class="hero-title">CH SAMEER <span>MOTORS</span></h1>
    <p class="hero-sub">Premium Vehicles &bull; Trusted Dealers &bull; Chakwal</p>
    <div class="hero-cta">
      <a href="#inventory" class="btn btn-gold">View Inventory</a>
      <a href="#contact" class="btn btn-outline">Contact Us</a>
    </div>
    <div class="hero-stats">
      <div class="stat"><span class="stat-num">Unlimited</span><span class="stat-label">Happy Clients</span></div>
      <div class="stat-divider"></div>
      <div class="stat"><span class="stat-num">10+</span><span class="stat-label">Years Experience</span></div>
      <div class="stat-divider"></div>
      <div class="stat"><span class="stat-num">100%</span><span class="stat-label">Trusted Deals</span></div>
    </div>
  </div>
  <div class="scroll-indicator"><span></span></div>
</section>

<!-- ===== TICKER ===== -->
<div class="ticker">
  <div class="ticker-inner">
    <span>&#9670; Cars &nbsp;</span>
    <span>&#9670; SUVs &nbsp;</span>
    <span>&#9670; Vans &nbsp;</span>
    <span>&#9670; Commercial Vehicles &nbsp;</span>
    <span>&#9670; Best Prices in Chakwal &nbsp;</span>
    <span>&#9670; Financing Available &nbsp;</span>
    <span>&#9670; Cars &nbsp;</span>
    <span>&#9670; SUVs &nbsp;</span>
    <span>&#9670; Vans &nbsp;</span>
    <span>&#9670; Commercial Vehicles &nbsp;</span>
    <span>&#9670; Best Prices in Chakwal &nbsp;</span>
    <span>&#9670; Financing Available &nbsp;</span>
  </div>
</div>

<!-- ===== ABOUT ===== -->
<section class="about section" id="about">
  <div class="container about-grid">
    <div class="about-visual">
      <div class="about-badge">Est. Chakwal</div>
      <div class="about-card-main">
        <div class="car-icon-large">&#128664;</div>
        <p>Your Trusted<br/>Auto Partner</p>
      </div>
      <div class="about-card-accent">
        <span>&#9733;</span> Premium Quality Guaranteed
      </div>
    </div>
    <div class="about-text">
      <p class="section-eyebrow">&#9670; About Us</p>
      <h2 class="section-title">Driving Excellence<br/>Since Day One</h2>
      <p class="about-desc">
        CH Sameer Motors is Chakwal's premier automotive dealership, proudly serving the community with honesty, transparency, and passion. Under the leadership of <strong><?= $owner1 ?></strong> and <strong><?= $owner2 ?></strong>, we have built a reputation for quality vehicles and unmatched customer service.
      </p>
      <p class="about-desc">
        Located conveniently at <strong><?= $address ?></strong>, we make buying and selling vehicles a smooth and trustworthy experience for every customer.
      </p>
      <div class="owner-cards">
        <div class="owner-card">
          <div class="owner-avatar">ME</div>
          <div>
            <strong><?= $owner1 ?></strong>
            <span>Co-Proprietor</span>
          </div>
        </div>
        <div class="owner-card">
          <div class="owner-avatar">SE</div>
          <div>
            <strong><?= $owner2 ?></strong>
            <span>Co-Proprietor</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== SERVICES ===== -->
<section class="services section bg-dark" id="services">
  <div class="container">
    <div class="section-header">
      <p class="section-eyebrow light">&#9670; What We Offer</p>
      <h2 class="section-title light">Our Services</h2>
      <p class="section-sub light">Everything you need — under one roof in Chakwal</p>
    </div>
    <div class="services-grid">
      <div class="service-card">
        <div class="service-icon">&#128664;</div>
        <h3>Vehicle Sales</h3>
        <p>Wide range of cars, SUVs, and commercial vehicles at the best market prices in Chakwal.</p>
      </div>
      <div class="service-card">
        <div class="service-icon">&#128176;</div>
        <h3>Easy Financing</h3>
        <p>Flexible installment plans and financing options tailored to your budget and needs.</p>
      </div>
      <div class="service-card">
        <div class="service-icon">&#128295;</div>
        <h3>Trade-In</h3>
        <p>Get the best trade-in value for your existing vehicle and upgrade to a better one today.</p>
      </div>
      <div class="service-card">
        <div class="service-icon">&#128196;</div>
        <h3>Documentation</h3>
        <p>Complete paperwork assistance, transfer of ownership, and registration support.</p>
      </div>
      <div class="service-card">
        <div class="service-icon">&#128269;</div>
        <h3>Vehicle Inspection</h3>
        <p>Thorough inspection of all vehicles before sale to ensure your complete satisfaction.</p>
      </div>
      <div class="service-card">
        <div class="service-icon">&#129309;</div>
        <h3>After-Sale Support</h3>
        <p>We stay with you after the deal — guidance and support for all your post-sale needs.</p>
      </div>
    </div>
  </div>
</section>



<!-- ===== WHY US ===== -->
<section class="why section bg-gold">
  <div class="container">
    <div class="section-header">
      <p class="section-eyebrow dark">&#9670; Why Choose Us</p>
      <h2 class="section-title dark">Chakwal's Most Trusted<br/>Auto Dealer</h2>
    </div>
    <div class="why-grid">
      <div class="why-item"><span>&#10003;</span><p>100% Transparent Pricing</p></div>
      <div class="why-item"><span>&#10003;</span><p>Verified & Inspected Vehicles</p></div>
      <div class="why-item"><span>&#10003;</span><p>Hassle-Free Documentation</p></div>
      <div class="why-item"><span>&#10003;</span><p>Flexible Payment Options</p></div>
      <div class="why-item"><span>&#10003;</span><p>Experienced & Friendly Team</p></div>
      <div class="why-item"><span>&#10003;</span><p>Located in Heart of Chakwal</p></div>
    </div>
  </div>
</section>

<!-- ===== CONTACT ===== -->
<section class="contact section" id="contact">
  <div class="container contact-grid">
    <div class="contact-info">
      <p class="section-eyebrow">&#9670; Get In Touch</p>
      <h2 class="section-title">Visit or Call Us<br/>Today</h2>
      <div class="contact-items">
        <div class="contact-item">
          <div class="ci-icon">&#128222;</div>
          <div>
            <strong>Phone / WhatsApp</strong>
            <a href="tel:<?= $phone1 ?>"><?= $phone1 ?></a>
            <a href="tel:<?= $phone2 ?>"><?= $phone2 ?></a>
          </div>
        </div>
        <div class="contact-item">
          <div class="ci-icon">&#128205;</div>
          <div>
            <strong>Our Location</strong>
            <span><?= $address ?></span>
          </div>
        </div>
        <div class="contact-item">
          <div class="ci-icon">&#128336;</div>
          <div>
            <strong>Business Hours</strong>
            <span>Mon &ndash; Sat: 9:00 AM &ndash; 8:00 PM</span>
            <span>Sunday: 10:00 AM &ndash; 5:00 PM</span>
          </div>
        </div>
      </div>
      <div class="contact-wa">
        <a href="https://wa.me/92<?= substr($phone1,1) ?>" target="_blank" class="btn btn-whatsapp">&#128172; Chat on WhatsApp</a>
      </div>
    </div>
    <div class="contact-form-wrap">
      <h3>Send an Enquiry</h3>
      <form class="contact-form" action="contact.php" method="POST">
        <div class="form-group">
          <label>Your Name</label>
          <input type="text" name="name" placeholder="Enter your full name" required />
        </div>
        <div class="form-group">
          <label>Phone Number</label>
          <input type="tel" name="phone" placeholder="e.g. 03xx-xxxxxxx" required />
        </div>
        <div class="form-group">
          <label>Vehicle Interest</label>
          <input type="text" name="vehicle" placeholder="e.g. Toyota Corolla 2022" />
        </div>
        <div class="form-group">
          <label>Message</label>
          <textarea name="message" rows="4" placeholder="Tell us what you're looking for..."></textarea>
        </div>
        <button type="submit" class="btn btn-gold btn-full">Send Enquiry &rarr;</button>
      </form>
    </div>
  </div>
</section>

<!-- ===== MAP ===== -->
<section class="map-section" id="location">
  <div class="container">
    <div class="section-header">
      <p class="section-eyebrow">&#9670; Find Us</p>
      <h2 class="section-title">Our Location</h2>
      <p class="section-sub">Choa Chowk, Near Bandhan Marriage Hall, Sutwal, Chakwal</p>
    </div>
  </div>
  <div class="map-wrapper">
    <div class="map-overlay-card">
      <div class="map-card-icon">&#128205;</div>
      <div>
        <strong>CH Sameer Motors</strong>
        <span>Choa Chowk, Near Bandhan Marriage Hall,<br/>Sutwal, Chakwal, Punjab, Pakistan</span>
        <a href="https://maps.app.goo.gl/ijJUE6mU4VA5tZu2A" target="_blank" class="map-directions-btn">Get Directions &rarr;</a>
      </div>
    </div>
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3218.944929382492!2d72.87214837550997!3d32.90355227361102!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39205da6b3b6cc0b%3A0xc1c894964d9cfede!2sCH%20SAMEER%20MOTORS!5e1!3m2!1sen!2s!4v1777375710769!5m2!1sen!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
      width="100%"
      height="480"
      style="border:0; display:block; width:100%;"
      allowfullscreen=""
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade"
      title="CH Sameer Motors Location - Chakwal">
    </iframe>
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer">
  <div class="container footer-inner">
    <div class="footer-brand">
      <span class="logo-icon">&#9670;</span>
      <div>
        <span class="footer-logo-main">CH SAMEER MOTORS</span>
        <span class="footer-logo-sub">Chakwal &mdash; Pakistan</span>
      </div>
    </div>
    <div class="footer-links">
      <a href="#home">Home</a>
      <a href="#about">About</a>
      <a href="#services">Services</a>
      <a href="#inventory">Inventory</a>
      <a href="#contact">Contact</a>
    </div>
    <div class="footer-contact">
      <a href="tel:<?= $phone1 ?>"><?= $phone1 ?></a>
      <a href="tel:<?= $phone2 ?>"><?= $phone2 ?></a>
    </div>
  </div>
  <div class="footer-bottom">
    <p>&copy; <?= $year ?> <?= $site_name ?>. All Rights Reserved. | Chakwal, Punjab, Pakistan</p>
  </div>
</footer>

<script src="main.js"></script>
</body>
</html>