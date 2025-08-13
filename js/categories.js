// Categories Page JavaScript
document.addEventListener("DOMContentLoaded", function () {
  // Global variables
  let currentView = "grid";
  let currentSort = "default";
  let currentFilters = {
    category: ["all"],
    priceMin: null,
    priceMax: null,
    search: "",
  };

  // DOM elements
  const searchInput = document.getElementById("searchInput");
  const sidebarToggle = document.getElementById("sidebarToggle");
  const sidebarContent = document.getElementById("sidebarContent");
  const productsGrid = document.getElementById("productsGrid");
  const resultsCount = document.getElementById("resultsCount");
  const minPriceInput = document.getElementById("minPrice");
  const maxPriceInput = document.getElementById("maxPrice");

  // Initialize page
  init();

  function init() {
    setupEventListeners();
    updateProductDisplay();
    updateResultsCount();
  }

  // Event Listeners
  function setupEventListeners() {
    // Search functionality
    if (searchInput) {
      searchInput.addEventListener("input", debounce(handleSearch, 300));
      searchInput.addEventListener("keypress", function (e) {
        if (e.key === "Enter") {
          handleSearch();
        }
      });
    }

    // Sidebar toggle for mobile
    if (sidebarToggle && sidebarContent) {
      sidebarToggle.addEventListener("click", function () {
        sidebarContent.classList.toggle("active");
      });
    }

    // Price filter inputs
    if (minPriceInput) {
      minPriceInput.addEventListener("change", function () {
        currentFilters.priceMin = parseFloat(this.value) || null;
      });
    }

    if (maxPriceInput) {
      maxPriceInput.addEventListener("change", function () {
        currentFilters.priceMax = parseFloat(this.value) || null;
      });
    }

    // Filter buttons
    const filterButtons = document.querySelectorAll(".filter-btn");
    filterButtons.forEach((btn) => {
      btn.addEventListener("click", function () {
        filterButtons.forEach((b) => b.classList.remove("active"));
        this.classList.add("active");
      });
    });

    // View buttons
    const viewButtons = document.querySelectorAll(".view-btn");
    viewButtons.forEach((btn) => {
      btn.addEventListener("click", function () {
        viewButtons.forEach((b) => b.classList.remove("active"));
        this.classList.add("active");
      });
    });
  }

  // Search functionality
  function handleSearch() {
    const searchTerm = searchInput.value.toLowerCase().trim();
    currentFilters.search = searchTerm;
    updateProductDisplay();
    updateResultsCount();
  }

  // Global search function (called from search button)
  window.performSearch = function () {
    handleSearch();
  };

  // Category filtering
  window.filterByCategory = function () {
    const checkboxes = document.querySelectorAll(
      '.category-item input[type="checkbox"]:checked'
    );
    const selectedCategories = Array.from(checkboxes).map((cb) => cb.value);

    // If "all" is selected or no categories selected, show all
    if (selectedCategories.includes("all") || selectedCategories.length === 0) {
      currentFilters.category = ["all"];
      // Uncheck other categories if "all" is selected
      if (selectedCategories.includes("all")) {
        document
          .querySelectorAll('.category-item input[type="checkbox"]')
          .forEach((cb) => {
            if (cb.value !== "all") cb.checked = false;
          });
      }
    } else {
      currentFilters.category = selectedCategories;
      // Uncheck "all" if other categories are selected
      const allCheckbox = document.querySelector(
        '.category-item input[value="all"]'
      );
      if (allCheckbox) allCheckbox.checked = false;
    }

    updateProductDisplay();
    updateResultsCount();
  };

  // Price filtering
  window.filterByPrice = function () {
    const minPrice = parseFloat(minPriceInput.value) || null;
    const maxPrice = parseFloat(maxPriceInput.value) || null;

    currentFilters.priceMin = minPrice;
    currentFilters.priceMax = maxPrice;

    updateProductDisplay();
    updateResultsCount();

    showNotification("Price filter applied", "success");
  };

  // Sort products
  window.sortProducts = function (sortType) {
    currentSort = sortType;
    updateProductDisplay();

    // Update active filter button
    document.querySelectorAll(".filter-btn").forEach((btn) => {
      btn.classList.remove("active");
    });

    event.target.classList.add("active");
  };

  // Change view (grid/list)
  window.changeView = function (viewType) {
    currentView = viewType;

    if (viewType === "list") {
      productsGrid.classList.add("list-view");
    } else {
      productsGrid.classList.remove("list-view");
    }

    // Update active view button
    document.querySelectorAll(".view-btn").forEach((btn) => {
      btn.classList.remove("active");
    });

    event.target.classList.add("active");
  };

  // Update product display based on filters and sorting
  function updateProductDisplay() {
    const productCards = document.querySelectorAll(".product-card");
    let visibleProducts = [];

    productCards.forEach((card) => {
      const category = card.dataset.category;
      const price = parseFloat(card.dataset.price);
      const name = card.dataset.name;

      let isVisible = true;

      // Category filter
      if (
        !currentFilters.category.includes("all") &&
        !currentFilters.category.includes(category)
      ) {
        isVisible = false;
      }

      // Price filter
      if (currentFilters.priceMin !== null && price < currentFilters.priceMin) {
        isVisible = false;
      }
      if (currentFilters.priceMax !== null && price > currentFilters.priceMax) {
        isVisible = false;
      }

      // Search filter
      if (currentFilters.search && !name.includes(currentFilters.search)) {
        const productName = card.querySelector("h4").textContent.toLowerCase();
        const productDesc = card
          .querySelector(".product-description")
          .textContent.toLowerCase();
        if (
          !productName.includes(currentFilters.search) &&
          !productDesc.includes(currentFilters.search)
        ) {
          isVisible = false;
        }
      }

      if (isVisible) {
        card.style.display = "block";
        visibleProducts.push(card);
      } else {
        card.style.display = "none";
      }
    });

    // Sort visible products
    sortVisibleProducts(visibleProducts);

    // Update empty state
    updateEmptyState(visibleProducts.length);
  }

  // Sort visible products
  function sortVisibleProducts(products) {
    const container = productsGrid;

    products.sort((a, b) => {
      const priceA = parseFloat(a.dataset.price);
      const priceB = parseFloat(b.dataset.price);
      const nameA = a.dataset.name;
      const nameB = b.dataset.name;

      switch (currentSort) {
        case "price-low":
          return priceA - priceB;
        case "price-high":
          return priceB - priceA;
        case "name":
          return nameA.localeCompare(nameB);
        default:
          return 0; // Keep original order
      }
    });

    // Reorder DOM elements
    products.forEach((product) => {
      container.appendChild(product);
    });
  }

  // Update results count
  function updateResultsCount() {
    const visibleProducts = document.querySelectorAll(
      '.product-card[style*="display: block"], .product-card:not([style*="display: none"])'
    ).length;

    if (resultsCount) {
      resultsCount.textContent = visibleProducts;
    }

    // Update category counts
    updateCategoryCounts();
  }

  // Update category counts in sidebar
  function updateCategoryCounts() {
    const categories = ["clothing", "food", "toys", "sanitation"];

    categories.forEach((category) => {
      const count = document.querySelectorAll(
        `.product-card[data-category="${category}"][style*="display: block"], .product-card[data-category="${category}"]:not([style*="display: none"])`
      ).length;
      const countElement = document.getElementById(`count-${category}`);
      if (countElement) {
        countElement.textContent = count;
      }
    });

    // Update total count
    const totalCount = document.querySelectorAll(
      '.product-card[style*="display: block"], .product-card:not([style*="display: none"])'
    ).length;
    const totalCountElement = document.getElementById("count-all");
    if (totalCountElement) {
      totalCountElement.textContent = totalCount;
    }
  }

  // Update empty state
  function updateEmptyState(productCount) {
    let emptyState = document.querySelector(".no-results");

    if (productCount === 0) {
      if (!emptyState) {
        emptyState = document.createElement("div");
        emptyState.className = "no-results";
        emptyState.innerHTML = `
                    <i class="fas fa-search"></i>
                    <h3>No products found</h3>
                    <p>Try adjusting your search criteria or filters</p>
                `;
        productsGrid.appendChild(emptyState);
      }
    } else {
      if (emptyState) {
        emptyState.remove();
      }
    }
  }

  // Quick view functionality
  window.quickView = function (productId) {
    showNotification(`Quick view for product ${productId}`, "info");
    // Here you would typically open a modal with product details
    console.log(`Quick view product: ${productId}`);
  };

  // View product functionality (from main script.js)
  window.viewProduct = function (productId) {
    showNotification(`Viewing product ${productId}...`, "info");
    // Here you would typically navigate to product detail page
    console.log(`View product: ${productId}`);
  };

  // Utility function for debouncing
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

  // Clear all filters
  window.clearAllFilters = function () {
    // Reset checkboxes
    document
      .querySelectorAll('.category-item input[type="checkbox"]')
      .forEach((cb) => {
        cb.checked = cb.value === "all";
      });

    // Reset price inputs
    if (minPriceInput) minPriceInput.value = "";
    if (maxPriceInput) maxPriceInput.value = "";

    // Reset search
    if (searchInput) searchInput.value = "";

    // Reset filters
    currentFilters = {
      category: ["all"],
      priceMin: null,
      priceMax: null,
      search: "",
    };

    // Reset sort
    currentSort = "default";
    document.querySelectorAll(".filter-btn").forEach((btn) => {
      btn.classList.remove("active");
    });
    document
      .querySelector('.filter-btn[onclick*="default"]')
      .classList.add("active");

    updateProductDisplay();
    updateResultsCount();

    showNotification("All filters cleared", "success");
  };

  // Add clear filters button
  const clearFiltersBtn = document.createElement("button");
  clearFiltersBtn.textContent = "Clear All Filters";
  clearFiltersBtn.className = "btn btn-outline btn-sm";
  clearFiltersBtn.onclick = clearAllFilters;
  clearFiltersBtn.style.marginTop = "1rem";

  const sidebarContentElement = document.querySelector(".sidebar-content");
  if (sidebarContentElement) {
    sidebarContentElement.appendChild(clearFiltersBtn);
  }

  // Pagination functionality (basic implementation)
  let currentPage = 1;
  const itemsPerPage = 12;

  window.goToPage = function (page) {
    currentPage = page;
    updatePagination();

    // Scroll to top of products
    document.querySelector(".products-main").scrollIntoView({
      behavior: "smooth",
      block: "start",
    });
  };

  function updatePagination() {
    const visibleProducts = document.querySelectorAll(
      '.product-card[style*="display: block"], .product-card:not([style*="display: none"])'
    );
    const totalPages = Math.ceil(visibleProducts.length / itemsPerPage);

    // Hide/show products based on current page
    visibleProducts.forEach((product, index) => {
      const shouldShow =
        index >= (currentPage - 1) * itemsPerPage &&
        index < currentPage * itemsPerPage;
      product.style.display = shouldShow ? "block" : "none";
    });

    // Update pagination buttons (basic implementation)
    const pageButtons = document.querySelectorAll(
      ".page-btn:not(.prev-btn):not(.next-btn)"
    );
    pageButtons.forEach((btn, index) => {
      btn.classList.toggle("active", index + 1 === currentPage);
    });

    // Update prev/next buttons
    const prevBtn = document.querySelector(".prev-btn");
    const nextBtn = document.querySelector(".next-btn");

    if (prevBtn) prevBtn.disabled = currentPage === 1;
    if (nextBtn) nextBtn.disabled = currentPage === totalPages;
  }

  // Keyboard shortcuts
  document.addEventListener("keydown", function (e) {
    // Focus search with Ctrl+K or Cmd+K
    if ((e.ctrlKey || e.metaKey) && e.key === "k") {
      e.preventDefault();
      if (searchInput) {
        searchInput.focus();
      }
    }

    // Clear filters with Ctrl+R or Cmd+R (prevent default page reload)
    if ((e.ctrlKey || e.metaKey) && e.key === "r" && e.shiftKey) {
      e.preventDefault();
      clearAllFilters();
    }
  });

  // Add keyboard shortcut hints
  if (searchInput) {
    searchInput.placeholder += " (Ctrl+K)";
  }

  console.log("Categories page initialized successfully!");
});

// Export utility functions for use in other scripts
window.CategoryUtils = {
  updateProductDisplay: function () {
    // Implementation would be moved here for external access
  },
  getCurrentFilters: function () {
    return currentFilters;
  },
};
