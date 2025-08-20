// Products Functionality - COSCA Restaurant
// This file contains all the JavaScript functionality for the products page

// Global variables
const categories = [
  "All",
  "Main Courses",
  "Appetizers",
  "Beverages",
  "Desserts",
];
let currentCategory = "All";
let currentPage = 1;

// Intersection Observer for scroll animations
const observerOptions = {
  threshold: 0.1,
  rootMargin: "0px 0px -50px 0px",
};
const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      entry.target.classList.add("show");
    } else {
      entry.target.classList.remove("show");
    }
  });
}, observerOptions);

// Modal elements
let modal, backdrop, yesBtn, noBtn;
const blurTargets = [];

// Initialize the page
document.addEventListener("DOMContentLoaded", function () {
  initializePage();
  setupModal();
  setupEventListeners();
});

function initializePage() {
  // Observe all fade-in-up elements
  document.querySelectorAll(".fade-in-up").forEach((el, i) => {
    observer.observe(el);
    el.style.transitionDelay = `${Math.floor(i / 2) * 0.1}s`;
  });
  
  // Add enhanced hover effects
  document.querySelectorAll(".product-card").forEach((card) => {
    card.addEventListener("mouseenter", () => {
      card.style.willChange = "transform";
    });
    card.addEventListener("mouseleave", () => {
      card.style.willChange = "auto";
    });
  });

  // Initialize modal elements
  modal = document.querySelector(".modal");
  backdrop = document.querySelector(".modal-backdrop");
  yesBtn = document.querySelector(".modal-btn-yes");
  noBtn = document.querySelector(".modal-btn-no");
  
  // Initialize blur targets
  blurTargets.push(
    document.body.querySelector(".hero-section"),
    document.body.querySelector(".browse-section"),
    document.body.querySelector(".content")
  );

  // Initial render
  renderCategories();
  fetchProducts();
}

function setupModal() {
  if (!modal || !backdrop || !yesBtn || !noBtn) return;

  // Attach modal to all Add to Cart buttons
  document.querySelectorAll(".product-details button").forEach(function (button) {
    button.addEventListener("click", function (event) {
      event.preventDefault();
      openModal();
    });
  });

  // Modal button handlers
  yesBtn.addEventListener("click", function () {
    closeModal();
    window.location.href = "view/loginpage.php";
  });
  
  noBtn.addEventListener("click", function () {
    closeModal();
  });
  
  backdrop.addEventListener("click", closeModal);
  
  // ESC key closes modal
  document.addEventListener("keydown", function (e) {
    if (
      modal.style.display === "flex" &&
      (e.key === "Escape" || e.key === "Esc")
    ) {
      closeModal();
    }
  });
}

function setupEventListeners() {
  // Smooth scroll for CTA button
  const ctaBtn = document.querySelector(".cta-btn");
  if (ctaBtn) {
    ctaBtn.addEventListener("click", function (e) {
      e.preventDefault();
      const menuElement = document.querySelector("#menu");
      if (menuElement) {
        menuElement.scrollIntoView({
          behavior: "smooth",
          block: "start",
        });
      }
    });
  }
}

// Modal functions
function openModal() {
  if (!modal || !backdrop) return;
  
  modal.style.display = "flex";
  backdrop.style.display = "block";
  blurTargets.forEach((el) => el && el.classList.add("blurred"));
  if (yesBtn) yesBtn.focus();
  document.body.style.overflow = "hidden";
}

function closeModal() {
  if (!modal || !backdrop) return;
  
  modal.style.display = "none";
  backdrop.style.display = "none";
  blurTargets.forEach((el) => el && el.classList.remove("blurred"));
  document.body.style.overflow = "";
}

// Category functions
function renderCategories() {
  const list = document.getElementById("categoryList");
  if (!list) return;

  const categoryIcons = {
    "All": "restaurant-outline",
    "Main Courses": "restaurant-outline",
    "Appetizers": "wine-outline",
    "Beverages": "cafe-outline",
    "Desserts": "ice-cream-outline"
  };
  
  list.innerHTML = categories
    .map(
      (cat) =>
        `<li><button class="category-btn${
          cat === currentCategory ? " active" : ""
        }" onclick="selectCategory('${cat}')">
          <span>${cat}</span>
          ${cat === currentCategory ? '<ion-icon name="checkmark-circle" class="check-icon"></ion-icon>' : ''}
        </button></li>`
    )
    .join("");
}

function selectCategory(cat) {
  currentCategory = cat;
  currentPage = 1;
  renderCategories();
  
  // Show sample content for categories if no API data
  if (cat !== "All") {
    showSampleContent(cat);
  } else {
    fetchProducts();
  }
}

function showSampleContent(category) {
  const grid = document.getElementById("productsGrid");
  const categoryHeader = document.getElementById("categoryHeader");
  const categoryTitle = document.getElementById("categoryTitle");
  const categoryDescription = document.getElementById("categoryDescription");
  const sampleProducts = getSampleProducts(category);
  
  if (!grid) return;
  
  // Show category header
  if (categoryHeader && categoryTitle && categoryDescription) {
    categoryHeader.classList.remove("hidden");
    categoryTitle.textContent = category;
    categoryDescription.textContent = getCategoryDescription(category);
  }
  
  grid.innerHTML = sampleProducts
    .map(
      (product) => `
    <div class="product-list-card sample-product">
      <div class="product-image">
        <img src="${product.image}" alt="${product.name}" onerror="this.src='./assets/images/brokenImage.png'" />
      </div>
      <div class="product-details">
        <div>
          <h2 class="text-xl font-bold text-brandgreen mb-1">${product.name}</h2>
          <div class="text-gray-700 text-sm mb-2">${product.category} • &#8369;${product.price.toLocaleString()}</div>
          <div class="text-gray-600 text-sm mb-2">${product.description}</div>
          <div class="product-tags">
            ${product.tags.map(tag => `<span class="product-tag">${tag}</span>`).join("")}
          </div>
        </div>
        <div class="product-actions mt-4">
          <button class="bg-brandgreen text-white px-5 py-2 rounded-full font-semibold hover:bg-brandorange transition">Add to Cart</button>
        </div>
      </div>
      <div class="product-rating">
        <div class="rating-badge">${product.rating}</div>
        <div class="review-count">${product.reviews}</div>
      </div>
    </div>
  `
    )
    .join("");
    
  // Re-attach modal to new buttons
  document.querySelectorAll(".product-details button").forEach(function (button) {
    button.addEventListener("click", function (event) {
      event.preventDefault();
      openModal();
    });
  });
}

function getSampleProducts(category) {
  const sampleData = {
    "Main Courses": [
      {
        name: "Grilled Salmon with Herbs",
        category: "Main Courses",
        price: 850,
        description: "Fresh Atlantic salmon grilled to perfection with aromatic herbs and lemon butter sauce.",
        tags: ["Seafood", "Healthy", "Gluten-free"],
        rating: "4.8",
        reviews: "89 reviews",
        image: "./assets/images/sample-salmon.jpg"
      },
      {
        name: "Beef Tenderloin Steak",
        category: "Main Courses", 
        price: 1200,
        description: "Premium grade beef tenderloin, char-grilled and served with roasted vegetables.",
        tags: ["Beef", "Premium", "Signature"],
        rating: "4.9",
        reviews: "156 reviews",
        image: "./assets/images/sample-steak.jpg"
      },
      {
        name: "Chicken Marsala",
        category: "Main Courses",
        price: 680,
        description: "Tender chicken breast in rich Marsala wine sauce with mushrooms and herbs.",
        tags: ["Chicken", "Italian", "Wine sauce"],
        rating: "4.7",
        reviews: "203 reviews",
        image: "./assets/images/sample-chicken.jpg"
      }
    ],
    "Appetizers": [
      {
        name: "Bruschetta al Pomodoro",
        category: "Appetizers",
        price: 280,
        description: "Toasted bread topped with fresh tomatoes, basil, and extra virgin olive oil.",
        tags: ["Italian", "Vegetarian", "Fresh"],
        rating: "4.6",
        reviews: "134 reviews",
        image: "./assets/images/sample-bruschetta.jpg"
      },
      {
        name: "Crispy Calamari",
        category: "Appetizers",
        price: 420,
        description: "Lightly battered and fried calamari rings served with tangy marinara sauce.",
        tags: ["Seafood", "Crispy", "Popular"],
        rating: "4.5",
        reviews: "98 reviews",
        image: "./assets/images/sample-calamari.jpg"
      },
      {
        name: "Spinach Artichoke Dip",
        category: "Appetizers",
        price: 320,
        description: "Creamy blend of spinach, artichokes, and melted cheese with toasted bread.",
        tags: ["Vegetarian", "Creamy", "Shareable"],
        rating: "4.4",
        reviews: "76 reviews",
        image: "./assets/images/sample-dip.jpg"
      }
    ],
    "Beverages": [
      {
        name: "Fresh Fruit Smoothie",
        category: "Beverages",
        price: 180,
        description: "Blend of seasonal fruits with yogurt and honey, served chilled.",
        tags: ["Healthy", "Fresh", "Refreshing"],
        rating: "4.7",
        reviews: "112 reviews",
        image: "./assets/images/sample-smoothie.jpg"
      },
      {
        name: "Espresso Macchiato",
        category: "Beverages",
        price: 120,
        description: "Rich espresso topped with a dollop of steamed milk foam.",
        tags: ["Coffee", "Strong", "Italian"],
        rating: "4.8",
        reviews: "89 reviews",
        image: "./assets/images/sample-espresso.jpg"
      },
      {
        name: "Iced Green Tea",
        category: "Beverages",
        price: 95,
        description: "Premium green tea leaves brewed and served over ice with lemon.",
        tags: ["Tea", "Healthy", "Refreshing"],
        rating: "4.6",
        reviews: "67 reviews",
        image: "./assets/images/sample-tea.jpg"
      }
    ],
    "Desserts": [
      {
        name: "Tiramisu Classico",
        category: "Desserts",
        price: 280,
        description: "Classic Italian dessert with layers of coffee-soaked ladyfingers and mascarpone cream.",
        tags: ["Italian", "Coffee", "Creamy"],
        rating: "4.9",
        reviews: "145 reviews",
        image: "./assets/images/sample-tiramisu.jpg"
      },
      {
        name: "Chocolate Lava Cake",
        category: "Desserts",
        price: 320,
        description: "Warm chocolate cake with molten center, served with vanilla ice cream.",
        tags: ["Chocolate", "Warm", "Decadent"],
        rating: "4.8",
        reviews: "178 reviews",
        image: "./assets/images/sample-lava-cake.jpg"
      },
      {
        name: "New York Cheesecake",
        category: "Desserts",
        price: 260,
        description: "Creamy cheesecake with graham cracker crust and berry compote.",
        tags: ["Classic", "Creamy", "Berry"],
        rating: "4.7",
        reviews: "92 reviews",
        image: "./assets/images/sample-cheesecake.jpg"
      }
    ]
  };
  
  return sampleData[category] || [];
}

function getCategoryDescription(category) {
  const descriptions = {
    "Main Courses": "Discover our signature main dishes, carefully crafted with premium ingredients and expert culinary techniques.",
    "Appetizers": "Start your dining experience with our selection of delicious appetizers, perfect for sharing or enjoying solo.",
    "Beverages": "Quench your thirst with our refreshing selection of hot and cold beverages, from classic coffee to fresh smoothies.",
    "Desserts": "End your meal on a sweet note with our decadent desserts, each one a perfect blend of flavors and textures."
  };
  return descriptions[category] || "";
}

// API functions
function fetchProducts() {
  // Hide category header for "All" category
  const categoryHeader = document.getElementById("categoryHeader");
  if (categoryHeader) {
    categoryHeader.classList.add("hidden");
  }
  
  fetch(
    `sections/products_api.php?category=${encodeURIComponent(
      currentCategory
    )}&page=${currentPage}`
  )
    .then((res) => res.json())
    .then((data) => {
      renderProducts(data.products);
      renderPagination(data.total, data.perPage, data.page);
    })
    .catch((error) => {
      console.error("Error fetching products:", error);
      const grid = document.getElementById("productsGrid");
      if (grid) {
        grid.innerHTML = '<div class="text-center text-gray-500 py-12">Error loading products. Please try again later.</div>';
      }
    });
}

function renderProducts(products) {
  const grid = document.getElementById("productsGrid");
  if (!grid) return;
  
  if (!products || !products.length) {
    grid.innerHTML = '<div class="text-center text-gray-500 py-12">No products found.</div>';
    return;
  }
  
  grid.innerHTML = products
    .map(
      (product) => `
    <div class="product-list-card">
      <div class="product-image">
        <img src="${
          product.Image_Path || "./assets/images/brokenImage.png"
        }" alt="${
        product.Dish_Name
      }" onerror="this.src='./assets/images/brokenImage.png'" />
      </div>
      <div class="product-details">
        <div>
          <h2 class="text-xl font-bold text-brandgreen mb-1">${
            product.Dish_Name
          }</h2>
          <div class="text-gray-700 text-sm mb-2">${
            product.Category || ""
          } • &#8369;${parseFloat(product.Price).toLocaleString()}</div>
          <div class="text-gray-600 text-sm mb-2">${
            product.Description || ""
          }</div>
          <div class="product-tags">
            ${(product.Tags || "")
              .split(",")
              .map((tag) =>
                tag ? `<span class="product-tag">${tag}</span>` : ""
              )
              .join("")}
          </div>
        </div>
        <div class="product-actions mt-4">
          <button class="bg-brandgreen text-white px-5 py-2 rounded-full font-semibold hover:bg-brandorange transition">Add to Cart</button>
        </div>
      </div>
      <div class="product-rating">
        <div class="rating-badge">${product.Rating || "4.9"}</div>
        <div class="review-count">${
          product.Reviews || "123 reviews"
        }</div>
      </div>
    </div>
  `
    )
    .join("");
    
  // Re-attach modal to new buttons
  document.querySelectorAll(".product-details button").forEach(function (button) {
    button.addEventListener("click", function (event) {
      event.preventDefault();
      openModal();
    });
  });
}

function renderPagination(total, perPage, page) {
  const paginationElement = document.getElementById("pagination");
  if (!paginationElement) return;
  
  const totalPages = Math.ceil(total / perPage);
  let html = "";
  
  for (let i = 1; i <= totalPages; i++) {
    html += `<button class="pagination-btn${
      i === page ? " active" : ""
    }" onclick="goToPage(${i})">${i}</button>`;
  }
  
  paginationElement.innerHTML = html;
}

function goToPage(page) {
  currentPage = page;
  fetchProducts();
}

// Export functions for global access
window.selectCategory = selectCategory;
window.goToPage = goToPage;
window.openModal = openModal;
window.closeModal = closeModal; 