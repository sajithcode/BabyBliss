// Checkout Page JavaScript

document.addEventListener("DOMContentLoaded", function () {
  initializeCheckout();
});

function initializeCheckout() {
  const checkoutForm = document.getElementById("checkoutForm");
  const confirmationModal = document.getElementById("confirmationModal");

  // Initialize form validation
  initializeFormValidation();

  // Initialize payment options
  initializePaymentOptions();

  // Handle form submission
  if (checkoutForm) {
    checkoutForm.addEventListener("submit", handleFormSubmission);
  }

  // Auto-fill demo data (for testing purposes)
  // Remove this in production
  autoFillDemoData();

  console.log("Checkout page initialized");
}

function initializeFormValidation() {
  const form = document.getElementById("checkoutForm");
  const inputs = form.querySelectorAll("input[required], select[required]");

  inputs.forEach((input) => {
    // Real-time validation on blur
    input.addEventListener("blur", function () {
      validateField(this);
    });

    // Remove error styling on focus
    input.addEventListener("focus", function () {
      clearFieldError(this);
    });

    // Real-time validation for specific fields
    if (input.type === "email") {
      input.addEventListener("input", function () {
        if (this.value.length > 0) {
          validateEmail(this);
        }
      });
    }

    if (input.type === "tel") {
      input.addEventListener("input", function () {
        formatPhoneNumber(this);
        if (this.value.length > 0) {
          validatePhone(this);
        }
      });
    }

    if (input.name === "zipCode") {
      input.addEventListener("input", function () {
        if (this.value.length > 0) {
          validateZipCode(this);
        }
      });
    }
  });
}

function initializePaymentOptions() {
  const paymentOptions = document.querySelectorAll(
    'input[name="paymentMethod"]'
  );

  paymentOptions.forEach((option) => {
    option.addEventListener("change", function () {
      updatePaymentSelection();
    });
  });

  updatePaymentSelection();
}

function updatePaymentSelection() {
  const paymentOptions = document.querySelectorAll(".payment-option");
  const selectedValue = document.querySelector(
    'input[name="paymentMethod"]:checked'
  )?.value;

  paymentOptions.forEach((option) => {
    const input = option.querySelector('input[name="paymentMethod"]');
    if (input.value === selectedValue) {
      option.style.borderColor = "#007bff";
      option.style.backgroundColor = "rgba(0, 123, 255, 0.02)";
    } else if (!option.classList.contains("disabled")) {
      option.style.borderColor = "#e9ecef";
      option.style.backgroundColor = "white";
    }
  });
}

function validateField(field) {
  const fieldName = field.name;
  let isValid = true;
  let errorMessage = "";

  // Check if field is required and empty
  if (field.hasAttribute("required") && !field.value.trim()) {
    isValid = false;
    errorMessage = `${getFieldLabel(fieldName)} is required.`;
  } else if (field.value.trim()) {
    // Field-specific validation
    switch (fieldName) {
      case "customerName":
        isValid = validateName(field.value);
        if (!isValid) errorMessage = "Please enter a valid full name.";
        break;

      case "email":
        isValid = validateEmail(field);
        if (!isValid) errorMessage = "Please enter a valid email address.";
        break;

      case "phone":
        isValid = validatePhone(field);
        if (!isValid) errorMessage = "Please enter a valid phone number.";
        break;

      case "zipCode":
        isValid = validateZipCode(field);
        if (!isValid) errorMessage = "Please enter a valid ZIP/postal code.";
        break;

      case "address":
        isValid = field.value.trim().length >= 5;
        if (!isValid) errorMessage = "Please enter a complete address.";
        break;

      case "city":
        isValid = validateName(field.value);
        if (!isValid) errorMessage = "Please enter a valid city name.";
        break;
    }
  }

  // Update field appearance
  if (isValid) {
    showFieldSuccess(field);
  } else {
    showFieldError(field, errorMessage);
  }

  return isValid;
}

function validateName(name) {
  const nameRegex = /^[a-zA-Z\s]{2,50}$/;
  return nameRegex.test(name.trim());
}

function validateEmail(field) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const isValid = emailRegex.test(field.value.trim());

  if (isValid) {
    showFieldSuccess(field);
  } else if (field.value.trim()) {
    showFieldError(field, "Please enter a valid email address.");
  }

  return isValid;
}

function validatePhone(field) {
  // Remove all non-digit characters for validation
  const phoneDigits = field.value.replace(/\D/g, "");
  const isValid = phoneDigits.length >= 10;

  if (isValid) {
    showFieldSuccess(field);
  } else if (field.value.trim()) {
    showFieldError(field, "Please enter a valid phone number.");
  }

  return isValid;
}

function validateZipCode(field) {
  // Support both US ZIP codes (12345 or 12345-6789) and international postal codes
  const zipRegex = /^[A-Za-z0-9\s\-]{3,10}$/;
  const isValid = zipRegex.test(field.value.trim());

  if (isValid) {
    showFieldSuccess(field);
  } else if (field.value.trim()) {
    showFieldError(field, "Please enter a valid ZIP/postal code.");
  }

  return isValid;
}

function formatPhoneNumber(field) {
  // Auto-format phone number as user types
  let value = field.value.replace(/\D/g, "");
  let formattedValue = "";

  if (value.length > 0) {
    if (value.length <= 3) {
      formattedValue = `(${value}`;
    } else if (value.length <= 6) {
      formattedValue = `(${value.slice(0, 3)}) ${value.slice(3)}`;
    } else {
      formattedValue = `(${value.slice(0, 3)}) ${value.slice(
        3,
        6
      )}-${value.slice(6, 10)}`;
    }
  }

  field.value = formattedValue;
}

function showFieldError(field, message) {
  field.classList.add("error");
  field.classList.remove("success");

  const errorElement = document.getElementById(getErrorElementId(field.name));
  if (errorElement) {
    errorElement.textContent = message;
    errorElement.classList.add("show");
  }
}

function showFieldSuccess(field) {
  field.classList.remove("error");
  field.classList.add("success");

  const errorElement = document.getElementById(getErrorElementId(field.name));
  if (errorElement) {
    errorElement.textContent = "";
    errorElement.classList.remove("show");
  }
}

function clearFieldError(field) {
  field.classList.remove("error");

  const errorElement = document.getElementById(getErrorElementId(field.name));
  if (errorElement) {
    errorElement.classList.remove("show");
  }
}

function getFieldLabel(fieldName) {
  const labels = {
    customerName: "Full Name",
    email: "Email Address",
    phone: "Phone Number",
    address: "Street Address",
    city: "City",
    state: "State/Province",
    zipCode: "ZIP/Postal Code",
  };

  return labels[fieldName] || fieldName;
}

function getErrorElementId(fieldName) {
  const errorIds = {
    customerName: "nameError",
    email: "emailError",
    phone: "phoneError",
    address: "addressError",
    city: "cityError",
    state: "stateError",
    zipCode: "zipError",
  };

  return errorIds[fieldName];
}

function handleFormSubmission(event) {
  event.preventDefault();

  // Validate all required fields
  const form = event.target;
  const requiredFields = form.querySelectorAll(
    "input[required], select[required]"
  );
  let isFormValid = true;

  requiredFields.forEach((field) => {
    if (!validateField(field)) {
      isFormValid = false;
    }
  });

  if (!isFormValid) {
    // Scroll to first error
    const firstError = form.querySelector(".error");
    if (firstError) {
      firstError.scrollIntoView({ behavior: "smooth", block: "center" });
      firstError.focus();
    }

    showNotification("Please correct the errors below.", "error");
    return;
  }

  // Show loading state
  const submitBtn = document.getElementById("placeOrderBtn");
  submitBtn.classList.add("loading");
  submitBtn.disabled = true;
  submitBtn.innerHTML =
    '<i class="fas fa-spinner fa-spin"></i> Processing Order...';

  // Simulate API call delay
  setTimeout(() => {
    processOrder(form);
  }, 2000);
}

async function processOrder(form) {
  try {
    // Collect form data
    const formData = new FormData(form);

    // Get cart items from the page
    const cartItems = collectCartItems();

    const orderData = {
      customer: {
        name: formData.get("customerName"),
        email: formData.get("email"),
        phone: formData.get("phone"),
      },
      address: {
        street: formData.get("address"),
        apartment: formData.get("apartment"),
        city: formData.get("city"),
        state: formData.get("state"),
        zipCode: formData.get("zipCode"),
      },
      notes: formData.get("orderNotes"),
      paymentMethod: formData.get("paymentMethod"),
      cart_items: cartItems,
      timestamp: new Date().toISOString(),
    };

    console.log("Sending order data:", orderData);

    // Send order data to server
    const response = await fetch("process-order.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(orderData),
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.error || "Failed to process order");
    }

    console.log("Order processed successfully:", result);

    // Store order result for confirmation modal
    window.orderResult = result;

    // Reset button state
    const submitBtn = document.getElementById("placeOrderBtn");
    submitBtn.classList.remove("loading");
    submitBtn.disabled = false;
    submitBtn.innerHTML = '<i class="fas fa-check"></i> Place Order';

    // Show success modal
    showConfirmationModal(result);

    // Track order completion
    trackOrderCompletion(orderData, result);
  } catch (error) {
    console.error("Order processing error:", error);
    showNotification(
      error.message ||
        "An error occurred while processing your order. Please try again.",
      "error"
    );

    // Reset button state
    const submitBtn = document.getElementById("placeOrderBtn");
    submitBtn.classList.remove("loading");
    submitBtn.disabled = false;
    submitBtn.innerHTML = '<i class="fas fa-check"></i> Place Order';
  }
}

function collectCartItems() {
  const cartItems = [];
  const itemElements = document.querySelectorAll(".cart-item");

  itemElements.forEach((item) => {
    const name = item.querySelector("h4")?.textContent?.trim();
    const priceText = item
      .querySelector(".price")
      ?.textContent?.replace("$", "")
      .trim();
    const price = parseFloat(priceText) || 0;
    const quantityText = item
      .querySelector(".quantity")
      ?.textContent?.replace("Qty: ", "")
      .trim();
    const quantity = parseInt(quantityText) || 1;

    // Extract size and color from options
    const optionElements = item.querySelectorAll(".item-options span");
    let size = null;
    let color = null;

    optionElements.forEach((option) => {
      const text = option.textContent.trim();
      if (text.startsWith("Size:")) {
        size = text.replace("Size:", "").trim();
      } else if (text.startsWith("Color:")) {
        color = text.replace("Color:", "").trim();
      }
    });

    // Try to get product ID from image or other attributes
    const imageElement = item.querySelector("img");
    let productId = 1; // Default fallback

    // Try to extract product ID from URL parameters (for Buy Now flow)
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has("product_id")) {
      productId = parseInt(urlParams.get("product_id"));
    }

    if (name && price > 0) {
      cartItems.push({
        id: productId,
        name: name,
        price: price,
        quantity: quantity,
        size: size,
        color: color,
        image: imageElement?.src || "",
      });
    }
  });

  return cartItems;
}

function showConfirmationModal(orderResult = null) {
  const modal = document.getElementById("confirmationModal");
  modal.classList.add("active");

  // Prevent body scroll
  document.body.style.overflow = "hidden";

  // Update order details with real data if available
  if (orderResult) {
    document.getElementById("orderNumber").textContent =
      orderResult.order_number;

    // Update estimated delivery if available
    const deliveryElement = modal.querySelector(
      ".detail-row:last-child span:last-child"
    );
    if (deliveryElement && orderResult.estimated_delivery) {
      deliveryElement.textContent = orderResult.estimated_delivery;
    }

    // Update total amount if available
    const totalElement = modal.querySelector(
      ".detail-row:nth-child(3) span:last-child"
    );
    if (totalElement && orderResult.total) {
      totalElement.textContent = `$${orderResult.total.toFixed(2)}`;
    }
  } else {
    // Fallback to generated order number
    const orderNumber =
      "#BB" +
      new Date().toISOString().slice(0, 10).replace(/-/g, "") +
      Math.floor(Math.random() * 9999);
    document.getElementById("orderNumber").textContent = orderNumber;
  }

  // Add animation to success icon
  setTimeout(() => {
    const successIcon = modal.querySelector(".success-icon i");
    successIcon.style.transform = "scale(1.2)";
    setTimeout(() => {
      successIcon.style.transform = "scale(1)";
    }, 200);
  }, 300);
}

function closeModal() {
  const modal = document.getElementById("confirmationModal");
  modal.classList.remove("active");

  // Restore body scroll
  document.body.style.overflow = "";

  // Redirect to categories page
  setTimeout(() => {
    window.location.href = "categories.php";
  }, 500);
}

function goToHome() {
  const modal = document.getElementById("confirmationModal");
  modal.classList.remove("active");

  // Restore body scroll
  document.body.style.overflow = "";

  // Redirect to home page
  setTimeout(() => {
    window.location.href = "index.php";
  }, 500);
}

function goToOrders() {
  const modal = document.getElementById("confirmationModal");
  modal.classList.remove("active");

  // Restore body scroll
  document.body.style.overflow = "";

  // Redirect to orders page
  setTimeout(() => {
    window.location.href = "client-orders.php";
  }, 500);
}

function goBack() {
  // In a real application, this would go back to the cart page
  history.back();
}

function trackOrderCompletion(orderData, orderResult = null) {
  // Analytics tracking would go here
  const trackingData = {
    orderId:
      orderResult?.order_number ||
      document.getElementById("orderNumber").textContent,
    orderDbId: orderResult?.order_id,
    total:
      orderResult?.total ||
      document.querySelector(".total-final span:last-child").textContent,
    customer: orderData.customer.email,
    customerId: orderResult?.customer_id,
    paymentMethod: orderData.paymentMethod,
    itemCount: orderData.cart_items?.length || 0,
    timestamp: orderData.timestamp,
  };

  console.log("Order completed:", trackingData);

  // Store in localStorage for potential analytics
  localStorage.setItem("lastCompletedOrder", JSON.stringify(trackingData));
}

function showNotification(message, type = "info") {
  // Create notification element
  const notification = document.createElement("div");
  notification.className = `notification notification-${type}`;
  notification.innerHTML = `
        <div class="notification-content">
            <i class="fas ${
              type === "error" ? "fa-exclamation-circle" : "fa-info-circle"
            }"></i>
            <span>${message}</span>
        </div>
    `;

  // Add notification styles if not already present
  if (!document.getElementById("notificationStyles")) {
    const styles = document.createElement("style");
    styles.id = "notificationStyles";
    styles.textContent = `
            .notification {
                position: fixed;
                top: 20px;
                right: 20px;
                background: white;
                border-radius: 8px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
                z-index: 10001;
                transform: translateX(100%);
                transition: transform 0.3s ease;
                max-width: 400px;
            }
            
            .notification.show {
                transform: translateX(0);
            }
            
            .notification-content {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 16px 20px;
            }
            
            .notification-error {
                border-left: 4px solid #dc3545;
            }
            
            .notification-error i {
                color: #dc3545;
            }
            
            .notification-info {
                border-left: 4px solid #007bff;
            }
            
            .notification-info i {
                color: #007bff;
            }
            
            .notification span {
                color: #343a40;
                font-size: 14px;
                font-weight: 500;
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

  // Auto-remove notification
  setTimeout(() => {
    notification.classList.remove("show");
    setTimeout(() => {
      if (notification.parentNode) {
        notification.parentNode.removeChild(notification);
      }
    }, 300);
  }, 5000);
}

function autoFillDemoData() {
  // Auto-fill form with demo data for testing
  // Remove this function in production

  const demoData = {
    customerName: "Sarah Johnson",
    email: "sarah.johnson@email.com",
    phone: "(555) 123-4567",
    address: "123 Maple Street",
    apartment: "Apt 2B",
    city: "Springfield",
    state: "CA",
    zipCode: "12345",
    orderNotes: "Please leave package at front door if no one is home.",
  };

  // Only auto-fill if URL has demo parameter (for testing)
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get("demo") === "true") {
    Object.keys(demoData).forEach((key) => {
      const field = document.querySelector(`[name="${key}"]`);
      if (field && !field.value) {
        field.value = demoData[key];

        // Trigger validation for auto-filled fields
        if (field.hasAttribute("required")) {
          validateField(field);
        }
      }
    });

    console.log("Demo data auto-filled. Remove this in production.");
  }
}

// Handle modal close on outside click
document.addEventListener("click", function (event) {
  const modal = document.getElementById("confirmationModal");
  if (event.target === modal) {
    closeModal();
  }
});

// Handle escape key for modal
document.addEventListener("keydown", function (event) {
  if (event.key === "Escape") {
    const modal = document.getElementById("confirmationModal");
    if (modal.classList.contains("active")) {
      closeModal();
    }
  }
});

// Handle page unload warning if form has data
window.addEventListener("beforeunload", function (event) {
  const form = document.getElementById("checkoutForm");
  const hasData = Array.from(
    form.querySelectorAll("input, select, textarea")
  ).some((field) => field.value && field.value.trim() !== "");

  if (hasData && !form.dataset.submitted) {
    event.preventDefault();
    event.returnValue =
      "You have unsaved changes. Are you sure you want to leave?";
    return event.returnValue;
  }
});

// Mark form as submitted when order is placed
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("checkoutForm");
  form.addEventListener("submit", function () {
    this.dataset.submitted = "true";
  });
});

// Utility function to format currency
function formatCurrency(amount) {
  return new Intl.NumberFormat("en-US", {
    style: "currency",
    currency: "USD",
  }).format(amount);
}

// Utility function to format date
function formatDate(date) {
  return new Intl.DateTimeFormat("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
  }).format(new Date(date));
}

console.log("Checkout JavaScript loaded successfully");
