// Shared navigation and footer components with enhanced smooth animations
document.addEventListener("DOMContentLoaded", function () {
  // Add Ion Icons script tags
  const ioniconsESM = document.createElement("script");
  ioniconsESM.type = "module";
  ioniconsESM.src =
    "https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js";
  document.head.appendChild(ioniconsESM);

  const ioniconsNoModule = document.createElement("script");
  ioniconsNoModule.setAttribute("nomodule", "");
  ioniconsNoModule.src =
    "https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js";
  document.head.appendChild(ioniconsNoModule);

  // Create and insert navigation
  const nav = document.createElement("nav");
  nav.innerHTML = `
    <div class="nav-logo-container">
    <img src="assets/logo.webp" alt="Logo" class="nav-logo" />  
      <p class="nav-brand-text">SKYLAB BISTRO</p>
    </div>
    <ul class="nav-links">
      <li data-page="index.html" style="--i:#03733f;--j:#0c996f">
        <span class="nav-icon"><ion-icon name="home-outline"></ion-icon></span>
        <span class="nav-title">Home</span>
      </li>
      <li data-page="about.html" style="--i:#0c996f;--j:#f28f16">
        <span class="nav-icon"><ion-icon name="people-outline"></ion-icon></span>
        <span class="nav-title">About Us</span>
      </li>
      <li data-page="contacts.html" style="--i:#f28f16;--j:#03733f">
        <span class="nav-icon"><ion-icon name="call-outline"></ion-icon></span>
        <span class="nav-title">Contacts</span>
      </li>
      <li data-page="products.html" style="--i:#03733f;--j:#d2d9d8">
        <span class="nav-icon"><ion-icon name="restaurant-outline"></ion-icon></span>
        <span class="nav-title">Menus</span>
      </li>
      <li class="login-container">
        <button class="LoginBtn">LOGIN</button>
        <button class="RegisterBtn">REGISTER</button>
      </li>
    </ul>
  `;

  // Insert navigation at the beginning of body
  document.body.insertBefore(nav, document.body.firstChild);

  // Create and insert footer
  const footer = document.createElement("footer");
  footer.innerHTML = `
    <div class="footer-content">
      <div class="footer-main">
        <div class="footer-section">
          <div class="footer-logo">
            <img src="assets/logo.webp" alt="SKYLAB BISTRO Logo" class="footer-logo-img">
            <h3 class="footer-brand-name">SKYLAB BISTRO</h3>
          </div>
          <p class="footer-description">
            Where innovation meets hospitality, creating unforgettable dining experiences through cutting-edge technology.
          </p>
        </div>
        
        <div class="footer-section">
          <h4 class="footer-heading">Quick Links</h4>
          <ul class="footer-links">
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="products.html">Menu</a></li>
            <li><a href="contacts.html">Contact</a></li>
          </ul>
        </div>
        
        <div class="footer-section">
          <h4 class="footer-heading">Services</h4>
          <ul class="footer-links">
            <li><a href="sections/reservations.php">Online Reservations</a></li>
            <li><a href="products.html">Food Delivery</a></li>
            <li><a href="sections/orders.php">Order Management</a></li>
            <li><a href="contacts.html">Customer Support</a></li>
          </ul>
        </div>
        
        <div class="footer-section">
          <h4 class="footer-heading">Contact Info</h4>
          <div class="footer-contact">
            <div class="contact-item">
              <ion-icon name="location-outline" class="contact-icon"></ion-icon>
              <span>Dumaguete City, Negros Oriental</span>
            </div>
            <div class="contact-item">
              <ion-icon name="time-outline" class="contact-icon"></ion-icon>
              <span>Open Daily: 8AM - 10PM</span>
            </div>
            <div class="contact-item">
              <ion-icon name="mail-outline" class="contact-icon"></ion-icon>
              <span>skylabbistro25@gmail.com</span>
            </div>
          </div>
        </div>
      </div>
      
      <div class="footer-bottom">
        <div class="footer-bottom-content">
          <p class="copyright">
            &copy; 2025 COSCA Restaurant Reservation And Billing System. All Rights Reserved.
          </p>
          <div class="footer-social">
            <a href="#" class="social-link" aria-label="Facebook">
              <ion-icon name="logo-facebook"></ion-icon>
            </a>
            <a href="#" class="social-link" aria-label="Instagram">
              <ion-icon name="logo-instagram"></ion-icon>
            </a>
            <a href="#" class="social-link" aria-label="LinkedIn">
              <ion-icon name="logo-linkedin"></ion-icon>
            </a>
          </div>
        </div>
      </div>
    </div>
  `;

  // Insert footer at the end of body
  document.body.appendChild(footer);

  // Add page transition overlay
  const pageTransitionOverlay = document.createElement("div");
  pageTransitionOverlay.className = "page-transition-overlay";
  pageTransitionOverlay.innerHTML = `
    <div class="transition-content">
      <div class="transition-spinner"></div>
      <div class="transition-text">Loading...</div>
    </div>
  `;
  document.body.appendChild(pageTransitionOverlay);

  // Add shared styles
  const style = document.createElement("style");
  style.innerHTML = `
    :root {
      --font-xs: 0.75rem;
      --font-sm: 0.875rem;
      --font-base: 1rem;
      --font-lg: 1.25rem;
      --font-xl: 1.5rem;
    }
     ::-webkit-scrollbar {
        width: 8px;
        z-index: 0;
      }
      ::-webkit-scrollbar-track {
        background: #03733f;
        border-radius: 4px;
      }
      ::-webkit-scrollbar-thumb {
        background: #e1e3e3;
        border-radius: 4px;
        transition: background 0.2s ease;
      }
      ::-webkit-scrollbar-thumb:hover {
        background: #f28f16;
      }
      ::-webkit-scrollbar-thumb:active {
        background: #012f1a;
      }
    body {
      font-family: "Poppins", sans-serif;
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      background-color:rgb(255, 255, 255);
      // background-image: linear-gradient(rgba(3, 115, 63, 0.85), rgba(12, 153, 111, 0.85)), url('assets/images/building.jpg');
      // background-size: cover;
      // background-position: center;
      // background-repeat: no-repeat;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    
    h1, p {
      color: rgb(242, 250, 246);
    }
    
    nav {
      background-color: #03733f;
      color: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(236, 228, 228, 0.87);
      transition: filter 0.3s ease;
      font-size: var(--font-base);
    }

    /* Footer Styles */
    footer {
      background: linear-gradient(135deg, #035931, #03733f);
      color: white;
      margin-top: auto;
      font-family: "Poppins", sans-serif;
    }

    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .footer-main {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 40px;
      padding: 60px 0 40px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-section {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .footer-logo {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 10px;
    }

    .footer-logo-img {
      width: 40px;
      height: 40px;
      object-fit: contain;
      border-radius: 8px;
    }

    .footer-brand-name {
      font-size: 1.5rem;
      font-weight: 700;
      color: #f28f16;
      margin: 0;
    }

    .footer-description {
      color: rgba(255, 255, 255, 0.8);
      line-height: 1.6;
      font-size: 0.95rem;
      margin: 0;
    }

    .footer-heading {
      font-size: 1.1rem;
      font-weight: 600;
      color: #f28f16;
      margin: 0 0 15px 0;
      position: relative;
    }

    .footer-heading::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 30px;
      height: 2px;
      background: #f28f16;
      border-radius: 1px;
    }

    .footer-links {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .footer-links li a {
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      transition: all 0.3s ease;
      font-size: 0.95rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .footer-links li a:hover {
      color: #f28f16;
      transform: translateX(5px);
    }

    .footer-links li a::before {
      content: '→';
      color: #f28f16;
      font-weight: bold;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .footer-links li a:hover::before {
      opacity: 1;
    }

    .footer-contact {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .contact-item {
      display: flex;
      align-items: center;
      gap: 12px;
      color: rgba(255, 255, 255, 0.8);
      font-size: 0.95rem;
    }

    .contact-icon {
      color: #f28f16;
      font-size: 1.2rem;
      min-width: 20px;
    }

    .footer-bottom {
      padding: 30px 0;
    }

    .footer-bottom-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 20px;
    }

    .copyright {
      color: rgba(255, 255, 255, 0.7);
      font-size: 0.9rem;
      margin: 0;
    }

    .footer-social {
      display: flex;
      gap: 15px;
    }

    .social-link {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      color: white;
      text-decoration: none;
      transition: all 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .social-link:hover {
      background: #f28f16;
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(242, 143, 22, 0.3);
    }

    .social-link ion-icon {
      font-size: 1.2rem;
    }

    /* Responsive Footer */
    @media (max-width: 768px) {
      .footer-main {
        grid-template-columns: 1fr;
        gap: 30px;
        padding: 40px 0 30px;
      }

      .footer-bottom-content {
        flex-direction: column;
        text-align: center;
      }

      .footer-social {
        justify-content: center;
      }
    }

    @media (max-width: 480px) {
      .footer-content {
        padding: 0 15px;
      }

      .footer-main {
        padding: 30px 0 20px;
      }

      .footer-bottom {
        padding: 20px 0;
      }
    }

    .nav-logo-container {
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      padding: 8px;
      border-radius: 25px;
      position: relative;
      overflow: hidden;
    }

    .nav-logo-container::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(45deg, rgba(12, 153, 111, 0.1), rgba(242, 143, 22, 0.1));
      opacity: 0;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      border-radius: 25px;
    }

    .nav-logo-container:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(255, 255, 255, 0.15);
    }

    .nav-logo-container:hover::before {
      opacity: 1;
    }

    .nav-logo-container:active {
      transform: translateY(-1px);
    }

    .nav-logo {
      height: 50px;
      width: 50px;
      border-radius: 50%;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      z-index: 1;
    }

    .nav-logo-container:hover .nav-logo {
      transform: scale(1.1) rotate(5deg);
      box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
    }

    .nav-brand-text {
      font-size: var(--font-lg);
      font-weight: 600;
      color: white;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      z-index: 1;
    }

    .nav-logo-container:hover .nav-brand-text {
      color: #f2faf6;
      text-shadow: 0 2px 8px rgba(255, 255, 255, 0.3);
    }

    .nav-links {
      list-style-type: none;
      margin: 0;
      padding: 0;
      display: flex;
      gap: 15px;
      align-items: center;
    }

    .nav-links li {
      position: relative;
      width: 50px;
      height: 50px;
      background: white;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      border-radius: 50px;
      cursor: pointer;
      display: flex;
      justify-content: center;
      align-items: center;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      overflow: hidden;
      border: 2px solid transparent;
      font-size: var(--font-base);
    }

    .nav-links li:not(.login-container)::before {
      content: "";
      position: absolute;
      inset: 2px;
      border-radius: 48px;
      background: linear-gradient(45deg, var(--i), var(--j));
      opacity: 0;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      z-index: 1;
    }

    .nav-links li:not(.login-container)::after {
      content: "";
      position: absolute;
      top: 10px;
      left: 2px;
      right: 2px;
      height: calc(100% - 4px);
      border-radius: 48px;
      background: linear-gradient(45deg, var(--i), var(--j));
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      filter: blur(15px);
      z-index: -1;
      opacity: 0;
    }

    .nav-links li:not(.login-container):hover {
      width: 140px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
      border-radius: 25px;
      transform: translateY(-2px);
      border-color: rgba(255, 255, 255, 0.1);
    }

    .nav-links li:not(.login-container):hover::before {
      opacity: 1;
      inset: 0px;
      border-radius: 25px;
    }

    .nav-links li:not(.login-container):hover::after {
      opacity: 0.6;
      top: 8px;
      left: 0;
      right: 0;
      border-radius: 25px;
    }

    .nav-icon {
      font-size: 1.1em;
      color: #03733f !important;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      transition-delay: 0.1s;
      z-index: 2;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .nav-icon ion-icon {
      font-size: 1.2em !important;
      font-weight: 600 !important;
      color: #03733f !important;
      --ionicon-stroke-width: 32px !important;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Individual icon colors matching their respective gradients */
    .nav-links li[data-page="index.html"] .nav-icon ion-icon {
       color: #03733f !important;
    }

    .nav-links li[data-page="about.html"] .nav-icon ion-icon {
       color: #03733f !important;
    }

    .nav-links li[data-page="contacts.html"] .nav-icon ion-icon {
       color: #03733f !important;
    }

    .nav-links li[data-page="products.html"] .nav-icon ion-icon {
      color: #03733f !important;
    }

    .nav-links li:not(.login-container):hover .nav-icon {
      transform: scale(0) rotate(180deg);
      color: #f2faf6 !important;
      transition-delay: 0s;
      opacity: 0;
      text-shadow: 0 2px 8px rgba(12, 153, 111, 0.3);
    }

    .nav-links li:not(.login-container):hover .nav-icon ion-icon {
      color: #f2faf6 !important;
      filter: drop-shadow(0 2px 4px rgba(242, 143, 22, 0.3));
    }

    /* Hover states for individual icons */
    .nav-links li[data-page="index.html"]:hover .nav-icon ion-icon {
      color: #f2faf6 !important;
    }

    .nav-links li[data-page="about.html"]:hover .nav-icon ion-icon {
      color: #f2faf6 !important;
    }

    .nav-links li[data-page="contacts.html"]:hover .nav-icon ion-icon {
      color: #f2faf6 !important;
    }

    .nav-links li[data-page="products.html"]:hover .nav-icon ion-icon {
      color: #f2faf6 !important;
    }

    /* Active/Focus states */
    .nav-links li:not(.login-container):active .nav-icon ion-icon {
      color: #f2faf6 !important;
      transform: scale(0.95);
    }

    .nav-title {
      position: absolute;
      color: #fff;
      font-size: var(--font-sm);
      font-weight: 500;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      transform: scale(0) translateY(10px);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      transition-delay: 0s;
      z-index: 2;
      opacity: 0;
    }

    .nav-links li:not(.login-container):hover .nav-title {
      transform: scale(1) translateY(0);
      transition-delay: 0.2s;
      opacity: 1;
    }

    .login-container {
      width: auto !important;
      height: auto !important;
      background: none !important;
      box-shadow: none !important;
      border-radius: 0 !important;
      border: none !important;
    }

    .LoginBtn {
      padding: 12px 24px;
      border: 2px solid transparent;
      border-radius: 25px;
      background: #f2faf6;
      color: #03733f;
      font-weight: 600;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      font-size: var(--font-sm);
      letter-spacing: 0.05em;
      position: relative;
      overflow: visible;
      z-index: 1;
      margin: 4px;
      box-shadow: 0 4px 15px rgba(3, 115, 63, 0.15);
    }

    .LoginBtn::before {
      content: "";
      position: absolute;
      inset: -2px;
      background: linear-gradient(45deg, #0c996f, #f28f16);
      opacity: 0;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      z-index: -1;
      border-radius: 27px;
    }

    .LoginBtn:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(3, 115, 63, 0.3);
      border-color: #0c996f;
      color: #f2faf6;
      background: linear-gradient(45deg, #0c996f, #f28f16);
    }

    .LoginBtn:hover::before {
      opacity: 1;
    }

    .LoginBtn:active {
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(3, 115, 63, 0.25);
    }

    .RegisterBtn {
      padding: 12px 24px;
      border: 2px solid transparent;
      border-radius: 25px;
      background: #fff3e0;
      color: #f28f16;
      font-weight: 600;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      font-size: var(--font-sm);
      letter-spacing: 0.05em;
      position: relative;
      overflow: visible;
      z-index: 1;
      margin: 4px;
      box-shadow: 0 4px 15px rgba(242, 143, 22, 0.15);
    }

    .RegisterBtn::before {
      content: "";
      position: absolute;
      inset: -2px;
      background: linear-gradient(45deg, #f28f16, #03733f);
      opacity: 0;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      z-index: -1;
      border-radius: 27px;
    }

    .RegisterBtn:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(242, 143, 22, 0.3);
      border-color: #f28f16;
      color: #fff3e0;
      background: linear-gradient(45deg, #f28f16, #03733f);
    }

    .RegisterBtn:hover::before {
      opacity: 1;
    }

    .RegisterBtn:active {
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(242, 143, 22, 0.25);
    }

    .login-container {
      width: auto !important;
      height: auto !important;
      background: none !important;
      box-shadow: none !important;
      border-radius: 0 !important;
      border: none !important;
      padding: 4px;
    }

    footer {
      background-color: #03733f;
      color: white;
      text-align: center;
      padding: 10px 0;
      margin-top: auto;
      transition: filter 0.3s ease;
      font-size: var(--font-sm);
    }

    .content {
      flex: 1;
      padding: 20px;
      transition: filter 0.3s ease;
    }

    /* Page transition overlay */
    .page-transition-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background: linear-gradient(135deg, rgba(3, 115, 63, 0.95), rgba(12, 153, 111, 0.95));
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 10000;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      backdrop-filter: blur(10px);
    }

    .page-transition-overlay.active {
      opacity: 1;
      visibility: visible;
    }

    .transition-content {
      text-align: center;
      color: white;
      transform: translateY(20px);
      transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .page-transition-overlay.active .transition-content {
      transform: translateY(0);
    }

    .transition-spinner {
      width: 60px;
      height: 60px;
      border: 4px solid rgba(255, 255, 255, 0.3);
      border-top: 4px solid #fff;
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin: 0 auto 20px;
    }

    .transition-text {
      font-size: 18px;
      font-weight: 500;
      letter-spacing: 0.05em;
      margin-top: 10px;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Blur effect class */
    .page-blur {
      filter: blur(8px) !important;
      transition: filter 0.3s ease !important;
    }

    .nav-links li.nav-active {
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      border-radius: 50px 50px 0 0;
      position: relative;
    }
    .nav-links li.nav-active::after {
      content: "";
      display: block;
      position: absolute;
      left: 20%;
      right: 20%;
      bottom: 0;
      height: 4px;
      background: linear-gradient(90deg, #03733f 60%, #f28f16 100%);
      border-radius: 2px 2px 0 0;
      z-index: 2;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Responsive design */
    @media (max-width: 768px) {
      .nav-links {
        gap: 10px;
      }
      
      .nav-links li {
        width: 40px;
        height: 40px;
      }
      
      .nav-links li:not(.login-container):hover {
        width: 100px;
      }
      
      .nav-brand-text {
        font-size: var(--font-base);
      }
      
      .nav-title {
        font-size: var(--font-xs);
      }
      
      .LoginBtn {
        padding: 10px 16px;
        font-size: var(--font-xs);
      }
    }

    @media (max-width: 480px) {
      .nav-links {
        gap: 8px;
      }
      
      .nav-links li {
        width: 35px;
        height: 35px;
      }
      
      .nav-links li:not(.login-container):hover {
        width: 90px;
      }
      
      .nav-icon {
        font-size: 1em;
      }
      
      .nav-brand-text {
        font-size: var(--font-sm);
      }
      
      .nav-title {
        font-size: var(--font-xs);
      }
      
      .LoginBtn {
        font-size: var(--font-xs);
      }
    }
  `;

  document.head.appendChild(style);

  // Navigation functionality
  setupNavigation();
});

function setupNavigation() {
  // Function to hide transition overlay
  function hideTransitionOverlay() {
    const overlay = document.querySelector(".page-transition-overlay");
    if (overlay) {
      overlay.classList.remove("active");

      // Remove blur effect from main content
      const elementsToBlur = ["nav", ".content", "footer"];
      elementsToBlur.forEach((selector) => {
        const element = document.querySelector(selector);
        if (element) {
          element.classList.remove("page-blur");
        }
      });
    }
  }

  // Hide overlay when page becomes visible again (back button)
  document.addEventListener("visibilitychange", function () {
    if (!document.hidden) {
      hideTransitionOverlay();
    }
  });

  // Handle pageshow event (triggered when coming back from another page)
  window.addEventListener("pageshow", function (event) {
    hideTransitionOverlay();
  });

  // Handle focus event (when browser tab becomes active)
  window.addEventListener("focus", function () {
    hideTransitionOverlay();
  });

  // Hide overlay on page load completion
  window.addEventListener("load", function () {
    hideTransitionOverlay();
  });

  // Add timeout fallback to prevent infinite spinner
  let transitionTimeout;

  // Smooth page transition function
  function smoothPageTransition(url, loadingText = "Loading...") {
    const overlay = document.querySelector(".page-transition-overlay");
    const transitionText = document.querySelector(".transition-text");

    if (overlay && transitionText) {
      // Clear any existing timeout
      if (transitionTimeout) {
        clearTimeout(transitionTimeout);
      }

      transitionText.textContent = loadingText;
      overlay.classList.add("active");

      // Add blur effect to main content
      const elementsToBlur = ["nav", ".content", "footer"];
      elementsToBlur.forEach((selector) => {
        const element = document.querySelector(selector);
        if (element) {
          element.classList.add("page-blur");
        }
      });

      // Set a timeout to hide overlay if navigation doesn't complete
      transitionTimeout = setTimeout(() => {
        hideTransitionOverlay();
      }, 3000); // 3 seconds timeout

      // Navigate after animation
      setTimeout(() => {
        window.location.href = url;
      }, 600);
    } else {
      // Fallback if overlay doesn't exist
      window.location.href = url;
    }
  }

  // Logo navigation
  const logoContainer = document.querySelector(".nav-logo-container");
  if (logoContainer) {
    logoContainer.addEventListener("click", function (event) {
      event.preventDefault();
      smoothPageTransition("index.html", "Loading Home...");
    });
  }

  // Login button navigation
  const loginBtns = document.getElementsByClassName("LoginBtn");
  for (let btn of loginBtns) {
    btn.addEventListener("click", function (event) {
      event.preventDefault();
      smoothPageTransition(
        "/mini_hotel/view/loginpage.php",
        "Redirecting to login..."
      );
    });
  }

  // Register button navigation
  const registerBtns = document.getElementsByClassName("RegisterBtn");
  for (let btn of registerBtns) {
    btn.addEventListener("click", function (event) {
      event.preventDefault();
      smoothPageTransition(
        "/mini_hotel/view/signuppage.php",
        "Redirecting to registration..."
      );
    });
  }

  // Nav links navigation
  const navLinks = document.querySelectorAll(".nav-links li[data-page]");
  navLinks.forEach((li) => {
    li.addEventListener("click", (event) => {
      event.preventDefault();
      // Remove nav-active and restore outline icons for all
      navLinks.forEach((item) => {
        item.classList.remove("nav-active");
        const icon = item.querySelector("ion-icon");
        if (icon && icon.dataset.outlineName) {
          icon.setAttribute("name", icon.dataset.outlineName);
        }
      });
      // Add nav-active to clicked and fill icon
      li.classList.add("nav-active");
      const icon = li.querySelector("ion-icon");
      if (icon) {
        if (!icon.dataset.outlineName) {
          icon.dataset.outlineName = icon.getAttribute("name");
        }
        const outlineName = icon.dataset.outlineName;
        if (outlineName.endsWith("-outline")) {
          icon.setAttribute("name", outlineName.replace("-outline", ""));
        }
      }
      const page = li.getAttribute("data-page");
      const pageName = li.querySelector(".nav-title").textContent;
      smoothPageTransition(page, `Loading ${pageName}...`);
    });
  });
  // Set nav-active and fill icon on initial load if URL matches
  const currentPage = window.location.pathname.split("/").pop();
  navLinks.forEach((li) => {
    if (li.getAttribute("data-page") === currentPage) {
      li.classList.add("nav-active");
      const icon = li.querySelector("ion-icon");
      if (icon) {
        if (!icon.dataset.outlineName) {
          icon.dataset.outlineName = icon.getAttribute("name");
        }
        const outlineName = icon.dataset.outlineName;
        if (outlineName.endsWith("-outline")) {
          icon.setAttribute("name", outlineName.replace("-outline", ""));
        }
      }
    } else {
      // Restore outline icon for non-active
      const icon = li.querySelector("ion-icon");
      if (icon && icon.dataset.outlineName) {
        icon.setAttribute("name", icon.dataset.outlineName);
      }
    }
  });

  // Add smooth hover effects with debouncing
  navLinks.forEach((li) => {
    let hoverTimeout;

    li.addEventListener("mouseenter", () => {
      clearTimeout(hoverTimeout);
      li.style.transform = "translateY(-2px)";
    });

    li.addEventListener("mouseleave", () => {
      hoverTimeout = setTimeout(() => {
        li.style.transform = "translateY(0)";
      }, 100);
    });
  });

  // Prevent double-clicking issues
  let isNavigating = false;

  document.addEventListener("click", (event) => {
    const clickedNavItem = event.target.closest(
      ".nav-links li[data-page], .LoginBtn, .RegisterBtn, .nav-logo-container"
    );
    if (clickedNavItem && isNavigating) {
      event.preventDefault();
      event.stopPropagation();
      return false;
    }

    if (clickedNavItem) {
      isNavigating = true;
      setTimeout(() => {
        isNavigating = false;
      }, 1000);
    }
  });
}
