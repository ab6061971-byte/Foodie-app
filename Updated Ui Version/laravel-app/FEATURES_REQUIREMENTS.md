# Foodie — Professional Features Requirements Document

**Product:** Foodie Premium Food Delivery Platform  
**Version:** 2.0  
**Stack:** Laravel 12 (API + Admin) · React 19 (Customer SPA) · Supabase Auth · SQLite/MySQL  

---

## 1. Executive Summary

Foodie is a full-stack food ordering platform supporting customers, administrators, and delivery riders. The customer experience is delivered through a React single-page application; business logic, orders, menu, and reviews are managed by Laravel.

---

## 2. User Roles

| Role | Access | Authentication |
|------|--------|----------------|
| **Customer** | Browse menu, cart, checkout, orders, reviews | Supabase (email/password) |
| **Admin** | Dashboard, menu CRUD, orders, riders, sales, feedback moderation | Laravel session (`/admin`) |
| **Rider** | Accept orders, update delivery status | Laravel session (`/rider`) |

---

## 3. Functional Requirements

### 3.1 Customer — Menu & Discovery
| ID | Requirement | Status |
|----|-------------|--------|
| FR-M01 | Display all available menu items from database | ✅ Implemented |
| FR-M02 | Filter items by cuisine category | ✅ Implemented |
| FR-M03 | Search items by name | ✅ Implemented |
| FR-M04 | Sort by price (low/high) and name | ✅ Implemented |
| FR-M05 | Product detail modal with image, price, description | ✅ Implemented |
| FR-M06 | Save favorites (local persistence) | ✅ Implemented |
| FR-M07 | Featured / chef's picks on homepage | ✅ Implemented |
| FR-M08 | Display ratings & discount badges on cards | ✅ Implemented |

### 3.2 Customer — Cart & Checkout
| ID | Requirement | Status |
|----|-------------|--------|
| FR-C01 | Add/remove/update quantity in cart | ✅ Implemented |
| FR-C02 | Persist cart in localStorage across sessions | ✅ Implemented |
| FR-C03 | Calculate subtotal, delivery fee, grand total | ✅ Implemented |
| FR-C04 | Free delivery on orders ≥ Rs 500 | ✅ Implemented |
| FR-C05 | Coupon code `FOODIE10` — 10% off subtotal | ✅ Implemented |
| FR-C06 | Check rider availability before delivery checkout | ✅ Implemented |
| FR-C07 | Support delivery and takeaway order types | ✅ Implemented |
| FR-C08 | Support COD and card payment methods | ✅ Implemented |
| FR-C09 | Place order via `POST /orders` (JSON) | ✅ Implemented |
| FR-C10 | CSRF-protected order submission | ✅ Implemented |
| FR-C11 | Toast notifications for cart actions | ✅ Implemented |

### 3.3 Customer — Authentication
| ID | Requirement | Status |
|----|-------------|--------|
| FR-A01 | Sign up with email/password (Supabase) | ✅ Implemented |
| FR-A02 | Sign in with email/password | ✅ Implemented |
| FR-A03 | Forgot password / reset email | ✅ Implemented |
| FR-A04 | Session persistence & logout | ✅ Implemented |
| FR-A05 | Auto-fill checkout with logged-in user details | ✅ Implemented |

### 3.4 Customer — Orders & Reviews
| ID | Requirement | Status |
|----|-------------|--------|
| FR-O01 | View order history by customer email | ✅ Implemented |
| FR-O02 | Visual order status timeline | ✅ Implemented |
| FR-O03 | Submit star rating + review for delivered orders | ✅ Implemented |
| FR-O04 | Prevent duplicate feedback per order | ✅ Implemented |
| FR-O05 | Profile dashboard with order statistics | ✅ Implemented |

### 3.5 Customer — Homepage & Trust
| ID | Requirement | Status |
|----|-------------|--------|
| FR-H01 | Premium hero with CTAs and social proof | ✅ Implemented |
| FR-H02 | Cuisine category cards | ✅ Implemented |
| FR-H03 | Customer reviews from approved feedbacks API | ✅ Implemented |
| FR-H04 | Policies / trust features section | ✅ Implemented |
| FR-H05 | Promo announcement bar | ✅ Implemented |
| FR-H06 | Welcome modal (first visit) | ✅ Implemented |

### 3.6 Admin (Laravel Blade)
| ID | Requirement | Status |
|----|-------------|--------|
| FR-AD01 | Dashboard with statistics | ✅ Existing |
| FR-AD02 | Menu item CRUD | ✅ Existing |
| FR-AD03 | Order management & status updates | ✅ Existing |
| FR-AD04 | Rider management & assignment | ✅ Existing |
| FR-AD05 | Feedback approve/hide/delete | ✅ Existing |
| FR-AD06 | Sales monitoring | ✅ Existing |

### 3.7 Rider (Laravel Blade)
| ID | Requirement | Status |
|----|-------------|--------|
| FR-R01 | Toggle availability | ✅ Existing |
| FR-R02 | Accept and deliver orders | ✅ Existing |

---

## 4. API Endpoints (Customer)

| Method | Endpoint | Purpose |
|--------|----------|---------|
| GET | `/api/menu-items` | List available menu items |
| GET | `/api/feedbacks` | Approved public reviews |
| GET | `/api/delivery-available` | Rider availability check |
| GET | `/api/orders?email=` | Customer order history |
| POST | `/orders` | Place new order |
| POST | `/api/orders/{id}/feedback` | Submit order review (JSON) |

---

## 5. Non-Functional Requirements

| ID | Requirement | Target |
|----|-------------|--------|
| NFR-01 | Mobile-first responsive design | 320px – 1920px |
| NFR-02 | Page transition animations | < 400ms |
| NFR-03 | Accessible focus states & ARIA labels | WCAG 2.1 AA basics |
| NFR-04 | Color contrast on primary actions | ≥ 4.5:1 |
| NFR-05 | Loading skeletons on async pages | Menu, Orders |
| NFR-06 | Error handling with user-friendly messages | All forms |

---

## 6. Business Rules

1. **Delivery fee:** Rs 99 if subtotal < Rs 500; otherwise free.  
2. **Coupon `FOODIE10`:** 10% discount on subtotal only (not delivery).  
3. **Delivery orders** require address and available riders.  
4. **Feedback** requires admin approval before appearing on homepage.  
5. **Order statuses:** `pending` → `preparing` → `out_for_delivery` → `delivered` (or `cancelled`).

---

## 7. Future Enhancements (Roadmap)

| Priority | Feature |
|----------|---------|
| P1 | Real-time order tracking (WebSockets) |
| P1 | Server-side coupon validation & payment gateway |
| P2 | Push notifications |
| P2 | Multi-branch / geo-based delivery zones |
| P3 | Loyalty points program |
| P3 | Admin panel React redesign |

---

## 8. Test Checklist

- [ ] Browse menu, filter, search, sort  
- [ ] Add to cart → toast appears → cart count updates  
- [ ] Apply coupon FOODIE10 → total reduces 10%  
- [ ] Checkout delivery with address → order succeeds  
- [ ] Checkout takeaway → no address required  
- [ ] Login → checkout auto-fills name/email  
- [ ] View orders → timeline shows correct status  
- [ ] Rate delivered order → feedback saved  
- [ ] Delivery unavailable → warning on checkout  
- [ ] Admin login at `/admin/login` still works  

---

*Document maintained for Foodie Web Application — Semester Project*
