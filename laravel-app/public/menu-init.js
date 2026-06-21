// Fetch menu items from database API
(async function() {
  const cap = s => s.charAt(0).toUpperCase() + s.slice(1);
  let MENU = [];

  async function fetchMenuItems() {
    try {
      console.log('Fetching menu items from API...');
      const response = await fetch('/api/menu-items');
      if (!response.ok) {
        throw new Error('Failed to fetch menu items');
      }
      MENU = await response.json();
      console.log('Menu items fetched:', MENU.length, 'items');
      console.log('Menu items:', MENU);
      
      // Make MENU available globally
      window.MENU = MENU;
      
      return MENU;
    } catch (error) {
      console.error('Error fetching menu items:', error);
      // Fallback to empty array if API fails
      MENU = [];
      window.MENU = MENU;
      return MENU;
    }
  }

  function renderMenu(items) {
    const grid = document.getElementById("menuGrid");
    if (!grid) return;
    
    if (items.length === 0) {
      grid.innerHTML = '<p style="text-align:center;color:#8b949e;padding:2rem;">No menu items available. Please check back later.</p>';
      return;
    }
    
    grid.innerHTML = items.map(i => `
      <article class="card menu-card">
        <img class="menu-card__img" src="${i.img}" alt="${i.name}">
        <div class="menu-card__body">
          <h3 class="menu-card__title">${i.name}</h3>
          <p class="menu-card__desc">${i.desc || ''}</p>
          <div class="meta">
            <span class="badge">${cap(i.cuisine)}</span>
            <span class="price">RS${i.price.toFixed(2)}</span>
          </div>
          <button type="button" class="btn" data-view="${i.id}">View Details</button>
          <button type="button" class="btn add-to-cart-btn" data-cart="${i.id}" data-item='${JSON.stringify(i)}' style="margin-top:0.4rem;background:#06b6d4;width:100%;">Add to Cart</button>
        </div>
      </article>
    `).join("");
    
    // Add direct click handlers to all Add to Cart buttons
    grid.querySelectorAll('.add-to-cart-btn').forEach(btn => {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('🔴 Direct button click handler triggered!');
        const itemData = this.getAttribute('data-item');
        if (itemData) {
          try {
            const item = JSON.parse(itemData);
            console.log('🔴 Item from button data:', item);
            
            // Check if user is logged in
            const savedSession = localStorage.getItem('supabase_session');
            if (!savedSession) {
              console.log('🔴 User not logged in, redirecting...');
              window.location.href = `/login?redirect=${encodeURIComponent(window.location.href)}`;
              return;
            }
            
            // Call addToCart if it exists
            if (typeof addToCart === 'function') {
              console.log('🔴 Calling addToCart function...');
              addToCart(item);
            } else {
              console.error('🔴 addToCart function not found!');
              // Fallback: add directly to cart
              let cart = JSON.parse(localStorage.getItem('cart') || '[]');
              const existing = cart.find(x => x.id === item.id);
              if (existing) {
                existing.qty += 1;
              } else {
                cart.push({ ...item, qty: 1 });
              }
              localStorage.setItem('cart', JSON.stringify(cart));
              console.log('🔴 Cart updated directly:', cart);
              alert('Item added to cart!');
            }
          } catch (err) {
            console.error('🔴 Error parsing item data:', err);
          }
        }
      });
    });
    console.log('Menu-init: Menu rendered with', items.length, 'items, all with Add to Cart buttons');
  }

  function setupSearchFilter() {
    const searchInput = document.getElementById("searchInput");
    if (searchInput) {
      searchInput.addEventListener("input", () => {
        const q = searchInput.value.toLowerCase().trim();
        const filtered = q ? MENU.filter(i => i.name.toLowerCase().includes(q)) : MENU;
        renderMenu(filtered);
      });
    }
  }

  // Initialize menu
  async function initMenu() {
    await fetchMenuItems();
    renderMenu(MENU);
    setupSearchFilter();
    
    // Log that menu is ready
    console.log('✅ Menu initialization complete. MENU available with', MENU.length, 'items');
    console.log('✅ window.MENU is set:', typeof window.MENU !== 'undefined');
    
    // Dispatch custom event to notify that menu is ready
    window.dispatchEvent(new CustomEvent('menuReady', { detail: { menu: MENU } }));
  }

  // Try to render immediately
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMenu);
  } else {
    initMenu();
  }
})();

