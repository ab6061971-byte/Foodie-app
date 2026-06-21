// Simple authentication check and UI update
(function() {
  'use strict';
  
  function checkAuthAndUpdateUI() {
    const authNav = document.getElementById('authNav');
    if (!authNav) {
      console.log('authNav not found, retrying...');
      setTimeout(checkAuthAndUpdateUI, 100);
      return;
    }
    
    const savedSession = localStorage.getItem('supabase_session');
    
    if (savedSession) {
      try {
        const sessionData = JSON.parse(savedSession);
        if (sessionData.access_token && sessionData.user) {
          const userEmail = sessionData.user.email || '';
          const userName = sessionData.user.user_metadata?.full_name || 
                           sessionData.user.email?.split('@')[0] || 
                           'User';
          const displayName = userEmail || userName;
          
          // Update auth nav with orders link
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
          
          // Hide Admin, Rider, and Customer dropdown
          // Show Cart link when logged in
          const mainNav = document.getElementById('mainNav');
          if (mainNav) {
            const allLinks = mainNav.querySelectorAll('a');
            allLinks.forEach(link => {
              const href = link.getAttribute('href') || link.href || '';
              if (href.includes('/admin/login') || href.includes('/rider/login')) {
                link.style.display = 'none';
              }
              // Show Cart link when logged in
              if (href.includes('/cart')) {
                link.style.display = '';
              }
            });
            // Hide Customer dropdown
            const customerDropdown = mainNav.querySelector('.customer-dropdown');
            if (customerDropdown) {
              customerDropdown.style.display = 'none';
            }
          }
          
          console.log('✅ Auth UI updated - User:', displayName);
          return true;
        }
      } catch (e) {
        console.error('Error parsing session:', e);
      }
    }
    
    // Not logged in - don't show login/signup in authNav (they're in Customer dropdown)
    authNav.innerHTML = '';
    
    // Show Admin, Rider, and Customer dropdown links
    // Hide Cart link when not logged in
    const mainNav = document.getElementById('mainNav');
    if (mainNav) {
      const allLinks = mainNav.querySelectorAll('a');
      allLinks.forEach(link => {
        const href = link.getAttribute('href') || link.href || '';
        if (href.includes('/admin/login') || href.includes('/rider/login')) {
          link.style.display = '';
        }
        // Hide Cart link when not logged in
        if (href.includes('/cart')) {
          link.style.display = 'none';
        }
      });
      // Show Customer dropdown
      const customerDropdown = mainNav.querySelector('.customer-dropdown');
      if (customerDropdown) {
        customerDropdown.style.display = 'inline-block';
      }
    }
    
    console.log('❌ Not authenticated');
    return false;
  }
  
  // Run immediately and on DOM ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', checkAuthAndUpdateUI);
  } else {
    checkAuthAndUpdateUI();
  }
  
  // Also run after a delay to catch any late updates
  setTimeout(checkAuthAndUpdateUI, 100);
  setTimeout(checkAuthAndUpdateUI, 500);
  setTimeout(checkAuthAndUpdateUI, 1000);
  
  // Expose function globally
  window.checkAuthAndUpdateUI = checkAuthAndUpdateUI;
})();

