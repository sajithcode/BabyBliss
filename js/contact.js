// Contact Page JavaScript

document.addEventListener("DOMContentLoaded", function () {
  initializeContactPage();
});

function initializeContactPage() {
  const contactForm = document.getElementById("contactForm");
  const successModal = document.getElementById("successModal");

  // Initialize form validation
  initializeFormValidation();

  // Initialize character counter
  initializeCharacterCounter();

  // Initialize FAQ toggles
  initializeFAQToggles();

  // Handle form submission
  if (contactForm) {
    contactForm.addEventListener("submit", handleFormSubmission);
  }

  console.log("Contact page initialized");
}

function initializeFormValidation() {
  const form = document.getElementById("contactForm");
  const inputs = form.querySelectorAll("input[required], textarea[required]");

  inputs.forEach((input) => {
    // Real-time validation on blur
    input.addEventListener("blur", function () {
      validateField(this);
    });

    // Remove error styling on focus
    input.addEventListener("focus", function () {
      clearFieldError(this);
    });

    // Real-time validation for email
    if (input.type === "email") {
      input.addEventListener("input", function () {
        if (this.value.length > 0) {
          validateEmail(this);
        }
      });
    }

    // Real-time validation for name
    if (input.name === "name") {
      input.addEventListener("input", function () {
        if (this.value.length > 0) {
          validateName(this);
        }
      });
    }
  });
}

function initializeCharacterCounter() {
  const messageTextarea = document.getElementById("message");
  const charCountElement = document.getElementById("charCount");
  const maxLength = 1000;

  if (messageTextarea && charCountElement) {
    messageTextarea.addEventListener("input", function () {
      const currentLength = this.value.length;
      charCountElement.textContent = currentLength;

      const counterContainer = charCountElement.parentElement;

      // Remove all counter classes
      counterContainer.classList.remove("warning", "error");

      // Add appropriate class based on character count
      if (currentLength > maxLength) {
        counterContainer.classList.add("error");
        this.value = this.value.substring(0, maxLength);
        charCountElement.textContent = maxLength;
      } else if (currentLength > maxLength * 0.8) {
        counterContainer.classList.add("warning");
      }
    });
  }
}

function initializeFAQToggles() {
  const faqItems = document.querySelectorAll(".faq-item");

  faqItems.forEach((item) => {
    const question = item.querySelector(".faq-question");

    question.addEventListener("click", function () {
      const isActive = item.classList.contains("active");

      // Close all FAQ items
      faqItems.forEach((faqItem) => {
        faqItem.classList.remove("active");
      });

      // Open clicked item if it wasn't active
      if (!isActive) {
        item.classList.add("active");
      }
    });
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
      case "name":
        isValid = validateName(field);
        if (!isValid)
          errorMessage =
            "Please enter a valid name (2-50 characters, letters only).";
        break;

      case "email":
        isValid = validateEmail(field);
        if (!isValid) errorMessage = "Please enter a valid email address.";
        break;

      case "message":
        isValid = validateMessage(field);
        if (!isValid)
          errorMessage = "Message must be between 10 and 1000 characters.";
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

function validateName(field) {
  const name = field.value.trim();
  const nameRegex = /^[a-zA-Z\s]{2,50}$/;
  const isValid = nameRegex.test(name);

  if (isValid) {
    showFieldSuccess(field);
  } else if (name) {
    showFieldError(
      field,
      "Please enter a valid name (2-50 characters, letters only)."
    );
  }

  return isValid;
}

function validateEmail(field) {
  const email = field.value.trim();
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const isValid = emailRegex.test(email);

  if (isValid) {
    showFieldSuccess(field);
  } else if (email) {
    showFieldError(field, "Please enter a valid email address.");
  }

  return isValid;
}

function validateMessage(field) {
  const message = field.value.trim();
  const isValid = message.length >= 10 && message.length <= 1000;

  if (isValid) {
    showFieldSuccess(field);
  } else if (message) {
    if (message.length < 10) {
      showFieldError(field, "Message must be at least 10 characters long.");
    } else {
      showFieldError(field, "Message must not exceed 1000 characters.");
    }
  }

  return isValid;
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
    name: "Name",
    email: "Email Address",
    message: "Message",
  };

  return labels[fieldName] || fieldName;
}

function getErrorElementId(fieldName) {
  const errorIds = {
    name: "nameError",
    email: "emailError",
    message: "messageError",
  };

  return errorIds[fieldName];
}

function handleFormSubmission(event) {
  event.preventDefault();

  // Validate all required fields
  const form = event.target;
  const requiredFields = form.querySelectorAll(
    "input[required], textarea[required]"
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
  const submitBtn = document.getElementById("sendBtn");
  submitBtn.classList.add("loading");
  submitBtn.disabled = true;
  submitBtn.innerHTML =
    '<i class="fas fa-spinner fa-spin"></i> Sending Message...';

  // Simulate API call delay
  setTimeout(() => {
    processContactForm(form);
  }, 2000);
}

function processContactForm(form) {
  try {
    // Collect form data
    const formData = new FormData(form);
    const contactData = {
      name: formData.get("name"),
      email: formData.get("email"),
      subject: formData.get("subject") || "General Inquiry",
      message: formData.get("message"),
      newsletter: formData.get("newsletter") === "on",
      timestamp: new Date().toISOString(),
      referenceId: generateReferenceId(),
    };

    // In a real application, you would send this data to your backend
    console.log("Contact Data:", contactData);

    // Store contact data locally (for demo purposes)
    localStorage.setItem("lastContactMessage", JSON.stringify(contactData));

    // Reset button state
    const submitBtn = document.getElementById("sendBtn");
    submitBtn.classList.remove("loading");
    submitBtn.disabled = false;
    submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Message';

    // Mark form as submitted
    form.classList.add("form-submitted");

    // Show success modal
    showSuccessModal(contactData);

    // Reset form after short delay
    setTimeout(() => {
      resetForm(form);
    }, 3000);

    // Track form completion (analytics would go here)
    trackContactFormSubmission(contactData);
  } catch (error) {
    console.error("Contact form processing error:", error);
    showNotification(
      "An error occurred while sending your message. Please try again.",
      "error"
    );

    // Reset button state
    const submitBtn = document.getElementById("sendBtn");
    submitBtn.classList.remove("loading");
    submitBtn.disabled = false;
    submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Message';
  }
}

function generateReferenceId() {
  const date = new Date();
  const dateStr = date.toISOString().slice(0, 10).replace(/-/g, "");
  const randomNum = Math.floor(Math.random() * 999) + 100;
  return `#MSG${dateStr}${randomNum}`;
}

function showSuccessModal(contactData) {
  const modal = document.getElementById("successModal");
  const referenceIdElement = document.getElementById("referenceId");

  // Update reference ID
  if (referenceIdElement) {
    referenceIdElement.textContent = contactData.referenceId;
  }

  modal.classList.add("active");

  // Prevent body scroll
  document.body.style.overflow = "hidden";

  // Add animation to success icon
  setTimeout(() => {
    const successIcon = modal.querySelector(".success-icon i");
    successIcon.style.transform = "scale(1.2)";
    setTimeout(() => {
      successIcon.style.transform = "scale(1)";
    }, 200);
  }, 300);
}

function closeSuccessModal() {
  const modal = document.getElementById("successModal");
  modal.classList.remove("active");

  // Restore body scroll
  document.body.style.overflow = "";

  // Scroll to top of page
  window.scrollTo({ top: 0, behavior: "smooth" });
}

function resetForm(form) {
  form.reset();
  form.classList.remove("form-submitted");

  // Clear all validation states
  const inputs = form.querySelectorAll("input, textarea, select");
  inputs.forEach((input) => {
    input.classList.remove("error", "success");
  });

  // Clear all error messages
  const errorMessages = form.querySelectorAll(".error-message");
  errorMessages.forEach((error) => {
    error.classList.remove("show");
    error.textContent = "";
  });

  // Reset character counter
  const charCountElement = document.getElementById("charCount");
  if (charCountElement) {
    charCountElement.textContent = "0";
    charCountElement.parentElement.classList.remove("warning", "error");
  }
}

function trackContactFormSubmission(contactData) {
  // Analytics tracking would go here
  console.log("Contact form submitted:", {
    referenceId: contactData.referenceId,
    subject: contactData.subject,
    email: contactData.email,
    newsletter: contactData.newsletter,
    timestamp: contactData.timestamp,
  });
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

// Handle modal close on outside click
document.addEventListener("click", function (event) {
  const modal = document.getElementById("successModal");
  if (event.target === modal) {
    closeSuccessModal();
  }
});

// Handle escape key for modal
document.addEventListener("keydown", function (event) {
  if (event.key === "Escape") {
    const modal = document.getElementById("successModal");
    if (modal.classList.contains("active")) {
      closeSuccessModal();
    }
  }
});

// Handle page unload warning if form has data
window.addEventListener("beforeunload", function (event) {
  const form = document.getElementById("contactForm");
  const hasData = Array.from(form.querySelectorAll("input, textarea")).some(
    (field) => field.value && field.value.trim() !== ""
  );

  if (
    hasData &&
    !form.dataset.submitted &&
    !form.classList.contains("form-submitted")
  ) {
    event.preventDefault();
    event.returnValue =
      "You have unsaved changes. Are you sure you want to leave?";
    return event.returnValue;
  }
});

// Mark form as submitted when message is sent
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("contactForm");
  form.addEventListener("submit", function () {
    this.dataset.submitted = "true";
  });
});

// Auto-resize textarea based on content
function autoResizeTextarea() {
  const textarea = document.getElementById("message");

  if (textarea) {
    textarea.addEventListener("input", function () {
      this.style.height = "auto";
      this.style.height = Math.min(this.scrollHeight, 300) + "px";
    });
  }
}

// Initialize auto-resize on page load
document.addEventListener("DOMContentLoaded", function () {
  autoResizeTextarea();
});

// Utility functions
function formatDate(date) {
  return new Intl.DateTimeFormat("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  }).format(new Date(date));
}

function sanitizeInput(input) {
  return input.replace(
    /<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/gi,
    ""
  );
}

// Newsletter subscription tracking
function trackNewsletterSubscription(email) {
  console.log("Newsletter subscription:", email);
  // This would typically send to your email marketing service
}

// Form analytics
function trackFormInteraction(action, field) {
  console.log("Form interaction:", {
    action,
    field,
    timestamp: new Date().toISOString(),
  });
}

// Add form interaction tracking
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("contactForm");
  const inputs = form.querySelectorAll("input, textarea, select");

  inputs.forEach((input) => {
    input.addEventListener("focus", function () {
      trackFormInteraction("focus", this.name);
    });

    input.addEventListener("blur", function () {
      if (this.value) {
        trackFormInteraction("complete", this.name);
      }
    });
  });
});

console.log("Contact JavaScript loaded successfully");
