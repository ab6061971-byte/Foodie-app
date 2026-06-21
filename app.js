// Footer year (works on all pages)
document.addEventListener("DOMContentLoaded", () => {
  const y = document.getElementById("year");
  if (y) y.textContent = new Date().getFullYear();
});

/* ===== MENU DATA (12+ items) ===== */
const MENU = [
  { id: 1, name: "Margherita Pizza", cuisine: "italian", price: 2200, desc: "Classic tomato, mozzarella & basil on a thin crust.", img: "https://www.tasteofhome.com/wp-content/uploads/2024/03/Margherita-Pizza-_EXPS_TOHVP24_275515_MF_02_28_1.jpg" },
  { id: 2, name: "Spaghetti Carbonara", cuisine: "italian", price: 1850, desc: "Creamy egg sauce, pancetta and parmesan.", img: "https://static01.nyt.com/images/2021/02/14/dining/carbonara-horizontal/carbonara-horizontal-mediumSquareAt3X-v2.jpg" },
  { id: 3, name: "Kung Pao Chicken", cuisine: "chinese", price: 1099, desc: "Stir-fried chicken, peanuts, chilies and veggies.", img: "https://images.unsplash.com/photo-1559305616-3f99cd43e353?q=80&w=900&auto=format&fit=crop" },
  { id: 4, name: "Chow Mein", cuisine: "chinese", price: 1080, desc: "Wok-tossed noodles with crisp vegetables.", img: "https://takestwoeggs.com/wp-content/uploads/2025/05/Cantonese-Chow-Mein-noodle-pull.jpg" },
  { id: 5, name: "Tacos al Pastor", cuisine: "mexican", price: 1890, desc: "Pork, pineapple, cilantro and onions on soft tortillas.", img: "https://iamafoodblog.b-cdn.net/wp-content/uploads/2021/05/al-pastor-3507w.jpg" },
  { id: 6, name: "Chicken Biryani", cuisine: "indian", price: 589, desc: "Long-grain rice with spices and marinated chicken.", img: "https://ministryofcurry.com/wp-content/uploads/2024/06/chicken-biryani-5.jpg" },
  { id: 7, name: "Paneer Butter Masala", cuisine: "indian", price: 899, desc: "Paneer in rich tomato-butter gravy.", img: "https://www.mygingergarlickitchen.com/wp-content/rich-markup-images/1x1/1x1-restaurant-style-paneer-butter-masala-paneer-makhani-video-recipe.jpg" },
  { id: 8, name: "Cheeseburger", cuisine: "american", price: 1095, desc: "Grilled beef patty, cheese, pickles and sauce.", img: "https://images.unsplash.com/photo-1550547660-d9450f859349?q=80&w=900&auto=format&fit=crop" },
  { id: 9, name: "BBQ Ribs", cuisine: "american", price: 1119, desc: "Slow-cooked ribs with smoky glaze.", img: "https://images.unsplash.com/photo-1544025162-d76694265947?q=80&w=900&auto=format&fit=crop" },
  { id: 10, name: "Falafel Wrap", cuisine: "mediterranean", price: 1099, desc: "Crispy falafel, tahini, salad in warm flatbread.", img: "https://static.toiimg.com/photo/62708678.cms" },
  { id: 11, name: "Pad Thai", cuisine: "thai", price: 1099, desc: "Rice noodles, tamarind, egg, sprouts & peanuts.", img: "https://inquiringchef.com/wp-content/uploads/2023/02/Authentic-Pad-Thai_square-1908.jpg" },
  { id: 12, name: "Chicken Caesar Salad", cuisine: "american", price: 1350, desc: "Grilled chicken, romaine, parmesan & croutons.", img: "https://healthyfitnessmeals.com/wp-content/uploads/2020/05/instagram-In-Stream_Square___Low-carb-Caesar-salad-4.jpg" }
];

const cap = s => s.charAt(0).toUpperCase() + s.slice(1);

/* ===== RENDER MENU CARDS ===== */
let CART = JSON.parse(localStorage.getItem("cart") || "[]");

function saveCart() {
  localStorage.setItem("cart", JSON.stringify(CART));
}

function renderMenu(items) {
  const grid = document.getElementById("menuGrid");
  if (!grid) return; // if not on menu page, do nothing
  grid.innerHTML = items.map(i => `
      <article class="card menu-card">
        <img class="menu-card__img" src="${i.img}" alt="${i.name}">
        <div class="menu-card__body">
          <h3 class="menu-card__title">${i.name}</h3>
          <p class="menu-card__desc">${i.desc}</p>
          <div class="meta">
            <span class="badge">${cap(i.cuisine)}</span>
            <span class="price">RS${i.price.toFixed(2)}</span>
          </div>
          <!-- ensure explicit button type to avoid accidental form submits/navigation -->
          <button type="button" class="btn" data-view="${i.id}">View Details</button>
          <button type="button" class="btn" data-cart="${i.id}" style="margin-top:0.4rem;background:#2ea043;">Add to Cart</button>
        </div>
      </article>
    `).join("");
}

/* ===== SEARCH FILTER (search only) ===== */
function filterMenu() {
  const q = (document.getElementById("searchInput")?.value || "").toLowerCase().trim();
  let list = MENU.slice();
  if (q) list = list.filter(i => i.name.toLowerCase().includes(q));
  renderMenu(list);
}

/* ===== MODAL ===== */
const modal = document.getElementById("menuModal");
const modalImg = document.getElementById("modalImg");
const modalTitle = document.getElementById("modalTitle");
const modalDesc = document.getElementById("modalDesc");
const modalCuisine = document.getElementById("modalCuisine");
const modalPrice = document.getElementById("modalPrice");

function openModal(item) {
  if (!modal) return;
  modalImg.src = item.img;
  modalImg.alt = item.name;
  modalTitle.textContent = item.name;
  modalDesc.textContent = item.desc;
  modalCuisine.textContent = cap(item.cuisine);
  modalPrice.textContent = `RS${item.price.toFixed(2)}`;
  modal.classList.add("is-open");
  modal.setAttribute("aria-hidden", "false");
}
function closeModal() {
  if (!modal) return;
  modal.classList.remove("is-open");
  modal.setAttribute("aria-hidden", "true");
}

/* ===== CART LOGIC ===== */
function addToCart(item) {
  const found = CART.find(x => x.id === item.id);
  if (found) {
    found.qty += 1;
  } else {
    CART.push({ ...item, qty: 1 });
  }
  saveCart();
  showCartModal();
}

function showCartModal() {
  const cartModal = document.getElementById("cartModal");
  const cartBody = document.getElementById("cartBody");
  const cartTotal = document.getElementById("cartTotal");
  if (!cartModal || !cartBody || !cartTotal) return;
  if (CART.length === 0) {
    cartBody.innerHTML = "<p>Your cart is empty.</p>";
    cartTotal.textContent = "";
  } else {
    cartBody.innerHTML = CART.map(i =>
      `<div style="margin-bottom:0.7rem;">
        <strong>${i.name}</strong> x${i.qty} <span style="float:right;">RS${(i.price * i.qty).toFixed(2)}</span>
      </div>`
    ).join("");
    cartTotal.textContent = ""; // No total in modal; cart.html shows total
  }
  cartModal.classList.add("is-open");
  cartModal.setAttribute("aria-hidden", "false");
}
function closeCartModal() {
  const cartModal = document.getElementById("cartModal");
  if (!cartModal) return;
  cartModal.classList.remove("is-open");
  cartModal.setAttribute("aria-hidden", "true");
}

/* ===== INIT ===== */
document.addEventListener("DOMContentLoaded", () => {
  // run only on menu page
  if (document.getElementById("menuGrid")) {
    renderMenu(MENU);

    // search typing
    document.getElementById("searchInput")?.addEventListener("input", filterMenu);

    // modal open/close and cart logic
    document.body.addEventListener("click", (e) => {
      const viewBtn = e.target.closest("[data-view]");
      const cartBtn = e.target.closest("[data-cart]");
      const closeBtn = e.target.closest("[data-close]");
      const backdrop = e.target.classList?.contains("modal__backdrop");

      if (viewBtn) {
        // prevent default for safety (in case button inside form/anchor)
        e.preventDefault?.();
        const id = Number(viewBtn.getAttribute("data-view"));
        const item = MENU.find(x => x.id === id);
        if (item) openModal(item);
      }
      if (cartBtn) {
        // prevent navigation if any (this fixes "new page opened" behavior)
        e.preventDefault();
        const id = Number(cartBtn.getAttribute("data-cart"));
        const item = MENU.find(x => x.id === id);
        if (item) addToCart(item);
      }
      if (closeBtn || backdrop) {
        closeModal();
        closeCartModal();
      }
    });

    // close with ESC
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        closeModal();
        closeCartModal();
      }
    });
  }
});
