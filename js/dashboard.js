// Dashboard JavaScript
document.addEventListener("DOMContentLoaded", function () {
  // Navigation functionality
  const navLinks = document.querySelectorAll(".sidebar-nav .nav-link");
  const contentSections = document.querySelectorAll(".content-section");
  const sidebarToggle = document.getElementById("sidebarToggle");
  const sidebar = document.querySelector(".sidebar");

  // Handle navigation
  navLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();

      const targetSection = this.getAttribute("data-section");
      showSection(targetSection);

      // Update active nav link
      navLinks.forEach((nl) => nl.classList.remove("active"));
      this.classList.add("active");
    });
  });

  // Sidebar toggle for mobile
  if (sidebarToggle) {
    sidebarToggle.addEventListener("click", function () {
      sidebar.classList.toggle("active");
    });
  }

  // Close sidebar when clicking outside on mobile
  document.addEventListener("click", function (e) {
    if (window.innerWidth <= 768) {
      if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
        sidebar.classList.remove("active");
      }
    }
  });

  // Product form validation
  const productForm = document.querySelector(".product-form");
  if (productForm) {
    productForm.addEventListener("submit", function (e) {
      if (!validateProductForm()) {
        e.preventDefault();
      }
    });
  }

  // Handle file upload preview
  const imageInput = document.getElementById("product_image");
  if (imageInput) {
    imageInput.addEventListener("change", function () {
      previewImage(this);
    });
  }

  // Initialize page
  initializePage();
});

// Show specific section
function showSection(sectionId) {
  const contentSections = document.querySelectorAll(".content-section");

  contentSections.forEach((section) => {
    section.classList.remove("active");
  });

  const targetSection = document.getElementById(sectionId);
  if (targetSection) {
    targetSection.classList.add("active");
    updatePageTitle(sectionId);
  }
}

// Update page title based on active section
function updatePageTitle(sectionId) {
  const pageTitle = document.querySelector(".page-title");
  const titles = {
    dashboard: "Seller Dashboard",
    products: "My Products",
    "add-product": "Add New Product",
    orders: "Orders",
    profile: "Profile Settings",
  };

  if (pageTitle && titles[sectionId]) {
    pageTitle.textContent = titles[sectionId];
  }
}

// Initialize page based on URL hash or default
function initializePage() {
  const hash = window.location.hash.replace("#", "");
  const validSections = [
    "dashboard",
    "products",
    "add-product",
    "orders",
    "profile",
  ];

  if (hash && validSections.includes(hash)) {
    showSection(hash);
    // Update active nav
    const targetLink = document.querySelector(`[data-section="${hash}"]`);
    if (targetLink) {
      document
        .querySelectorAll(".sidebar-nav .nav-link")
        .forEach((link) => link.classList.remove("active"));
      targetLink.classList.add("active");
    }
  } else {
    showSection("dashboard");
  }
}

// Validate product form
function validateProductForm() {
  const requiredFields = [
    "product_name",
    "category_id",
    "price",
    "stock_quantity",
  ];

  let isValid = true;

  requiredFields.forEach((fieldId) => {
    const field = document.getElementById(fieldId);
    if (field && !field.value.trim()) {
      showFieldError(field, "This field is required");
      isValid = false;
    } else if (field) {
      clearFieldError(field);
    }
  });

  // Validate price
  const priceField = document.getElementById("price");
  if (priceField && parseFloat(priceField.value) <= 0) {
    showFieldError(priceField, "Price must be greater than 0");
    isValid = false;
  }

  // Validate stock quantity
  const stockField = document.getElementById("stock_quantity");
  if (stockField && parseInt(stockField.value) < 0) {
    showFieldError(stockField, "Stock quantity cannot be negative");
    isValid = false;
  }

  return isValid;
}

// Show field error
function showFieldError(field, message) {
  clearFieldError(field);

  field.style.borderColor = "#e53e3e";
  field.style.backgroundColor = "#fed7d7";

  const errorDiv = document.createElement("div");
  errorDiv.className = "field-error";
  errorDiv.style.color = "#c53030";
  errorDiv.style.fontSize = "12px";
  errorDiv.style.marginTop = "5px";
  errorDiv.textContent = message;

  field.parentNode.appendChild(errorDiv);
}

// Clear field error
function clearFieldError(field) {
  field.style.borderColor = "#e2e8f0";
  field.style.backgroundColor = "#f7fafc";

  const existingError = field.parentNode.querySelector(".field-error");
  if (existingError) {
    existingError.remove();
  }
}

// Preview uploaded image
function previewImage(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();

    reader.onload = function (e) {
      // Remove existing preview
      const existingPreview = document.querySelector(".image-preview");
      if (existingPreview) {
        existingPreview.remove();
      }

      // Create new preview
      const previewDiv = document.createElement("div");
      previewDiv.className = "image-preview";
      previewDiv.style.marginTop = "10px";

      const img = document.createElement("img");
      img.src = e.target.result;
      img.style.maxWidth = "200px";
      img.style.maxHeight = "200px";
      img.style.borderRadius = "8px";
      img.style.objectFit = "cover";
      img.style.border = "2px solid #e2e8f0";

      previewDiv.appendChild(img);
      input.parentNode.appendChild(previewDiv);
    };

    reader.readAsDataURL(input.files[0]);
  }
}

// Reset form
function resetForm() {
  const form = document.querySelector(".product-form");
  if (form) {
    form.reset();

    // Clear any error messages
    const errorMessages = form.querySelectorAll(".field-error");
    errorMessages.forEach((error) => error.remove());

    // Reset field styles
    const fields = form.querySelectorAll("input, select, textarea");
    fields.forEach((field) => clearFieldError(field));

    // Remove image preview
    const imagePreview = form.querySelector(".image-preview");
    if (imagePreview) {
      imagePreview.remove();
    }
  }
}

// Edit product (placeholder function)
function editProduct(productId) {
  alert(
    `Edit product functionality will be implemented soon. Product ID: ${productId}`
  );
}

// Delete product (placeholder function)
function deleteProduct(productId) {
  if (
    confirm(
      "Are you sure you want to delete this product? This action cannot be undone."
    )
  ) {
    // In a real application, you would make an AJAX call to delete the product
    alert(
      `Delete product functionality will be implemented soon. Product ID: ${productId}`
    );
  }
}

// Show notification
function showNotification(message, type = "success") {
  const notification = document.createElement("div");
  notification.className = `notification notification-${type}`;

  // Define colors for different notification types
  let backgroundColor, textColor, borderColor;

  switch (type) {
    case "success":
      backgroundColor = "#c6f6d5";
      textColor = "#22543d";
      borderColor = "#9ae6b4";
      break;
    case "error":
      backgroundColor = "#fed7d7";
      textColor = "#c53030";
      borderColor = "#feb2b2";
      break;
    case "info":
      backgroundColor = "#bee3f8";
      textColor = "#2a69ac";
      borderColor = "#90cdf4";
      break;
    default:
      backgroundColor = "#c6f6d5";
      textColor = "#22543d";
      borderColor = "#9ae6b4";
  }

  notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${backgroundColor};
        color: ${textColor};
        padding: 15px 20px;
        border-radius: 8px;
        border: 1px solid ${borderColor};
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        z-index: 9999;
        font-size: 14px;
        font-weight: 500;
        animation: slideInRight 0.3s ease;
    `;
  notification.textContent = message;

  document.body.appendChild(notification);

  setTimeout(() => {
    notification.style.animation = "slideOutRight 0.3s ease";
    setTimeout(() => {
      if (notification.parentNode) {
        notification.parentNode.removeChild(notification);
      }
    }, 300);
  }, 3000);
}

// Check for URL parameters and show notifications
function checkForNotifications() {
  const urlParams = new URLSearchParams(window.location.search);

  if (urlParams.get("success")) {
    const successType = urlParams.get("success");
    const messages = {
      product_added: "Product added successfully!",
      product_updated: "Product updated successfully!",
      product_deleted: "Product deleted successfully!",
    };

    if (messages[successType]) {
      showNotification(messages[successType], "success");
    }
  }

  if (urlParams.get("error")) {
    const errorType = urlParams.get("error");
    const messages = {
      missing_fields: "Please fill in all required fields.",
      product_add_failed: "Failed to add product. Please try again.",
      database_error: "Database error occurred. Please try again.",
      access_denied: "Access denied.",
    };

    if (messages[errorType]) {
      showNotification(messages[errorType], "error");
    }
  }

  // Clean URL
  if (urlParams.get("success") || urlParams.get("error")) {
    const cleanUrl = window.location.pathname + window.location.hash;
    window.history.replaceState({}, document.title, cleanUrl);
  }
}

// Add CSS animations for notifications
const style = document.createElement("style");
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Initialize notifications check
document.addEventListener("DOMContentLoaded", checkForNotifications);

// Order Management Functions

// View order details
function viewOrderDetails(orderId) {
  // In a real application, this would open a modal or navigate to a detailed view
  alert(
    `View order details functionality will be implemented soon. Order ID: ${orderId}`
  );

  // Placeholder for future modal implementation
  /*
  const modal = document.getElementById('orderDetailsModal');
  if (modal) {
    // Fetch order details via AJAX
    fetchOrderDetails(orderId).then(orderData => {
      populateOrderModal(orderData);
      modal.style.display = 'block';
    });
  }
  */
}

// Update order status
function updateOrderStatus(orderId, currentStatus) {
  const statuses = [
    "pending",
    "processing",
    "shipped",
    "delivered",
    "cancelled",
  ];

  // Create status selection modal
  const newStatus = prompt(
    `Current status: ${currentStatus}\nEnter new status (${statuses.join(
      ", "
    )}):`
  );

  if (newStatus && statuses.includes(newStatus.toLowerCase())) {
    const normalizedStatus = newStatus.toLowerCase();

    if (
      confirm(
        `Update order #${orderId} status from "${currentStatus}" to "${normalizedStatus}"?`
      )
    ) {
      // Show loading state
      showNotification("Updating order status...", "info");

      // Make AJAX call to update status
      fetch("update-order-status.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({
          order_id: orderId,
          status: normalizedStatus,
        }),
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            showNotification("Order status updated successfully!", "success");

            // Update the status badge in the table
            updateStatusBadgeInTable(orderId, normalizedStatus);

            // Optionally refresh the orders table or update stats
            updateOrdersSummary();
          } else {
            showNotification(
              data.message || "Failed to update order status",
              "error"
            );
          }
        })
        .catch((error) => {
          console.error("Error updating order status:", error);
          showNotification(
            "An error occurred while updating order status",
            "error"
          );
        });
    }
  } else if (newStatus !== null) {
    showNotification("Invalid status. Please enter a valid status.", "error");
  }
}

// Filter orders
function filterOrders() {
  const statusFilter = document.getElementById("statusFilter");
  const dateFilter = document.getElementById("dateFilter");

  if (!statusFilter || !dateFilter) return;

  const selectedStatus = statusFilter.value;
  const selectedDate = dateFilter.value;

  const orderRows = document.querySelectorAll(".orders-table tbody tr");

  orderRows.forEach((row) => {
    let showRow = true;

    // Filter by status
    if (selectedStatus !== "all") {
      const statusBadge = row.querySelector(".status-badge");
      if (
        statusBadge &&
        !statusBadge.classList.contains(`status-${selectedStatus}`)
      ) {
        showRow = false;
      }
    }

    // Filter by date (placeholder - would need actual date comparison)
    if (selectedDate !== "all") {
      // This would need actual date comparison logic
      // For now, just a placeholder
    }

    row.style.display = showRow ? "" : "none";
  });

  // Update order count
  updateOrderCount();
}

// Update visible order count
function updateOrderCount() {
  const visibleRows = document.querySelectorAll(
    '.orders-table tbody tr:not([style*="display: none"])'
  );
  const countElement = document.querySelector(".orders-count");

  if (countElement) {
    countElement.textContent = `Showing ${visibleRows.length} orders`;
  }
}

// Refresh orders table (placeholder for AJAX refresh)
function refreshOrdersTable() {
  // In a real application, this would reload the orders via AJAX
  console.log("Refreshing orders table...");
  showNotification("Orders refreshed!", "success");
}

// Initialize order filters
function initializeOrderFilters() {
  const statusFilter = document.getElementById("statusFilter");
  const dateFilter = document.getElementById("dateFilter");

  if (statusFilter) {
    statusFilter.addEventListener("change", filterOrders);
  }

  if (dateFilter) {
    dateFilter.addEventListener("change", filterOrders);
  }
}

// Export orders (placeholder function)
function exportOrders() {
  alert("Export orders functionality will be implemented soon.");

  // Placeholder for future CSV/Excel export
  /*
  const orders = getVisibleOrders();
  const csv = convertToCSV(orders);
  downloadCSV(csv, 'orders.csv');
  */
}

// Order statistics calculation
function calculateOrderStats() {
  const orderRows = document.querySelectorAll(".orders-table tbody tr");
  const stats = {
    total: orderRows.length,
    pending: 0,
    processing: 0,
    shipped: 0,
    delivered: 0,
    cancelled: 0,
    totalRevenue: 0,
  };

  orderRows.forEach((row) => {
    const statusBadge = row.querySelector(".status-badge");
    const totalCell = row.querySelector("[data-total]");

    if (statusBadge) {
      const status = statusBadge.textContent.toLowerCase().trim();
      if (stats.hasOwnProperty(status)) {
        stats[status]++;
      }
    }

    if (totalCell) {
      const total = parseFloat(totalCell.getAttribute("data-total")) || 0;
      stats.totalRevenue += total;
    }
  });

  return stats;
}

// Update orders summary
function updateOrdersSummary() {
  const stats = calculateOrderStats();

  // Update summary cards if they exist
  const summaryCards = document.querySelectorAll(".summary-card");
  if (summaryCards.length >= 4) {
    summaryCards[0].querySelector(".summary-number").textContent = stats.total;
    summaryCards[1].querySelector(".summary-number").textContent =
      stats.pending;
    summaryCards[2].querySelector(".summary-number").textContent =
      stats.processing;
    summaryCards[3].querySelector(
      ".summary-number"
    ).textContent = `$${stats.totalRevenue.toFixed(2)}`;
  }
}

// Initialize order management when DOM is loaded
document.addEventListener("DOMContentLoaded", function () {
  initializeOrderFilters();
  updateOrdersSummary();
  updateOrderCount();
});

// Utility function to format currency
function formatCurrency(amount) {
  return `$${parseFloat(amount).toFixed(2)}`;
}

// Utility function to format date
function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
  });
}

// Search orders functionality
function searchOrders() {
  const searchInput = document.getElementById("orderSearch");
  if (!searchInput) return;

  const searchTerm = searchInput.value.toLowerCase();
  const orderRows = document.querySelectorAll(".orders-table tbody tr");

  orderRows.forEach((row) => {
    const orderId = row
      .querySelector("td:first-child")
      .textContent.toLowerCase();
    const customerName = row
      .querySelector("td:nth-child(2)")
      .textContent.toLowerCase();

    const isMatch =
      orderId.includes(searchTerm) || customerName.includes(searchTerm);
    row.style.display = isMatch ? "" : "none";
  });

  updateOrderCount();
}

// Update status badge in table after successful update
function updateStatusBadgeInTable(orderId, newStatus) {
  const orderRows = document.querySelectorAll(".orders-table tbody tr");

  orderRows.forEach((row) => {
    const orderIdCell = row.querySelector("td:first-child");
    if (orderIdCell && orderIdCell.textContent.includes(orderId)) {
      const statusBadge = row.querySelector(".status-badge");
      if (statusBadge) {
        // Remove old status classes
        statusBadge.className = "status-badge";
        // Add new status class
        statusBadge.classList.add(`status-${newStatus}`);
        // Update text
        statusBadge.textContent =
          newStatus.charAt(0).toUpperCase() + newStatus.slice(1);

        // Update row data attribute
        row.setAttribute("data-status", newStatus);

        // Add a brief highlight effect
        row.style.backgroundColor = "#f0fdf4";
        setTimeout(() => {
          row.style.backgroundColor = "";
        }, 2000);
      }
      return; // Exit loop once found
    }
  });
}
