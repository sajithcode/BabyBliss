// Mobile Menu Toggle
document.addEventListener("DOMContentLoaded", function () {
  const mobileToggle = document.getElementById("mobileToggle");
  const navMenu = document.getElementById("navMenu");

  if (mobileToggle && navMenu) {
    mobileToggle.addEventListener("click", function () {
      navMenu.classList.toggle("active");
      mobileToggle.classList.toggle("active");
    });
  }

  // Close mobile menu when clicking on nav links
  const navLinks = document.querySelectorAll(".nav-link");
  navLinks.forEach((link) => {
    link.addEventListener("click", function () {
      navMenu.classList.remove("active");
      mobileToggle.classList.remove("active");
    });
  });

  // Smooth scrolling for anchor links
  const scrollLinks = document.querySelectorAll('a[href^="#"]');
  scrollLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      const href = this.getAttribute("href");
      if (href !== "#") {
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) {
          target.scrollIntoView({
            behavior: "smooth",
            block: "start",
          });
        }
      }
    });
  });

  // Add animation to elements when they come into view
  const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
  };

  const observer = new IntersectionObserver(function (entries) {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("fade-in-up");
      }
    });
  }, observerOptions);

  // Observe category cards and product cards
  const cards = document.querySelectorAll(".category-card, .product-card");
  cards.forEach((card) => {
    observer.observe(card);
  });

  // Cart functionality (dummy implementation)
  let cartCount = 0;
  const cartCountElement = document.querySelector(".cart-count");

  // Update cart count display
  function updateCartCount() {
    if (cartCountElement) {
      cartCountElement.textContent = cartCount;
    }
  }

  // Add to cart functionality (can be expanded)
  window.addToCart = function (productId) {
    cartCount++;
    updateCartCount();

    // Show a simple notification
    showNotification("Product added to cart!", "success");
  };

  // Notification system
  function showNotification(message, type = "info") {
    // Create notification element
    const notification = document.createElement("div");
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
            <div class="notification-content">
                <span>${message}</span>
                <button class="notification-close">&times;</button>
            </div>
        `;

    // Add styles if not already present
    if (!document.querySelector("#notification-styles")) {
      const styles = document.createElement("style");
      styles.id = "notification-styles";
      styles.textContent = `
                .notification {
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    z-index: 10000;
                    padding: 15px 20px;
                    border-radius: 6px;
                    color: white;
                    font-weight: 500;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                    transform: translateX(100%);
                    transition: transform 0.3s ease;
                }
                .notification.show {
                    transform: translateX(0);
                }
                .notification-success {
                    background-color: #28a745;
                }
                .notification-info {
                    background-color: #007bff;
                }
                .notification-warning {
                    background-color: #ffc107;
                    color: #212529;
                }
                .notification-error {
                    background-color: #dc3545;
                }
                .notification-content {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    gap: 15px;
                }
                .notification-close {
                    background: none;
                    border: none;
                    color: inherit;
                    font-size: 20px;
                    cursor: pointer;
                    padding: 0;
                    width: 20px;
                    height: 20px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
            `;
      document.head.appendChild(styles);
    }

    // Add to page
    document.body.appendChild(notification);

    // Show notification
    setTimeout(() => {
      notification.classList.add("show");
    }, 100);

    // Auto hide after 3 seconds
    setTimeout(() => {
      hideNotification(notification);
    }, 3000);

    // Close button functionality
    const closeBtn = notification.querySelector(".notification-close");
    closeBtn.addEventListener("click", () => {
      hideNotification(notification);
    });
  }

  function hideNotification(notification) {
    notification.classList.remove("show");
    setTimeout(() => {
      if (notification.parentNode) {
        notification.parentNode.removeChild(notification);
      }
    }, 300);
  }

  // Category navigation (placeholder)
  window.exploreCategory = function (category) {
    showNotification(`Exploring ${category} category...`, "info");
    // Here you would typically navigate to a category page
    console.log(`Navigate to ${category} category`);
  };

  // Product view functionality
  window.viewProduct = function (productId) {
    showNotification(`Viewing product ${productId}...`, "info");
    // Here you would typically navigate to a product detail page
    console.log(`View product with ID: ${productId}`);
  };

  // Header scroll effect
  let lastScrollTop = 0;
  const header = document.querySelector(".header");

  window.addEventListener("scroll", function () {
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

    if (scrollTop > lastScrollTop && scrollTop > 100) {
      // Scrolling down
      header.style.transform = "translateY(-100%)";
    } else {
      // Scrolling up
      header.style.transform = "translateY(0)";
    }

    lastScrollTop = scrollTop;
  });

  // Add scroll-based header background
  window.addEventListener("scroll", function () {
    const scrolled = window.scrollY > 50;
    if (scrolled) {
      header.style.backgroundColor = "rgba(255, 255, 255, 0.95)";
      header.style.backdropFilter = "blur(10px)";
    } else {
      header.style.backgroundColor = "#ffffff";
      header.style.backdropFilter = "none";
    }
  });

  // Initialize tooltips for social links
  const socialLinks = document.querySelectorAll(".social-links a");
  socialLinks.forEach((link) => {
    const icon = link.querySelector("i");
    if (icon) {
      let platform = "";
      if (icon.classList.contains("fa-facebook")) platform = "Facebook";
      else if (icon.classList.contains("fa-twitter")) platform = "Twitter";
      else if (icon.classList.contains("fa-instagram")) platform = "Instagram";
      else if (icon.classList.contains("fa-youtube")) platform = "YouTube";

      if (platform) {
        link.setAttribute("title", `Follow us on ${platform}`);
      }
    }
  });

  // Search functionality (placeholder)
  window.performSearch = function (query) {
    if (query.trim() === "") {
      showNotification("Please enter a search term", "warning");
      return;
    }
    showNotification(`Searching for "${query}"...`, "info");
    // Here you would typically perform the actual search
    console.log(`Search for: ${query}`);
  };

  // Newsletter signup (placeholder)
  window.subscribeNewsletter = function (email) {
    if (!email || !email.includes("@")) {
      showNotification("Please enter a valid email address", "warning");
      return;
    }
    showNotification("Thank you for subscribing to our newsletter!", "success");
    console.log(`Newsletter subscription: ${email}`);
  };

  // Loading animation for images
  const images = document.querySelectorAll("img");
  images.forEach((img) => {
    img.addEventListener("load", function () {
      this.style.opacity = "0";
      this.style.transition = "opacity 0.3s ease";
      setTimeout(() => {
        this.style.opacity = "1";
      }, 100);
    });
  });

  // Add click handlers to category cards
  const categoryCards = document.querySelectorAll(".category-card");
  categoryCards.forEach((card) => {
    card.addEventListener("click", function () {
      const categoryName = this.querySelector("h3").textContent;
      exploreCategory(categoryName);
    });
  });

  console.log("Baby Bliss website initialized successfully!");
});

// Utility functions
function debounce(func, wait) {
  let timeout;
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
}

// Lazy loading for images (modern browser support)
if ("IntersectionObserver" in window) {
  const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const img = entry.target;
        img.src = img.dataset.src || img.src;
        img.classList.remove("lazy");
        imageObserver.unobserve(img);
      }
    });
  });

  document.querySelectorAll("img[data-src]").forEach((img) => {
    imageObserver.observe(img);
  });
}
