const navbarNav = document.querySelector(".navbar-nav");

document.querySelector("#hamburger-menu").onclick = () => {
    navbarNav.classList.toggle("active");
};


// Klik di luar element
const hm = document.querySelector("#hamburger-menu");
const sb = document.querySelector("#search-button");

document.addEventListener("click", function(e) {
    if (!hm.contains(e.target) && (!navbarNav.contains(e.target))) {
        navbarNav.classList.remove("active");
    }

    if (!sb.contains(e.target) && (!searchForm.contains(e.target))) {
        searchForm.classList.remove("active");
    }
});

// Toogle class active untuk search form
const searchForm = document.querySelector(".search-form");

const searchBox = document.querySelector("#search-box");

document.querySelector("#search-button").onclick = (e) => {
    searchForm.classList.toggle("active");
    searchBox.focus();
    e.preventDefault();
};

// Shopping Cart Sidebar Logic
const cartSidebar = document.getElementById("cart-sidebar");
const cartButton = document.getElementById("shopping-cart");
const closeCart = document.getElementById("close-cart");

// Open cart sidebar
cartButton.onclick = (e) => {
    cartSidebar.classList.add("active");
    e.preventDefault();
};

// Close cart sidebar
closeCart.onclick = () => {
    cartSidebar.classList.remove("active");
};

// Close cart when clicking outside
document.addEventListener("click", function(e) {
    if (
        cartSidebar.classList.contains("active") &&
        !cartSidebar.contains(e.target) &&
        !cartButton.contains(e.target)
    ) {
        cartSidebar.classList.remove("active");
    }
});

// Product Modal Popup Logic
const productModal = document.getElementById("product-modal");
const modalOverlay = document.getElementById("modal-overlay");
const modalContent = document.getElementById("modal-content");
const modalClose = document.getElementById("modal-close");
const modalImg = document.getElementById("modal-img");
const modalTitle = document.getElementById("modal-title");
const modalDesc = document.getElementById("modal-desc");
const modalPrice = document.getElementById("modal-price");
const modalBuy = document.getElementById("modal-buy");


// Open modal on product card click
document.querySelectorAll('.product-card').forEach(card => {
  card.addEventListener('click', function(e) {
    // Prevent if clicking cart/eye icons
    if (e.target.closest('.product-icons')) return;

    modalImg.src = card.getAttribute('data-img');
    modalTitle.textContent = card.getAttribute('data-title');
    modalDesc.textContent = card.getAttribute('data-desc');
    modalPrice.textContent = card.getAttribute('data-price');
    productModal.classList.add('active');
    document.body.style.overflow = 'hidden';
  });
});

// Close modal
function closeModal() {
  productModal.classList.remove('active');
  document.body.style.overflow = '';
}
modalClose.onclick = closeModal;
modalOverlay.onclick = closeModal;

// Optional: close modal with ESC key
document.addEventListener('keydown', function(e) {
  if (e.key === "Escape" && productModal.classList.contains('active')) {
    closeModal();
  }
});

