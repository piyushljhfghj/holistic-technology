<style>
  .premium-footer {
    background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
    color: #1e293b;
    padding: 72px 0 28px;
    width: 100%;
  }

  .footer-container {
    max-width: 1320px;
    margin: 0 auto;
    padding: 0 24px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 36px;
  }

  .footer-logo-section {
    max-width: 320px;
  }

  .footer-desc {
    font-size: 14px;
    color: #334155;
    line-height: 1.7;
    margin: 18px 0 24px;
  }

  .social-links {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
  }

  .social-btn {
    width: 40px;
    height: 40px;
    background-color: #ffffff;
    color: #0369a1;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    box-shadow: 0 4px 10px rgba(2, 132, 199, 0.08);
  }

  .footer-heading {
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 22px;
    font-size: 16px;
    text-transform: uppercase;
    letter-spacing: 1px;
    position: relative;
    padding-bottom: 8px;
  }

  .footer-heading::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 35px;
    height: 3px;
    background-color: #0284c7;
    border-radius: 2px;
  }

  .footer-links {
    list-style: none;
    margin: 0;
    padding: 0;
  }

  .footer-links li {
    margin-bottom: 13px;
  }

  .footer-link {
    text-decoration: none;
    color: #334155;
    font-size: 14.5px;
    font-weight: 500;
    display: inline-block;
    position: relative;
    transition: color 0.2s ease;
  }

  .footer-link::after {
    content: '';
    position: absolute;
    width: 100%;
    transform: scaleX(0);
    height: 2px;
    bottom: -2px;
    left: 0;
    background-color: #0284c7;
    transform-origin: bottom left;
    transition: transform 0.25s ease-out;
  }

  .footer-link:hover {
    color: #0284c7;
  }

  .footer-link:hover::after {
    transform: scaleX(1);
  }

  .contact-info {
    font-size: 14px;
    color: #334155;
    font-weight: 500;
  }

  .contact-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 12px;
    line-height: 1.6;
  }

  .contact-item i {
    color: #0284c7;
    width: 16px;
    flex-shrink: 0;
    margin-top: 4px;
  }

  .footer-divider {
    border: 0;
    border-top: 1px solid rgba(3, 105, 161, 0.14);
    margin: 44px auto 24px;
    width: min(1320px, calc(100% - 48px));
  }

  .footer-bottom {
    max-width: 1320px;
    margin: 0 auto;
    padding: 0 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    font-size: 13.5px;
    color: #475569;
    font-weight: 500;
  }

  .copyright-text span {
    color: #0369a1;
    font-weight: 700;
  }

  .footer-bottom-links {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
  }

  @media (max-width: 768px) {
    .premium-footer {
      padding-top: 56px;
    }

    .footer-bottom {
      flex-direction: column;
      text-align: center;
    }
  }
</style>

<footer class="premium-footer">
  <div class="footer-container">
    <div class="footer-logo-section">
      <a href="/index.php">
        <img src="/Image/logo.png" alt="Holistic Technology LLP" class="h-20 object-contain">
      </a>
      <p class="footer-desc">
        Holistic Technology LLP designs and builds industrial automation systems, robotics integration, special purpose machines, and turnkey manufacturing solutions.
      </p>
      <div class="social-links" aria-label="Social channels">
        <a href="https://www.instagram.com/htechllpcom/" target="_blank" rel="noopener noreferrer" class="social-btn" title="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="https://youtube.com/@holistictechnologyllp?si=bS2dHqupzgMoEIXK" target="_blank" rel="noopener noreferrer" class="social-btn" title="YouTube"><i class="fab fa-youtube"></i></a>
      </div>
    </div>

    <div>
      <h4 class="footer-heading">Company</h4>
      <ul class="footer-links">
        <li><a href="/index.php" class="footer-link">Home</a></li>
        <li><a href="/AboutUsPage/Aboutus.php" class="footer-link">About Us</a></li>
        <li><a href="/RoboticSolutionsPage/RoboticSolutionsFile.php" class="footer-link">Robotic Solutions</a></li>
        <li><a href="/index.php#products" class="footer-link">Products</a></li>
        <li><a href="/VideosSection/VideosSectionFile.php" class="footer-link">Videos</a></li>
        <li><a href="/ContactUsPage/ContactUsFiles.php" class="footer-link">Contact Us</a></li>
      </ul>
    </div>

    <div>
      <h4 class="footer-heading">Quick Links</h4>
      <ul class="footer-links">
        <li><a href="/index.php#belt-conveyor" class="footer-link">Belt Conveyor</a></li>
        <li><a href="/index.php#cooling-conveyor" class="footer-link">Cooling Conveyor</a></li>
        <li><a href="/index.php#vertical-conveyor" class="footer-link">Vertical Conveyor</a></li>
        <li><a href="/index.php#pneumatic-press-station" class="footer-link">Pneumatic Press Station</a></li>
        <li><a href="/index.php#assembly-line-conveyor" class="footer-link">Assembly Line Conveyor</a></li>
        <li><a href="/index.php#robotics-cnc-tending-machine" class="footer-link">Robotics CNC Tending Machine</a></li>
      </ul>
    </div>

    <div>
      <h4 class="footer-heading">Legal</h4>
      <ul class="footer-links">
        <li><a href="/privacy-policy.php" class="footer-link">Privacy Policy</a></li>
        <li><a href="/terms-conditions.php" class="footer-link">Terms & Conditions</a></li>
        <li><a href="/sitemap.php" class="footer-link">Sitemap</a></li>
      </ul>
    </div>

    <div>
      <h4 class="footer-heading">Contact Us</h4>
      <div class="contact-info">
        <div class="contact-item">
          <i class="fas fa-phone-alt"></i>
          <div>
            <a href="tel:+919661211199" class="footer-link">+91 96612 11199</a><br>
            <a href="tel:+917520201199" class="footer-link">+91 75202 01199</a>
          </div>
        </div>
        <div class="contact-item">
          <i class="fas fa-envelope"></i>
          <a href="mailto:info@htechllp.com" class="footer-link">info@htechllp.com</a>
        </div>
        <div class="contact-item">
          <i class="fas fa-location-dot"></i>
          <a href="https://www.google.com/maps/search/?api=1&query=Noida+Sector+10+C-79" target="_blank" rel="noopener noreferrer" class="footer-link">Noida, Sector 10, C-79</a>
        </div>
      </div>
    </div>
  </div>

  <hr class="footer-divider">

  <div class="footer-bottom">
    <div class="copyright-text">
      &copy; 2026 <span>Holistic Technology LLP</span>. All rights reserved.
    </div>
    <div class="footer-bottom-links">
      <a href="/privacy-policy.php" class="footer-link">Privacy Policy</a>
      <a href="/terms-conditions.php" class="footer-link">Terms & Conditions</a>
      <a href="/sitemap.php" class="footer-link">Sitemap</a>
    </div>
  </div>
</footer>
