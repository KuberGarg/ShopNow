// ====== CART.JS ======

// ✅ Update cart count on navbar
function updateCartCount() {
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  const countElement = document.getElementById("cart-count");
  if (countElement) {
    const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
    countElement.textContent = totalItems;
  }
}

// ✅ Add item to cart (auto-detect details from product)
function addToCart(element, event) {
  event.preventDefault();

  const product = element.closest(".pro");
  if (!product) return;

  const name = product.querySelector(".des h5")?.textContent.trim();
  const priceText = product.querySelector(".des h4")?.textContent.trim();
  const price = parseInt(priceText.replace(/\D/g, ""));
  const image = product.querySelector("img")?.getAttribute("src");

  let cart = JSON.parse(localStorage.getItem("cart")) || [];

  // If item already exists → increase quantity
  const existingItem = cart.find(item => item.name === name);
  if (existingItem) {
    existingItem.quantity = (existingItem.quantity || 1) + 1;
    showToast(`➕ Quantity updated for "${name}"`);
  } else {
    cart.push({ name, price, image, quantity: 1 });
    showToast(`✅ "${name}" added to cart!`);
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  updateCartCount();

  alert(`${name} has been added to your cart!`);

}

// ✅ Display cart items (for cart.html)
function displayCartItems() {
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  const cartContainer = document.getElementById("cart-items");
  const totalElement = document.getElementById("cart-total");

  if (!cartContainer) return;
  cartContainer.innerHTML = "";

  let total = 0;
  cart.forEach((item, index) => {
    const itemTotal = item.price * (item.quantity || 1);
    total += itemTotal;

    const div = document.createElement("div");
    div.classList.add("cart-item");
    div.innerHTML = `
      <img src="${item.image}" alt="${item.name}">
      <div class="item-info">
        <h4>${item.name}</h4>
        <p>Rs. ${item.price} × ${item.quantity || 1}</p>
        <strong>Total: Rs. ${itemTotal}</strong>
      </div>
      <div class="item-actions">
        <button class="qty-btn" onclick="changeQuantity(${index}, -1)">−</button>
        <button class="qty-btn" onclick="changeQuantity(${index}, 1)">+</button>
        <button class="remove-btn" onclick="removeFromCart(${index})">Remove</button>
      </div>
    `;
    cartContainer.appendChild(div);
  });

  totalElement.textContent = `Total: Rs. ${total}`;
}

// ✅ Change quantity
function changeQuantity(index, change) {
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  if (!cart[index]) return;

  cart[index].quantity = (cart[index].quantity || 1) + change;

  if (cart[index].quantity <= 0) {
    showToast(`❌ "${cart[index].name}" removed from cart`);
    cart.splice(index, 1);
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  displayCartItems();
  updateCartCount();
}

// ✅ Remove item from cart
function removeFromCart(index) {
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  if (cart[index]) showToast(`🗑️ "${cart[index].name}" removed`);
  cart.splice(index, 1);
  localStorage.setItem("cart", JSON.stringify(cart));
  displayCartItems();
  updateCartCount();
}

// ✅ Toast message (beautiful add/remove popup)
function showToast(message) {
  const toast = document.createElement("div");
  toast.className = "toast";
  toast.innerHTML = message;
  document.body.appendChild(toast);
  setTimeout(() => toast.classList.add("show"), 100);
  setTimeout(() => toast.classList.remove("show"), 2200);
  setTimeout(() => toast.remove(), 2500);
}

// ✅ Initialize when page loads
document.addEventListener("DOMContentLoaded", () => {
  updateCartCount();
  if (document.getElementById("cart-items")) {
    displayCartItems();
  }
});
