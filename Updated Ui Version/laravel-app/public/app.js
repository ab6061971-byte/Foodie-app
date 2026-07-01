/* ===== SUPABASE AUTH ===== */
const SUPABASE_URL = 'https://cgqpppfxcavmqyjlrvhs.supabase.co';
const SUPABASE_ANON_KEY = 'sb_publishable_8g2Ojjl2-80D5MUBVjlvDw_g3HE2TUx';
let supabase = null;

function initSupabase() {
  // Check if Supabase library is loaded
  if (typeof window.supabase === 'undefined') {
    console.warn('Supabase library not loaded yet');
    return null;
  }
  
  // Initialize client if not already initialized
  if (!supabase) {
    try {
      supabase = window.supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY);
      console.log('Supabase client initialized');
    } catch (err) {
      console.error('Failed to create Supabase client:', err);
      return null;
    }
  }
  
  // Restore session from localStorage
  const savedSession = localStorage.getItem('supabase_session');
  if (savedSession) {
    try {
      const sessionData = JSON.parse(savedSession);
      if (sessionData.access_token) {
        // Set the session in Supabase client
        supabase.auth.setSession({
          access_token: sessionData.access_token,
          refresh_token: sessionData.refresh_token
        }).then(() => {
          console.log('Session restored from localStorage');
          updateAuthNav();
        }).catch((err) => {
          console.error('Failed to restore session:', err);
          localStorage.removeItem('supabase_session');
          updateAuthNav();
        });
      }
    } catch (e) {
      console.error('Error parsing saved session:', e);
      localStorage.removeItem('supabase_session');
    }
  }
  
  // Listen for auth state changes
  supabase.auth.onAuthStateChange((event, session) => {
    console.log('Auth state changed:', event, session ? 'has session' : 'no session');
    if (event === 'SIGNED_IN' && session) {
      const sessionData = {
        access_token: session.access_token,
        refresh_token: session.refresh_token,
        expires_at: session.expires_at,
        user: session.user
      };
      localStorage.setItem('supabase_session', JSON.stringify(sessionData));
      console.log('User signed in:', session.user.email);
      updateAuthNav();
    } else if (event === 'SIGNED_OUT') {
      localStorage.removeItem('supabase_session');
      console.log('User signed out');
      updateAuthNav();
    } else if (event === 'TOKEN_REFRESHED' && session) {
      const sessionData = {
        access_token: session.access_token,
        refresh_token: session.refresh_token,
        expires_at: session.expires_at,
        user: session.user
      };
      localStorage.setItem('supabase_session', JSON.stringify(sessionData));
      updateAuthNav();
    }
  });
  
  return supabase;
}

async function isAuthenticated() {
  try {
    // FIRST: Check localStorage immediately (fast, no async needed for this check)
    const savedSession = localStorage.getItem('supabase_session');
    if (savedSession) {
      try {
        const sessionData = JSON.parse(savedSession);
        
        // Check if we have required data
        if (sessionData.access_token && sessionData.user) {
          // Check if session is expired
          if (sessionData.expires_at) {
            const expiresAt = typeof sessionData.expires_at === 'number' 
              ? sessionData.expires_at * 1000 
              : new Date(sessionData.expires_at).getTime();
            if (expiresAt < Date.now()) {
              console.log('Session expired, removing from localStorage');
              localStorage.removeItem('supabase_session');
              return false;
            }
          }
          
          // We have a valid session in localStorage - return true immediately
          console.log('User is authenticated (from localStorage):', sessionData.user.email);
          return true;
        }
      } catch (e) {
        console.error('Error parsing saved session:', e);
        localStorage.removeItem('supabase_session');
      }
    }
    
    // SECOND: Try to initialize Supabase and check session
    initSupabase();
    if (supabase) {
      try {
        const { data: { session }, error } = await supabase.auth.getSession();
        
        if (error) {
          console.error('Error getting session from Supabase:', error);
          return false;
        }
        
        if (session && session.user) {
          console.log('User is authenticated (from Supabase):', session.user.email);
          // Update localStorage with current session
          const sessionData = {
            access_token: session.access_token,
            refresh_token: session.refresh_token,
            expires_at: session.expires_at,
            user: session.user
          };
          localStorage.setItem('supabase_session', JSON.stringify(sessionData));
          return true;
        }
      } catch (e) {
        console.error('Exception checking Supabase session:', e);
      }
    }
    
    console.log('User is not authenticated');
    return false;
  } catch (error) {
    console.error('Auth check error:', error);
    return false;
  }
}

async function updateAuthNav() {
  const authNav = document.getElementById('authNav');
  if (!authNav) {
    console.warn('authNav element not found');
    return;
  }
  
  console.log('=== Updating auth nav ===');
  
  // First check localStorage directly (fast, synchronous)
  const savedSession = localStorage.getItem('supabase_session');
  let isAuth = false;
  let userName = 'User';
  let userEmail = '';
  
  if (savedSession) {
    try {
      const sessionData = JSON.parse(savedSession);
      if (sessionData.access_token && sessionData.user) {
        isAuth = true;
        userName = sessionData.user.user_metadata?.full_name || 
                   sessionData.user.email?.split('@')[0] || 
                   'User';
        userEmail = sessionData.user.email || '';
        console.log('Found session in localStorage for:', userEmail);
      }
    } catch (e) {
      console.error('Error parsing session:', e);
    }
  }
  
  // Also verify with Supabase (async)
  const authenticated = await isAuthenticated();
  if (authenticated && !isAuth) {
    // Get user info from session
    const session = localStorage.getItem('supabase_session');
    if (session) {
      try {
        const sessionData = JSON.parse(session);
        if (sessionData.user) {
          userName = sessionData.user.user_metadata?.full_name || 
                     sessionData.user.email?.split('@')[0] || 
                     'User';
          userEmail = sessionData.user.email || '';
        }
      } catch (e) {
        console.error('Error parsing user data:', e);
      }
    }
    isAuth = true;
  }
  
  console.log('Final auth status:', isAuth || authenticated, 'User:', userName, 'Email:', userEmail);
  
  if (isAuth || authenticated) {
    // Show user email if available, otherwise show username
    const displayName = userEmail || userName;
    
    // Update auth nav with user email/profile, orders link, and logout button
    authNav.innerHTML = `
      <span style="color:#8b949e;font-size:0.9rem;margin-right:0.8rem;display:inline-flex;align-items:center;">
        👤 ${displayName}
      </span>
      <a href="/my-orders?email=${encodeURIComponent(userEmail)}" style="color:#8b949e;font-size:0.9rem;margin-right:0.8rem;text-decoration:none;">My Orders</a>
      <a href="#" id="logoutBtn" style="background:#ef4444;color:white;padding:0.5rem 1rem;border-radius:4px;text-decoration:none;display:inline-block;font-weight:500;cursor:pointer;">Logout</a>
    `;
    
    // Attach logout handler
    setTimeout(() => {
      const logoutBtn = document.getElementById('logoutBtn');
      if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          if (typeof window.logoutSupabase === 'function') {
            window.logoutSupabase(e);
          } else {
            localStorage.removeItem('supabase_session');
            window.location.href = '/';
          }
        });
      }
    }, 100);
    
    // Hide Admin, Rider, and Customer dropdown when user is logged in
    // Show Cart link when user is logged in
    const mainNav = document.getElementById('mainNav');
    if (mainNav) {
      const allLinks = mainNav.querySelectorAll('a');
      allLinks.forEach(link => {
        const href = link.getAttribute('href') || link.href;
        if (href && (href.includes('/admin/login') || href.includes('/rider/login'))) {
          link.style.display = 'none';
        }
        // Show Cart link when logged in
        if (href && href.includes('/cart')) {
          link.style.display = '';
        }
      });
      // Hide Customer dropdown
      const customerDropdown = mainNav.querySelector('.customer-dropdown');
      if (customerDropdown) {
        customerDropdown.style.display = 'none';
      }
    }
  } else {
    // Don't show login/signup in authNav - they're in Customer dropdown
    authNav.innerHTML = '';
    
    // Show Admin, Rider, and Customer dropdown when user is not logged in
    // Hide Cart link when user is not logged in
    const mainNav = document.getElementById('mainNav');
    if (mainNav) {
      const allLinks = mainNav.querySelectorAll('a');
      allLinks.forEach(link => {
        const href = link.getAttribute('href') || link.href;
        if (href && (href.includes('/admin/login') || href.includes('/rider/login'))) {
          link.style.display = '';
        }
        // Hide Cart link when not logged in
        if (href && href.includes('/cart')) {
          link.style.display = 'none';
        }
      });
      // Show Customer dropdown
      const customerDropdown = mainNav.querySelector('.customer-dropdown');
      if (customerDropdown) {
        customerDropdown.style.display = 'inline-block';
      }
    }
  }
}

async function logoutSupabase(e) {
  if (e) {
    e.preventDefault();
    e.stopPropagation();
  }
  
  console.log('Logging out...');
  
  try {
    // Clear Supabase session
    initSupabase();
    if (supabase) {
      try {
        await supabase.auth.signOut();
        console.log('Supabase session cleared');
      } catch (err) {
        console.error('Supabase logout error:', err);
        // Continue even if Supabase logout fails
      }
    }
    
    // Clear local storage
    localStorage.removeItem('supabase_session');
    console.log('Local storage cleared');
    
    // Update UI immediately
    if (typeof checkAuthAndUpdateUI === 'function') {
      checkAuthAndUpdateUI();
    } else if (typeof updateAuthNav === 'function') {
      updateAuthNav();
    }
    
    // Redirect to home page
    window.location.href = '/';
  } catch (error) {
    console.error('Logout error:', error);
    // Clear storage anyway and redirect
    localStorage.removeItem('supabase_session');
    window.location.href = '/';
  }
}

// Make logout function globally available
window.logoutSupabase = logoutSupabase;


function initAuth() {
  // Wait for Supabase to load if not already loaded
  if (typeof window.supabase === 'undefined') {
    console.log('Supabase library not loaded, waiting...');
    const script = document.createElement('script');
    script.src = 'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2';
    script.onload = () => {
      console.log('Supabase library loaded, initializing...');
      initSupabase();
      // Wait a bit for session to be restored
      setTimeout(() => {
        updateAuthNav();
      }, 100);
    };
    script.onerror = () => {
      console.error('Failed to load Supabase library');
    };
    document.head.appendChild(script);
  } else {
    console.log('Supabase library already loaded, initializing...');
    initSupabase();
    // Wait a bit for session to be restored
    setTimeout(() => {
      updateAuthNav();
    }, 100);
  }
}

/* ===== MENU DATA - Fetched from Database ===== */
// MENU will be loaded from API via menu-init.js
// This is a fallback in case menu-init.js hasn't loaded yet
let MENU = window.MENU || [];

// Function to fetch menu items from API (fallback if menu-init.js fails)
async function fetchMenuItems() {
  try {
    console.log('Fetching menu items from API (app.js)...');
    const response = await fetch('/api/menu-items');
    if (!response.ok) {
      throw new Error('Failed to fetch menu items');
    }
    MENU = await response.json();
    window.MENU = MENU;
    console.log('Menu items fetched (app.js):', MENU.length, 'items');
    return MENU;
  } catch (error) {
    console.error('Error fetching menu items (app.js):', error);
    MENU = [];
    window.MENU = MENU;
    return MENU;
  }
}

const cap = s => s.charAt(0).toUpperCase() + s.slice(1);

/* ===== RENDER MENU CARDS ===== */
// Initialize CART from localStorage
let CART = [];
function initCart() {
  try {
    const savedCart = localStorage.getItem("cart");
    if (savedCart) {
      CART = JSON.parse(savedCart);
      console.log('Cart initialized from localStorage:', CART.length, 'items');
    } else {
      CART = [];
      console.log('Cart initialized as empty');
    }
    // Make CART available globally
    window.CART = CART;
  } catch (e) {
    console.error('Error initializing cart:', e);
    CART = [];
    window.CART = CART;
  }
}
// Initialize cart immediately
initCart();

function saveCart() {
  try {
    // Ensure CART is an array
    if (!Array.isArray(CART)) {
      console.warn('CART is not an array, resetting...');
      CART = [];
    }
    localStorage.setItem("cart", JSON.stringify(CART));
    // Also update global CART
    window.CART = CART;
    console.log('✅ Cart saved successfully. Items:', CART.length);
    console.log('✅ Cart contents:', CART);
  } catch (e) {
    console.error('❌ Error saving cart:', e);
  }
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
          <button type="button" class="btn" data-cart="${i.id}" style="margin-top:0.4rem;background:#06b6d4;width:100%;">Add to Cart</button>
        </div>
      </article>
    `).join("");
  console.log('Menu rendered with', items.length, 'items, all with Add to Cart buttons');
}

/* ===== SEARCH FILTER (search only) ===== */
function filterMenu() {
  const q = (document.getElementById("searchInput")?.value || "").toLowerCase().trim();
  let list = MENU.slice();
  if (q) list = list.filter(i => i.name.toLowerCase().includes(q));
  renderMenu(list);
}

/* ===== MODAL ===== */
function getModalElements() {
  return {
    modal: document.getElementById("menuModal"),
    modalImg: document.getElementById("modalImg"),
    modalTitle: document.getElementById("modalTitle"),
    modalDesc: document.getElementById("modalDesc"),
    modalCuisine: document.getElementById("modalCuisine"),
    modalPrice: document.getElementById("modalPrice")
  };
}

function openModal(item) {
  const { modal, modalImg, modalTitle, modalDesc, modalCuisine, modalPrice } = getModalElements();
  if (!modal || !modalImg || !modalTitle || !modalDesc || !modalCuisine || !modalPrice) {
    console.warn('Modal elements not found');
    return;
  }
  modalImg.src = item.img;
  modalImg.alt = item.name;
  modalTitle.textContent = item.name;
  modalDesc.textContent = item.desc || "Delicious dish from our menu.";
  modalCuisine.textContent = cap(item.cuisine);
  modalPrice.textContent = `RS${item.price.toFixed(2)}`;
  
  // Populate dish details section
  const detailsContent = document.getElementById("modalDetailsContent");
  if (detailsContent) {
    detailsContent.innerHTML = `
      <div style="margin-bottom: 0.75rem;">
        <strong style="color: #8b949e;">Cuisine Type:</strong> 
        <span style="color: #c9d1d9;">${cap(item.cuisine)}</span>
      </div>
      <div style="margin-bottom: 0.75rem;">
        <strong style="color: #8b949e;">Price:</strong> 
        <span style="color: #06b6d4; font-weight: 600;">RS${item.price.toFixed(2)}</span>
      </div>
      ${item.desc ? `
      <div style="margin-bottom: 0.75rem;">
        <strong style="color: #8b949e;">Full Description:</strong> 
        <span style="color: #c9d1d9;">${item.desc}</span>
      </div>
      ` : ''}
      <div>
        <strong style="color: #8b949e;">Availability:</strong> 
        <span style="color: #06b6d4;">✓ In Stock - Ready to Order</span>
      </div>
    `;
  }
  
  // Set up Add to Cart button in modal
  const modalAddToCart = document.getElementById("modalAddToCart");
  if (modalAddToCart && typeof addToCart === 'function') {
    modalAddToCart.onclick = function(e) {
      e.preventDefault();
      e.stopPropagation();
      addToCart(item);
      modal.setAttribute("aria-hidden", "true");
    };
  }
  modal.classList.add("is-open");
  modal.setAttribute("aria-hidden", "false");
}

function closeModal() {
  const { modal } = getModalElements();
  if (!modal) return;
  modal.classList.remove("is-open");
  modal.setAttribute("aria-hidden", "true");
}

/* ===== CART LOGIC ===== */
// Make addToCart globally available
window.addToCart = function addToCart(item) {
  if (!item) {
    console.error('No item provided to addToCart');
    return;
  }
  
  console.log('=== addToCart called ===');
  console.log('Item:', item);
  console.log('Current CART before add:', CART);
  
  // Ensure CART is initialized
  if (!CART || !Array.isArray(CART)) {
    console.warn('CART not initialized, initializing...');
    initCart();
  }
  
  // Double-check CART is an array
  if (!Array.isArray(CART)) {
    console.error('CART is still not an array, resetting...');
    CART = [];
    window.CART = CART;
  }
  
  const found = CART.find(x => x.id === item.id);
  if (found) {
    found.qty += 1;
    console.log('Item already in cart, increased quantity to:', found.qty);
  } else {
    const cartItem = { 
      id: item.id,
      name: item.name,
      price: item.price,
      img: item.img,
      desc: item.desc,
      cuisine: item.cuisine,
      qty: 1 
    };
    CART.push(cartItem);
    console.log('Added new item to cart:', cartItem);
    console.log('Cart now has', CART.length, 'items');
  }
  
  console.log('CART after add:', CART);
  console.log('CART length:', CART.length);
  
  // Save cart
  saveCart();
  
  // Verify cart was saved
  const savedCart = localStorage.getItem("cart");
  console.log('✅ Cart saved to localStorage:', savedCart);
  const parsedCart = JSON.parse(savedCart || "[]");
  console.log('✅ Parsed cart from localStorage:', parsedCart);
  console.log('✅ Parsed cart length:', parsedCart.length);
  
  // Show cart modal
  console.log('Calling showCartModal...');
  showCartModal();
  
  // Double-check modal is visible after a short delay
  setTimeout(() => {
    const cartModal = document.getElementById("cartModal");
    if (cartModal) {
      const isVisible = cartModal.classList.contains("is-open") || window.getComputedStyle(cartModal).display === "block";
      console.log('Modal visibility check:', isVisible);
      if (!isVisible) {
        console.warn('⚠️ Modal not visible, forcing display...');
        cartModal.classList.add("is-open");
        cartModal.style.display = "block";
        cartModal.style.zIndex = "9999";
      }
    } else {
      console.error('❌ cartModal element not found!');
    }
  }, 100);
}

function showCartModal() {
  console.log('=== showCartModal called ===');
  console.log('CART:', CART);
  console.log('CART length:', CART ? CART.length : 0);
  
  const cartModal = document.getElementById("cartModal");
  const cartBody = document.getElementById("cartBody");
  const cartTotal = document.getElementById("cartTotal");
  
  if (!cartModal) {
    console.error('cartModal element not found');
    return;
  }
  if (!cartBody) {
    console.error('cartBody element not found');
    return;
  }
  
  // Ensure CART is initialized
  if (!CART || !Array.isArray(CART)) {
    CART = JSON.parse(localStorage.getItem("cart") || "[]");
  }
  
  if (CART.length === 0) {
    cartBody.innerHTML = "<p>Your cart is empty.</p>";
    if (cartTotal) cartTotal.textContent = "";
    console.log('Cart is empty');
  } else {
    const total = CART.reduce((sum, i) => sum + (i.price * i.qty), 0);
    cartBody.innerHTML = CART.map(i =>
      `<div style="margin-bottom:0.7rem;padding:0.5rem;background:#f6f8fa;border-radius:4px;">
        <strong>${i.name}</strong> x${i.qty} <span style="float:right;font-weight:bold;color:#06b6d4;">RS${(i.price * i.qty).toFixed(2)}</span>
      </div>`
    ).join("");
    if (cartTotal) {
      cartTotal.textContent = `Total: RS${total.toFixed(2)}`;
    }
    console.log('Cart displayed with', CART.length, 'items. Total:', total);
  }
  
  // Force modal to show with all necessary styles
  cartModal.classList.add("is-open");
  cartModal.setAttribute("aria-hidden", "false");
  
  // Force display with inline styles to override any CSS
  cartModal.style.display = "block";
  cartModal.style.position = "fixed";
  cartModal.style.top = "0";
  cartModal.style.left = "0";
  cartModal.style.width = "100%";
  cartModal.style.height = "100%";
  cartModal.style.zIndex = "9999";
  cartModal.style.background = "rgba(0, 0, 0, 0.6)";
  
  console.log('✅ Cart modal opened');
  console.log('Modal classes:', cartModal.className);
  console.log('Modal display style:', cartModal.style.display);
  console.log('Modal computed display:', window.getComputedStyle(cartModal).display);
  console.log('Modal z-index:', window.getComputedStyle(cartModal).zIndex);
  
  // Verify modal dialog is visible
  const modalDialog = cartModal.querySelector('.modal__dialog');
  if (modalDialog) {
    console.log('✅ Modal dialog found');
    const dialogDisplay = window.getComputedStyle(modalDialog).display;
    console.log('Modal dialog display:', dialogDisplay);
  } else {
    console.error('❌ Modal dialog not found!');
  }
}
function closeCartModal() {
  const cartModal = document.getElementById("cartModal");
  if (!cartModal) return;
  cartModal.classList.remove("is-open");
  cartModal.style.display = "none";
  cartModal.setAttribute("aria-hidden", "true");
}

// Test function to manually show cart modal (for debugging)
function testCartModal() {
  console.log('Testing cart modal...');
  const cartModal = document.getElementById("cartModal");
  const cartBody = document.getElementById("cartBody");
  
  if (!cartModal) {
    console.error('cartModal not found!');
    return;
  }
  if (!cartBody) {
    console.error('cartBody not found!');
    return;
  }
  
  cartBody.innerHTML = '<p>Test: Cart modal is working!</p>';
  cartModal.classList.add("is-open");
  cartModal.style.display = "block";
  cartModal.style.zIndex = "9999";
  cartModal.style.position = "fixed";
  cartModal.style.top = "0";
  cartModal.style.left = "0";
  cartModal.style.width = "100%";
  cartModal.style.height = "100%";
  console.log('Modal should be visible now');
}

// Make test function available globally
window.testCartModal = testCartModal;

// Set up click handlers for menu items (works with dynamically rendered menu)
function setupMenuHandlers() {
  // Only set up once
  if (window.menuHandlersSetup) {
    console.log('Menu handlers already set up');
    return;
  }
  window.menuHandlersSetup = true;
  console.log('✅ Setting up menu handlers...');

    // modal open/close and cart logic
    document.body.addEventListener("click", (e) => {
      const viewBtn = e.target.closest("[data-view]");
      const cartBtn = e.target.closest("[data-cart]");
      const closeBtn = e.target.closest("[data-close]");
      const backdrop = e.target.classList?.contains("modal__backdrop");

      if (viewBtn) {
      e.preventDefault();
      e.stopPropagation();
        const id = Number(viewBtn.getAttribute("data-view"));
      // Get MENU from window or global scope
      const menu = window.MENU || (typeof MENU !== 'undefined' ? MENU : null);
      if (menu && menu.length > 0) {
        const item = menu.find(x => x.id === id);
        if (item) {
          console.log('Opening modal for:', item.name);
          openModal(item);
        }
      } else {
        console.warn('MENU not available yet');
      }
    }
    
      if (cartBtn) {
        console.log('🔵 Add to Cart button clicked!');
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        
        const id = Number(cartBtn.getAttribute("data-cart"));
        console.log('🔵 Item ID from button:', id);
        console.log('🔵 Button element:', cartBtn);
        
        // Get MENU from window or global scope - try multiple times if needed
        let menu = window.MENU || (typeof MENU !== 'undefined' ? MENU : null);
        console.log('🔵 Current MENU:', menu);
        console.log('🔵 MENU length:', menu ? menu.length : 0);
        
        // If menu not available, wait a bit and try again
        if (!menu || menu.length === 0) {
          console.warn('⚠️ MENU not available yet, waiting 100ms...');
          setTimeout(() => {
            menu = window.MENU || (typeof MENU !== 'undefined' ? MENU : null);
            if (!menu || menu.length === 0) {
              console.error('❌ MENU still not available after wait');
              alert('Menu items are still loading. Please wait a moment and try again.');
              return;
            }
            processAddToCart(id, menu);
          }, 100);
          return;
        }
        
        processAddToCart(id, menu);
      }
      
      // Helper function to process add to cart
      function processAddToCart(id, menu) {
        console.log('🔵 Processing add to cart for ID:', id);
        console.log('🔵 Available menu items:', menu.map(m => ({ id: m.id, name: m.name })));
        
        const item = menu.find(x => x.id === id);
        if (!item) {
          console.error('❌ Item not found with ID:', id);
          console.error('❌ Available IDs:', menu.map(m => m.id));
          alert('Item not found. Please refresh the page and try again.');
          return;
        }
        
        console.log('✅ Item found:', item.name);
        console.log('✅ Item details:', item);
        
        // Quick check: if session exists in localStorage, user is logged in
        const savedSession = localStorage.getItem('supabase_session');
        let isLoggedIn = false;
        
        if (savedSession) {
          try {
            const sessionData = JSON.parse(savedSession);
            if (sessionData.access_token && sessionData.user && sessionData.user.email) {
              isLoggedIn = true;
              console.log('✅ User is logged in:', sessionData.user.email);
            }
          } catch (e) {
            console.error('Error parsing session:', e);
          }
        }
        
        if (!isLoggedIn) {
          // Not logged in, redirect to login immediately
          console.log('⚠️ User not logged in, redirecting to login');
          const currentUrl = window.location.href;
          window.location.href = `/login?redirect=${encodeURIComponent(currentUrl)}`;
          return;
        }
        
        // User is logged in, add to cart immediately
        console.log('✅ User is logged in, adding to cart');
        console.log('✅ Item to add:', item);
        
        // Ensure CART is initialized
        if (typeof CART === 'undefined' || !Array.isArray(CART)) {
          console.warn('⚠️ CART is not defined, initializing...');
          initCart();
        }
        
        console.log('✅ CART before addToCart:', CART);
        console.log('✅ CART length:', CART.length);
        
        // Add to cart with error handling
        try {
          addToCart(item);
          console.log('✅ addToCart function completed');
          
          // Verify after adding
          setTimeout(() => {
            const verifyCart = JSON.parse(localStorage.getItem("cart") || "[]");
            console.log('✅ Cart verification after add:', verifyCart);
            console.log('✅ Cart has', verifyCart.length, 'items');
            
            // Force modal to show if it didn't
            const cartModal = document.getElementById("cartModal");
            if (cartModal) {
              const computedDisplay = window.getComputedStyle(cartModal).display;
              console.log('Modal computed display:', computedDisplay);
              if (computedDisplay === 'none') {
                console.warn('⚠️ Modal is hidden, forcing it open...');
                cartModal.classList.add("is-open");
                cartModal.style.display = "block";
                cartModal.style.zIndex = "9999";
                cartModal.style.position = "fixed";
                cartModal.style.top = "0";
                cartModal.style.left = "0";
                cartModal.style.width = "100%";
                cartModal.style.height = "100%";
              }
            } else {
              console.error('❌ cartModal element not found in DOM!');
            }
          }, 200);
        } catch (error) {
          console.error('❌ Error in addToCart:', error);
          console.error('❌ Error stack:', error.stack);
          alert('Error adding item to cart: ' + error.message);
        }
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

// Immediate check on page load (runs as soon as script loads, before DOMContentLoaded)
(function immediateAuthCheck() {
  // Check if we have a session in localStorage and update UI immediately
  const savedSession = localStorage.getItem('supabase_session');
  if (savedSession) {
    try {
      const sessionData = JSON.parse(savedSession);
      if (sessionData.access_token && sessionData.user) {
        const authNav = document.getElementById('authNav');
        if (authNav) {
          const userEmail = sessionData.user.email || '';
          const userName = sessionData.user.user_metadata?.full_name || 
                           sessionData.user.email?.split('@')[0] || 
                           'User';
          const displayName = userEmail || userName;
          
          authNav.innerHTML = `
            <span style="color:#8b949e;font-size:0.9rem;margin-right:0.8rem;display:inline-flex;align-items:center;">
              👤 ${displayName}
            </span>
            <a href="#" onclick="logoutSupabase(event); return false;" style="background:#ef4444;color:white;padding:0.5rem 1rem;border-radius:4px;text-decoration:none;display:inline-block;font-weight:500;cursor:pointer;">Logout</a>
          `;
          // Hide Admin, Rider, and Customer dropdown
          // Show Cart link when logged in
          const mainNav = document.getElementById('mainNav');
          if (mainNav) {
            const allLinks = mainNav.querySelectorAll('a');
            allLinks.forEach(link => {
              const href = link.getAttribute('href') || link.href;
              if (href && (href.includes('/admin/login') || href.includes('/rider/login'))) {
                link.style.display = 'none';
              }
              // Show Cart link when logged in
              if (href && href.includes('/cart')) {
                link.style.display = '';
              }
            });
            // Hide Customer dropdown
            const customerDropdown = mainNav.querySelector('.customer-dropdown');
            if (customerDropdown) {
              customerDropdown.style.display = 'none';
            }
          }
          console.log('Immediate auth check: User logged in as', displayName);
        }
      }
    } catch (e) {
      console.error('Error in immediate auth check:', e);
    }
  }
})();

// Footer year and menu initialization
document.addEventListener("DOMContentLoaded", () => {
  const y = document.getElementById("year");
  if (y) y.textContent = new Date().getFullYear();
  
  // Set up menu handlers (works whether menu is rendered by menu-init.js or app.js)
  setupMenuHandlers();
  
  // Ensure cart is initialized
  initCart();
  
  // Initialize menu if MENU is available and menuGrid exists (from menu-init.js or app.js)
  const menuGrid = document.getElementById("menuGrid");
  if (menuGrid) {
    // Check if MENU is already loaded (from menu-init.js)
    if (typeof window.MENU !== 'undefined' && window.MENU && window.MENU.length > 0) {
      MENU = window.MENU;
      // Only render if not already rendered
      if (menuGrid.children.length === 0) {
        renderMenu(MENU);
      }
    } else {
      // Wait a bit for menu-init.js to load, then check again
      setTimeout(() => {
        if (typeof window.MENU !== 'undefined' && window.MENU && window.MENU.length > 0) {
          MENU = window.MENU;
          if (menuGrid.children.length === 0) {
            renderMenu(MENU);
          }
        } else {
          // Fallback: fetch menu items if menu-init.js didn't load
          fetchMenuItems().then(menuItems => {
            if (menuItems && menuItems.length > 0 && menuGrid.children.length === 0) {
              renderMenu(menuItems);
            }
          });
        }
      }, 500);
    }
    
    // search typing (only if search input exists)
    const searchInput = document.getElementById("searchInput");
    if (searchInput) {
      searchInput.addEventListener("input", filterMenu);
    }
  }
  
  // Initialize Supabase and update auth UI
  initAuth();
  
  // Update auth nav immediately
  updateAuthNav();
  
  // Also check auth state after a short delay to ensure Supabase is ready
  setTimeout(() => {
    console.log('Delayed auth check...');
    updateAuthNav();
  }, 500);
  
  // Check auth state again after 1 second (in case Supabase loads slowly)
  setTimeout(() => {
    console.log('Second delayed auth check...');
    updateAuthNav();
  }, 1000);
  
  // Update auth nav when page becomes visible (user switches back to tab)
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) {
      console.log('Page visible, checking auth state...');
      updateAuthNav();
    }
  });
  
  // Also update on focus (user clicks back into window)
  window.addEventListener('focus', () => {
    console.log('Window focused, checking auth state...');
    updateAuthNav();
  });
  
  // Customer Dropdown functionality
  const customerDropdowns = document.querySelectorAll('.customer-dropdown');
  customerDropdowns.forEach(dropdown => {
    const btn = dropdown.querySelector('.customer-dropdown-btn');
    if (btn) {
      btn.addEventListener('click', function(e) {
        e.stopPropagation();
        dropdown.classList.toggle('active');
      });
    }
  });
  
  // Close dropdown when clicking outside
  document.addEventListener('click', function(event) {
    customerDropdowns.forEach(dropdown => {
      if (!dropdown.contains(event.target)) {
        dropdown.classList.remove('active');
      }
    });
  });
  
  // Close dropdown on escape key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      customerDropdowns.forEach(dropdown => {
        dropdown.classList.remove('active');
      });
    }
  });
});
