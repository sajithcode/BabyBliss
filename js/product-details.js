// Product Details Page JavaScript
document.addEventListener("DOMContentLoaded", function () {
  // Global variables
  let selectedSize = null;
  let selectedColor = null;
  let currentQuantity = 1;
  let maxQuantity = 25; // Will be updated from PHP

  // Initialize page
  init();

  function init() {
    setupEventListeners();
    updateMaxQuantity();
    preSelectDefaultOptions();
  }

  // Event Listeners
  function setupEventListeners() {
    // Quantity input change
    const quantityInput = document.getElementById("quantity");
    if (quantityInput) {
      quantityInput.addEventListener("change", function () {
        const value = parseInt(this.value);
        if (value >= 1 && value <= maxQuantity) {
          currentQuantity = value;
        } else {
          this.value = currentQuantity;
        }
      });

      // Get max quantity from input
      maxQuantity = parseInt(quantityInput.getAttribute("max")) || 25;
    }

    // Keyboard navigation for thumbnails
    const thumbnails = document.querySelectorAll(".thumbnail");
    thumbnails.forEach((thumb, index) => {
      thumb.addEventListener("keydown", function (e) {
        if (e.key === "Enter" || e.key === " ") {
          e.preventDefault();
          thumb.click();
        } else if (e.key === "ArrowLeft" && index > 0) {
          thumbnails[index - 1].focus();
        } else if (e.key === "ArrowRight" && index < thumbnails.length - 1) {
          thumbnails[index + 1].focus();
        }
      });
      thumb.setAttribute("tabindex", "0");
    });

    // Add to cart button
    const addToCartBtn = document.querySelector(".add-to-cart");
    if (addToCartBtn) {
      addToCartBtn.addEventListener("click", function () {
        this.classList.add("loading");
        setTimeout(() => {
          this.classList.remove("loading");
        }, 1000);
      });
    }
  }

  // Change main product image
  window.changeMainImage = function (imageSrc, thumbnailElement) {
    const mainImage = document.getElementById("mainProductImage");
    if (mainImage) {
      // Add fade effect
      mainImage.style.opacity = "0.5";

      setTimeout(() => {
        mainImage.src = imageSrc;
        mainImage.style.opacity = "1";
      }, 150);
    }

    // Update active thumbnail
    document.querySelectorAll(".thumbnail").forEach((thumb) => {
      thumb.classList.remove("active");
    });

    if (thumbnailElement) {
      thumbnailElement.classList.add("active");
    }
  };

  // Zoom image functionality
  window.zoomImage = function () {
    const mainImage = document.getElementById("mainProductImage");
    if (!mainImage) return;

    // Create zoom modal
    const modal = document.createElement("div");
    modal.className = "zoom-modal";
    modal.innerHTML = `
            <div class="zoom-modal-content">
                <span class="close-zoom">&times;</span>
                <img src="${mainImage.src}" alt="Zoomed product image">
            </div>
        `;

    document.body.appendChild(modal);
    modal.style.display = "block";

    // Close modal events
    const closeBtn = modal.querySelector(".close-zoom");
    closeBtn.addEventListener("click", () => {
      document.body.removeChild(modal);
    });

    modal.addEventListener("click", function (e) {
      if (e.target === modal) {
        document.body.removeChild(modal);
      }
    });

    // Escape key to close
    document.addEventListener("keydown", function escapeHandler(e) {
      if (e.key === "Escape") {
        if (document.body.contains(modal)) {
          document.body.removeChild(modal);
        }
        document.removeEventListener("keydown", escapeHandler);
      }
    });
  };

  // Size selection
  window.selectSize = function (element, size) {
    // Remove active class from all size buttons
    document.querySelectorAll(".size-btn").forEach((btn) => {
      btn.classList.remove("selected");
    });

    // Add active class to selected button
    element.classList.add("selected");
    selectedSize = size;

    console.log("Selected size:", size);
    validateSelection();
  };

  // Color selection
  window.selectColor = function (element, color) {
    // Remove active class from all color buttons
    document.querySelectorAll(".color-btn").forEach((btn) => {
      btn.classList.remove("selected");
    });

    // Add active class to selected button
    element.classList.add("selected");
    selectedColor = color;

    console.log("Selected color:", color);
    validateSelection();
  };

  // Quantity change
  window.changeQuantity = function (delta) {
    const quantityInput = document.getElementById("quantity");
    if (!quantityInput) return;

    const newQuantity = currentQuantity + delta;

    if (newQuantity >= 1 && newQuantity <= maxQuantity) {
      currentQuantity = newQuantity;
      quantityInput.value = currentQuantity;

      // Update button states
      updateQuantityButtons();
    }
  };

  // Update quantity button states
  function updateQuantityButtons() {
    const minusBtn = document.querySelector(".qty-btn.minus");
    const plusBtn = document.querySelector(".qty-btn.plus");

    if (minusBtn) {
      minusBtn.disabled = currentQuantity <= 1;
    }

    if (plusBtn) {
      plusBtn.disabled = currentQuantity >= maxQuantity;
    }
  }

  // Update max quantity from PHP data
  function updateMaxQuantity() {
    const quantityInput = document.getElementById("quantity");
    if (quantityInput) {
      maxQuantity = parseInt(quantityInput.getAttribute("max")) || 25;
      updateQuantityButtons();
    }
  }

  // Pre-select default options
  function preSelectDefaultOptions() {
    // Select first size if available
    const firstSizeBtn = document.querySelector(".size-btn");
    if (firstSizeBtn) {
      firstSizeBtn.click();
    }

    // Select first color if available
    const firstColorBtn = document.querySelector(".color-btn");
    if (firstColorBtn) {
      firstColorBtn.click();
    }
  }

  // Validate selection before add to cart
  function validateSelection() {
    const addToCartBtn = document.querySelector(".add-to-cart");
    const sizeOptions = document.querySelectorAll(".size-btn");
    const colorOptions = document.querySelectorAll(".color-btn");

    let isValid = true;
    let message = "";

    // Check if size is required and selected
    if (sizeOptions.length > 0 && !selectedSize) {
      isValid = false;
      message = "Please select a size";
    }

    // Check if color is required and selected
    if (colorOptions.length > 0 && !selectedColor && isValid) {
      isValid = false;
      message = "Please select a color";
    }

    // Update add to cart button
    if (addToCartBtn) {
      if (isValid) {
        addToCartBtn.disabled = false;
        addToCartBtn.style.opacity = "1";
      } else {
        addToCartBtn.disabled = true;
        addToCartBtn.style.opacity = "0.6";
        addToCartBtn.title = message;
      }
    }

    return isValid;
  }

  // Add to cart functionality
  window.addToCart = function (productId) {
    if (!validateSelection()) {
      const sizeOptions = document.querySelectorAll(".size-btn");
      const colorOptions = document.querySelectorAll(".color-btn");

      let message = "Please select ";
      if (sizeOptions.length > 0 && !selectedSize) {
        message += "a size";
      }
      if (colorOptions.length > 0 && !selectedColor) {
        message += (message.includes("size") ? " and " : "") + "a color";
      }

      showNotification(message, "warning");
      return;
    }

    const productData = {
      id: productId,
      size: selectedSize,
      color: selectedColor,
      quantity: currentQuantity,
    };

    // Simulate adding to cart
    const addToCartBtn = document.querySelector(".add-to-cart");
    if (addToCartBtn) {
      const originalText = addToCartBtn.innerHTML;
      addToCartBtn.innerHTML =
        '<i class="fas fa-spinner fa-spin"></i> Adding...';
      addToCartBtn.disabled = true;

      setTimeout(() => {
        addToCartBtn.innerHTML = '<i class="fas fa-check"></i> Added to Cart';

        setTimeout(() => {
          addToCartBtn.innerHTML = originalText;
          addToCartBtn.disabled = false;
        }, 1500);

        // Update cart count
        updateCartCount();

        showNotification("Product added to cart successfully!", "success");
      }, 1000);
    }

    console.log("Adding to cart:", productData);
  };

  // Add to wishlist functionality
  window.addToWishlist = function (productId) {
    const wishlistBtn = document.querySelector(".wishlist-btn");
    const heartIcon = wishlistBtn.querySelector(".fa-heart");

    if (heartIcon.classList.contains("far")) {
      // Add to wishlist
      heartIcon.classList.remove("far");
      heartIcon.classList.add("fas");
      heartIcon.style.color = "#dc3545";
      showNotification("Added to wishlist!", "success");
    } else {
      // Remove from wishlist
      heartIcon.classList.remove("fas");
      heartIcon.classList.add("far");
      heartIcon.style.color = "";
      showNotification("Removed from wishlist!", "info");
    }

    console.log("Wishlist toggle for product:", productId);
  };

  // Update cart count
  function updateCartCount() {
    const cartCountElement = document.querySelector(".cart-count");
    if (cartCountElement) {
      let currentCount = parseInt(cartCountElement.textContent) || 0;
      cartCountElement.textContent = currentCount + currentQuantity;
    }
  }

  // Tab functionality
  window.showTab = function (tabName) {
    // Hide all tab panels
    document.querySelectorAll(".tab-panel").forEach((panel) => {
      panel.classList.remove("active");
    });

    // Remove active class from all tab buttons
    document.querySelectorAll(".tab-btn").forEach((btn) => {
      btn.classList.remove("active");
    });

    // Show selected tab panel
    const selectedPanel = document.getElementById(tabName);
    if (selectedPanel) {
      selectedPanel.classList.add("active");
    }

    // Add active class to clicked button
    event.target.classList.add("active");

    // Smooth scroll to tabs if clicking from elsewhere
    if (window.innerWidth <= 768) {
      document.querySelector(".product-tabs").scrollIntoView({
        behavior: "smooth",
        block: "start",
      });
    }
  };

  // View product functionality (for related products)
  window.viewProduct = function (productId) {
    window.location.href = `product-details.php?id=${productId}`;
  };

  // Notification system (reuse from main script if available)
  if (typeof showNotification === "undefined") {
    window.showNotification = function (message, type = "info") {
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
    };
  }

  function hideNotification(notification) {
    notification.classList.remove("show");
    setTimeout(() => {
      if (notification.parentNode) {
        notification.parentNode.removeChild(notification);
      }
    }, 300);
  }

  // Keyboard shortcuts
  document.addEventListener("keydown", function (e) {
    // Quick add to cart with Ctrl+Enter
    if ((e.ctrlKey || e.metaKey) && e.key === "Enter") {
      e.preventDefault();
      const productId =
        new URLSearchParams(window.location.search).get("id") || 1;
      addToCart(parseInt(productId));
    }

    // Navigate images with arrow keys when focused
    if (e.key === "ArrowLeft" || e.key === "ArrowRight") {
      const thumbnails = document.querySelectorAll(".thumbnail");
      const activeThumbnail = document.querySelector(".thumbnail.active");

      if (activeThumbnail) {
        const currentIndex = Array.from(thumbnails).indexOf(activeThumbnail);
        let newIndex;

        if (e.key === "ArrowLeft") {
          newIndex =
            currentIndex > 0 ? currentIndex - 1 : thumbnails.length - 1;
        } else {
          newIndex =
            currentIndex < thumbnails.length - 1 ? currentIndex + 1 : 0;
        }

        thumbnails[newIndex].click();
      }
    }
  });

  // Smooth scrolling for anchor links in tabs
  document.addEventListener("click", function (e) {
    if (e.target.getAttribute("href") === "#reviews") {
      e.preventDefault();
      showTab("reviews");
    }
  });

  // Initialize quantity buttons
  updateQuantityButtons();

  // Lazy load related product images
  const relatedImages = document.querySelectorAll(".related-products img");
  if ("IntersectionObserver" in window) {
    const imageObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const img = entry.target;
          if (img.dataset.src) {
            img.src = img.dataset.src;
            img.removeAttribute("data-src");
          }
          imageObserver.unobserve(img);
        }
      });
    });

    relatedImages.forEach((img) => {
      if (img.dataset.src) {
        imageObserver.observe(img);
      }
    });
  }

  console.log("Product details page initialized successfully!");
});

// Social sharing functionality
window.shareProduct = function (platform) {
  const url = encodeURIComponent(window.location.href);
  const title = encodeURIComponent(document.title);
  let shareUrl;

  switch (platform) {
    case "facebook":
      shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
      break;
    case "twitter":
      shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
      break;
    case "pinterest":
      const image = encodeURIComponent(
        document.getElementById("mainProductImage").src
      );
      shareUrl = `https://pinterest.com/pin/create/button/?url=${url}&media=${image}&description=${title}`;
      break;
    case "whatsapp":
      shareUrl = `https://wa.me/?text=${title}%20${url}`;
      break;
    default:
      return;
  }

  window.open(shareUrl, "_blank", "width=600,height=400");
};

// Print product details
window.printProduct = function () {
  window.print();
};

// Buy Now functionality
window.buyNow = function (productId) {
  const quantityInput = document.getElementById("quantity");
  const quantity = quantityInput ? quantityInput.value : 1;

  // Get selected size and color if available
  const selectedSizeBtn = document.querySelector(".size-btn.selected");
  const selectedColorBtn = document.querySelector(".color-btn.selected");

  let url = `checkout.php?product_id=${productId}&quantity=${quantity}`;

  // Add size and color parameters if selected
  if (selectedSizeBtn) {
    const size = encodeURIComponent(selectedSizeBtn.textContent.trim());
    url += `&size=${size}`;
  }

  if (selectedColorBtn) {
    const color = encodeURIComponent(
      selectedColorBtn.title || selectedColorBtn.textContent.trim()
    );
    url += `&color=${color}`;
  }

  // Redirect to checkout
  window.location.href = url;
};
