// ====== PRODUCT.JS ======

// ✅ Update cart count on navbar
function updateCartCount() {
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  const countElement = document.getElementById("cart-count");
  if (countElement) {
    const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
    countElement.textContent = totalItems;
  }
}

// ✅ Add product to cart (for single product page)
function addToCart(name, price) {
  const quantityInput = document.querySelector(".single-pro-details input[type='number']");
  const sizeSelect = document.querySelector(".single-pro-details select");
  const image = document.querySelector(".single-pro-image img")?.getAttribute("src"); // if you have an image div
  
  const quantity = parseInt(quantityInput?.value) || 1;
  const size = sizeSelect?.value || "Not selected";

  if (size === "select Size" || size === "Not selected") {
    alert("⚠️ Please select a size before adding to cart!");
    return;
  }

  let cart = JSON.parse(localStorage.getItem("cart")) || [];

  // ✅ Check if same item & size already exists
  const existingItem = cart.find(item => item.name === name && item.size === size);
  if (existingItem) {
    existingItem.quantity += quantity;
  } else {
    cart.push({ name, price, size, quantity, image });
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  updateCartCount();

  // ✅ Alert message
  alert(`${name} (Size: ${size}) added to your cart!`);
}

// ✅ Initialize cart count on page load
document.addEventListener("DOMContentLoaded", updateCartCount);
