# 🍰 Kenean Cake & Bread (SweetBakes) — Official Website Documentation
## Comprehensive Technical, Architectural & User Guide for Customer Storefront & Management Web Portal

> **Document Type:** Production Website Architecture, Feature Specification & Engineering Reference  
> **Platform Scope:** **Website Only** (Customer Storefront Single-Page Application & Back-Office Multi-Branch Management Web Portal)  
> **Repository Root:** [`c:\Kenan Cake`](file:///c:/Kenan%20Cake)  
> **Client Frontend:** [`c:\Kenan Cake\Client`](file:///c:/Kenan%20Cake/Client) (Vue 3, Vite 5, Tailwind CSS v4, Pinia, Three.js WebGL, Leaflet)  
> **Backend API:** [`c:\Kenan Cake\Backend`](file:///c:/Kenan%20Cake/Backend) (Laravel 11, PHP 8.2+, Sanctum Bearer Auth, MySQL 8.0 InnoDB)  
> **Operating Market:** Dessie (Piazza HQ, Buabuha, Fuad, Erobit), Amhara Region, Ethiopia  
> **Primary Design Theme:** Artisan Bakery Palette (Raspberry Pink `#E91655`, Deep Espresso `#2D1914`, Warm Ivory `#FBF7F4`, Card White `#FFFFFF`)  
> **Document Version:** 4.3 — November 2026

---

## Table of Contents
1. [Executive Summary & System Architecture](#1-executive-summary--system-architecture)
2. [Artisan Visual Identity & Design System](#2-artisan-visual-identity--design-system)
3. [Customer Storefront Website (Public E-Commerce)](#3-customer-storefront-website-public-e-commerce)
   - [3.1 Customer Home Page](#31-customer-home-page)
   - [3.2 Bakery Shop & Catalog Browser](#32-bakery-shop--catalog-browser)
   - [3.3 Product Details & Reviews](#33-product-details--reviews)
   - [3.4 3D Custom Cake Studio (WebGL / Three.js)](#34-3d-custom-cake-studio-webgl--threejs)
   - [3.5 Shopping Bag & Slide-Over Drawer](#35-shopping-bag--slide-over-drawer)
   - [3.6 Checkout Engine (Delivery & In-Store Pickup)](#36-checkout-engine-delivery--in-store-pickup)
   - [3.7 Two-Factor Order Tracking & Thermal Receipt](#37-two-factor-order-tracking--thermal-receipt)
   - [3.8 Interactive Branch Locator (Leaflet & OpenStreetMap)](#38-interactive-branch-locator-leaflet--openstreetmap)
   - [3.9 Customer Account, Addresses & Authentication](#39-customer-account-addresses--authentication)
   - [3.10 Support Pages (About, Contact, FAQ)](#310-support-pages-about-contact-faq)
4. [Back-Office Management Portal (Admin & Staff Website)](#4-back-office-management-portal-admin--staff-website)
   - [4.1 Global Management Layout & Navigation](#41-global-management-layout--navigation)
   - [4.2 User Roles & Access Control Hierarchy (RBAC)](#42-user-roles--access-control-hierarchy-rbac)
   - [4.3 Comprehensive Breakdown of All 19 Management Views](#43-comprehensive-breakdown-of-all-19-management-views)
5. [Frontend Engineering & State Management](#5-frontend-engineering--state-management)
   - [5.1 Pinia Reactive Store Architecture](#51-pinia-reactive-store-architecture)
   - [5.2 Routing Pipeline & Navigation Guards](#52-routing-pipeline--navigation-guards)
   - [5.3 Reusable UI Components & Composables](#53-reusable-ui-components--composables)
6. [Backend RESTful API Reference for the Website](#6-backend-restful-api-reference-for-the-website)
   - [6.1 Authentication & Profile APIs](#61-authentication--profile-apis)
   - [6.2 Catalog, Branch & Pricing APIs](#62-catalog-branch--pricing-apis)
   - [6.3 Cart, Orders & Checkout APIs](#63-cart-orders--checkout-apis)
   - [6.4 3D Custom Cake Commission APIs](#64-3d-custom-cake-commission-apis)
   - [6.5 Logistics, Transfers & Inventory APIs](#65-logistics-transfers--inventory-apis)
   - [6.6 Three-Level Hierarchical Sales Reporting APIs](#66-three-level-hierarchical-sales-reporting-apis)
   - [6.7 Financial, Payroll & Administration APIs](#67-financial-payroll--administration-apis)
7. [Database Schema & Entity-Relationship Architecture](#7-database-schema--entity-relationship-architecture)
8. [Configuration, Development & Production Deployment](#8-configuration-development--production-deployment)

---

## 1. Executive Summary & System Architecture

### 1.1 Platform Purpose
**Kenean Cake and Food (SweetBakes)** is an artisan bakery e-commerce and multi-branch management platform built for modern web browsers. It integrates two interconnected digital portals:
1. **Public Customer Storefront:** A client-facing bakery shop providing product discovery, branch-specific pricing and stock availability, an interactive 3D celebratory cake builder, digital ordering with delivery or pickup, and two-factor real-time order tracking.
2. **Back-Office Management Portal:** A responsive, role-based operations dashboard supporting multi-branch retail POS, real-time kitchen order pipelines, inventory management, two-phase central hub stock transfers, three-tiered daily sales financial reconciliations, and executive governance.

```mermaid
flowchart TD
    subgraph Users["Web Platform Users"]
        Customers["🛒 Public Web Customers<br/>(Desktop / Tablet / Mobile Browser)"]
        CounterStaff["🧑‍🍳 Branch Counter Staff & Cashiers<br/>(Touchscreen POS Web Terminal)"]
        KitchenStaff["👨‍🍳 Kitchen & Bakery Staff<br/>(Preparation & Status Pipeline)"]
        BranchManagers["👔 Branch Managers<br/>(Local Inventory, Approvals & Reporting)"]
        SuperAdmins["👑 Headquarters Super Admins<br/>(Network Analytics, Branch Setup & Payroll)"]
    end

    subgraph ClientSPA["Vue 3 SPA (c:\\Kenan Cake\\Client)"]
        CustomerPortal["Customer Storefront<br/>(Home, Catalog, 3D Studio, Cart, Checkout, Tracking)"]
        AdminPortal["Management Portal<br/>(19 Dedicated Operations Views)"]
        PiniaLayer["Pinia State Management<br/>(Auth, Cart, Branch, Toast, Dialog, Locale)"]
    end

    subgraph BackendAPI["Laravel 11 REST API (c:\\Kenan Cake\\Backend)"]
        Middleware["Middlewares<br/>(Sanctum Bearer Auth, Rate Limiter, Role Authorization, Branch Isolation)"]
        APIControllers["REST Controllers<br/>(Orders, Custom Cakes, Inventory, Catalog, Reports, Salaries)"]
    end

    subgraph Database["Persistence Layer (MySQL 8.0)"]
        DB[(MySQL Database: kenan_cake_db<br/>InnoDB, Foreign Keys, Row-Level Locks)]
        Storage[(Public Storage Disk<br/>Cake 3D Snapshots, Product Photos, Banners)]
    end

    Customers --> CustomerPortal
    CounterStaff --> AdminPortal
    KitchenStaff --> AdminPortal
    BranchManagers --> AdminPortal
    SuperAdmins --> AdminPortal

    CustomerPortal --> PiniaLayer
    AdminPortal --> PiniaLayer
    PiniaLayer -->|HTTPS / Axios| Middleware
    Middleware --> APIControllers
    APIControllers --> DB
    APIControllers --> Storage
```

### 1.2 Technology Stack
| Layer | Technology | Version | Location / Config |
|---|---|---|---|
| **Frontend Framework** | Vue.js (Composition API) | 3.5+ | [`Client/src/App.vue`](file:///c:/Kenan%20Cake/Client/src/App.vue) |
| **Build Tool & Bundler** | Vite | 5.4+ | [`Client/vite.config.js`](file:///c:/Kenan%20Cake/Client/vite.config.js) |
| **Styling & Design System** | Tailwind CSS v4 & Custom Tokens | 4.0 | [`Client/src/assets/dashboard-theme.css`](file:///c:/Kenan%20Cake/Client/src/assets/dashboard-theme.css) |
| **State Management** | Pinia | 2.2+ | [`Client/src/stores/`](file:///c:/Kenan%20Cake/Client/src/stores) |
| **Client Router** | Vue Router | 4.4+ | [`Client/src/router/index.js`](file:///c:/Kenan%20Cake/Client/src/router/index.js) |
| **3D Graphics Engine** | Three.js WebGL | r128+ | [`Client/src/views/customer/CustomCakeBuilderView.vue`](file:///c:/Kenan%20Cake/Client/src/views/customer/CustomCakeBuilderView.vue) |
| **GIS / Mapping** | Leaflet & OpenStreetMap | 1.9.4 | [`Client/src/views/customer/BranchesView.vue`](file:///c:/Kenan%20Cake/Client/src/views/customer/BranchesView.vue) |
| **Iconography** | Lucide Vue Next | 0.460+ | Loaded throughout all views |
| **Backend Framework** | Laravel | 11.x | [`Backend/composer.json`](file:///c:/Kenan%20Cake/Backend/composer.json) |
| **PHP Runtime** | PHP | 8.2+ | Standard CLI / FPM |
| **API Authentication** | Laravel Sanctum | Bearer Token | Stateful API Tokens & Revocation |
| **Database Engine** | MySQL / MariaDB (InnoDB) | 8.0+ | `kenan_cake_db` |
| **Payment Gateways** | Chapa (Online), Telebirr, CBE Birr, Cash | Direct / Webhook | [`PaymentController.php`](file:///c:/Kenan%20Cake/Backend/app/Http/Controllers/PaymentController.php) |

---

## 2. Artisan Visual Identity & Design System

The Kenean Cake & Bread web platform uses a handcrafted **Artisan Bakery Theme** defined in [`Client/src/assets/dashboard-theme.css`](file:///c:/Kenan%20Cake/Client/src/assets/dashboard-theme.css). This design system creates a warm, premium experience across both the customer-facing storefront and the staff management portal.

### 2.1 Color Palette & Design Tokens
```css
:root {
  /* Brand Core Colors */
  --color-primary: #E91655;         /* Vibrant Raspberry Pink (Buttons, Active Pills, Highlights) */
  --color-primary-hover: #D10F48;   /* Darker Raspberry on hover */
  --color-primary-soft: #F8E7EB;    /* Delicate Pink Tint (Badges, Active Backgrounds) */
  --color-espresso: #2D1914;        /* Deep Roast Chocolate (Sidebar, Dark Headers, Primary Text) */
  --color-espresso-light: #3D231C;  /* Secondary Dark Surface */
  --color-canvas: #FBF7F4;          /* Warm Ivory Canvas (Page Background) */
  --color-card: #FFFFFF;            /* Pure Crisp White (Card & Modal Surfaces) */

  /* Neutral & Utility Shades */
  --color-text-main: #2D1914;       /* Primary Typography */
  --color-text-muted: #907C72;      /* Secondary Typography & Timestamps */
  --color-border: #F0E5DF;          /* Soft Bakery Divider Border */
  --color-border-subtle: #F6EDE8;   /* Ultra-light Card Dividers */

  /* Semantic Feedback Palette */
  --color-success: #278A4A;         /* Natural Forest Green (Completed / Delivered) */
  --color-success-soft: #EAF6EE;    /* Soft Mint Tint */
  --color-warning: #E6A01B;         /* Honey Amber (Pending / Baking / Low Stock) */
  --color-warning-soft: #FDF6E8;    /* Soft Honey Tint */
  --color-error: #DC4545;           /* Berry Red (Alerts / Out of Stock / Cancelled) */
  --color-error-soft: #FDEEEE;      /* Soft Berry Tint */
}
```

### 2.2 Typography Rules
- **Display Headings (`h1`, `h2`, `h3`, KPI values):** Styled with `'Playfair Display', Georgia, serif`. Conveys warmth, craftsmanship, and artisan pastry elegance.
- **Body Text, Navigation, Metadata & Form Controls:** Styled with `'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif`. Provides high legibility on high-density screens and mobile touch displays.
- **Numerics & Financial Figures:** Rendered with clean tabular figures for precise visual alignment across order tables and POS manifests.

### 2.3 Visual Components
1. **Sidebar Navigation:** A rich espresso brown container (`#2D1914`) featuring the Kenean brand mark, role-specific navigation pills that transition smoothly to raspberry pink (`#E91655`) with a soft glow when active, an inspirational daily quote card (*"Fresh bakes, happy days! ✨"*), and a user profile status badge.
2. **Top Application Bar:** A clean ivory bar (`#FBF7F4`) with page breadcrumbs, Super Admin role-switcher simulation pill, bilingual language switcher (`EN | አማ`), dark/light theme toggle, real-time unread notification bell, and active branch indicator.
3. **Metric & KPI Cards:** Rounded cards with subtle borders (`#F0E5DF`), soft drop shadows, circular category icon containers, large Playfair Display numbers, and upward/downward percentage indicators with embedded sparklines.
4. **Data Tables & Status Badges:** Striped or clean white tables with pastel status pills (e.g., `Delivered` in mint green, `Out for Delivery` in soft lavender, `Preparing` in sky blue, `Pending` in warm amber).

---

## 3. Customer Storefront Website (Public E-Commerce)

The public website serves customers across Dessie and beyond. It is built as a responsive Single Page Application under [`CustomerLayout.vue`](file:///c:/Kenan%20Cake/Client/src/layouts/CustomerLayout.vue).

```mermaid
graph TD
    Home["🏠 Customer Home<br/>(/ or /home)"] --> Shop["🛍️ Shop & Catalog<br/>(/shop)"]
    Home --> Custom3D["🎂 3D Cake Studio<br/>(/custom-cake)"]
    Home --> Branches["📍 Branch Locator<br/>(/branches)"]
    
    Shop --> ProductDetail["🍰 Product Details<br/>(/product/:id)"]
    ProductDetail --> Cart["🛒 Shopping Bag<br/>(/cart)"]
    Custom3D --> Cart
    
    Cart --> Checkout["💳 Checkout Engine<br/>(/checkout)"]
    Checkout --> OrderTracking["📦 Live Order Tracking<br/>(/track-order & /orders/:order_number)"]
```

### 3.1 Customer Home Page
- **Route:** `/` or `/home`
- **Component File:** [`Client/src/views/customer/CustomerHomeView.vue`](file:///c:/Kenan%20Cake/Client/src/views/customer/CustomerHomeView.vue)
- **Features & Architecture:**
  - **3D WebGL Hero Canvas:** Interactive rotating 3D bakery cake rendered via Three.js ([`HeroCake3D.vue`](file:///c:/Kenan%20Cake/Client/src/components/HeroCake3D.vue)) with smooth orbit controls and celebratory particle effects.
  - **Category Quick Navigation:** Visual category pills (Cakes, Pastries, Artisanal Breads, Fasting/Vegan Bakes, Birthday Specials, Beverage Accents).
  - **Promotional Announcement Carousel:** Dynamic hero banners fetched from `GET /api/banners` featuring seasonal bakery discounts and holiday promotions.
  - **Bestsellers Showcase:** Dynamic product cards with instant Add-to-Bag buttons, dietary badges (e.g., *100% Vegan Fasting*), and pricing in Ethiopian Birr (ETB).
  - **Customer Testimonials & Reviews:** Verified customer reviews with 5-star ratings fetched from `GET /api/reviews/featured`.
  - **Artisan Value Pillars:** Visual highlights emphasizing fresh daily baking, real butter, natural Ethiopian honey, and guaranteed cold-chain delivery in Dessie.

### 3.2 Bakery Shop & Catalog Browser
- **Route:** `/shop`
- **Component File:** [`Client/src/views/customer/ShopView.vue`](file:///c:/Kenan%20Cake/Client/src/views/customer/ShopView.vue)
- **Features & Architecture:**
  - **Branch-Specific Stock Filtering:** Integrates with [`BranchPickerModal.vue`](file:///c:/Kenan%20Cake/Client/src/components/BranchPickerModal.vue) allowing customers to select their preferred branch (Piazza HQ, Buabuha, Fuad, or Erobit). All prices and inventory badges adjust to the active branch.
  - **Live Search & Filter Engine:** Debounced keyword search, category selector tabs, and dietary toggles (e.g., *Fasting Bakes* filter).
  - **Sorting Mechanics:** Sort by Popularity, Price (Low to High / High to Low), or Newest Arrivals.
  - **Product Card Presentation:** Implemented via [`ProductCard.vue`](file:///c:/Kenan%20Cake/Client/src/components/ProductCard.vue) featuring high-resolution images, responsive hover elevation, wishlist toggle, stock level status ("In Stock", "Only 3 left", or "Out of Stock"), and quick quantity incrementor.

### 3.3 Product Details & Reviews
- **Route:** `/product/:id`
- **Component File:** [`Client/src/views/customer/ProductDetailView.vue`](file:///c:/Kenan%20Cake/Client/src/views/customer/ProductDetailView.vue)
- **Features & Architecture:**
  - **Multi-Angle Gallery:** Main high-definition viewport with thumbnail switcher.
  - **Branch Inventory Checker:** Real-time query to `GET /api/products/{id}/branch-availability` displaying stock status across all 4 Dessie branches.
  - **Serving Size & Variant Selectors:** Custom cake portion selectors (e.g., 0.5 kg, 1 kg, 2 kg, 3 kg multi-tier) with dynamic price calculation.
  - **Nutritional & Allergen Notices:** Clear disclosure of allergens (egg, dairy, gluten, nuts).
  - **Verified Reviews & Rating Form:** Public customer reviews with star rating breakdown, along with an authenticated submission form (`POST /api/products/{id}/reviews`).

### 3.4 3D Custom Cake Studio (WebGL / Three.js)
- **Route:** `/custom-cake`
- **Component File:** [`Client/src/views/customer/CustomCakeBuilderView.vue`](file:///c:/Kenan%20Cake/Client/src/views/customer/CustomCakeBuilderView.vue)
- **Features & Architecture:**
  - **Interactive 3D Procedural Canvas:** Built with Three.js WebGL. Customers can interactively orbit, pan, and zoom around their bespoke celebration cake.
  - **Customization Parameters:**
    - **Tiers:** Single Tier (Standard Celebration), Double Tier (Engagement / Milestone), Triple Tier (Grand Wedding).
    - **Shape & Dimensions:** Classic Round, Contemporary Square, Romantic Heart.
    - **Sponge & Filling Flavors:** Madagascan Vanilla, Rich Belgian Chocolate, Velvet Cocoa, Strawberry Cream, Mocha Espresso.
    - **Frosting Finish & Color:** Procedural HSV color picker applying realistic frosting textures and gloss levels.
    - **Toppers & Decorations:** 3D rendered occasion toppers (Birthday numbers, Golden Rings, Floral cascade, Confetti pearls).
    - **Custom Cake Inscription:** Real-time text preview rendered on the top sugar plate (e.g., *"Happy 25th Birthday Yohannes!"*).
  - **Automated Snapshot Engine:** Captures high-resolution canvas snapshots using `renderer.domElement.toDataURL('image/png')` and uploads them via `POST /api/custom-cakes/upload-image`.
  - **Quotation Submission:** Submits the complete 3D configuration, snapshot, occasion date, dietary notes, and target branch to `POST /api/custom-cakes`. The request is routed to branch pastry chefs for pricing.

### 3.5 Shopping Bag & Slide-Over Drawer
- **Route:** `/cart` & Slide-Over Component [`CartDrawer.vue`](file:///c:/Kenan%20Cake/Client/src/components/CartDrawer.vue)
- **Store File:** [`Client/src/stores/cart.js`](file:///c:/Kenan%20Cake/Client/src/stores/cart.js)
- **Features & Architecture:**
  - Dual access: A slide-over drawer accessible from any page header, and a full-page cart view.
  - Real-time stock verification against active branch inventory.
  - Promotional discount coupon validator (`POST /api/promotions/validate`).
  - Transparent cost breakdown: Subtotal, VAT (15%), Delivery Surcharge, and Discount Deductions.
  - Automated local storage persistence with server synchronization for authenticated customers (`POST /api/cart/sync`).

### 3.6 Checkout Engine (Delivery & In-Store Pickup)
- **Route:** `/checkout`
- **Component File:** [`Client/src/views/customer/CheckoutView.vue`](file:///c:/Kenan%20Cake/Client/src/views/customer/CheckoutView.vue)
- **Features & Architecture:**
  - **Fulfillment Method Toggle:**
    - **Doorstep Courier Delivery:** Sub-city selection in Dessie (Piazza, Menharia, Robit, Hotie, Kelem Meda, Buabuha), delivery landmark, receiver phone number, and scheduled delivery time slot.
    - **In-Store Counter Pickup:** Branch selection with estimated preparation time.
  - **Payment Gateways Supported:**
    - **Chapa Payment Gateway:** Secure online payment using local debit cards, Mastercard, Visa, or Telebirr web checkout.
    - **Telebirr Direct Mobile Money:** Instructions and reference submission for Telebirr transfers.
    - **Commercial Bank of Ethiopia (CBE Birr):** Bank transfer reference verification.
    - **Cash on Delivery / Counter Settlement:** Pay upon arrival or pickup.
  - **Atomic Transaction Placement:** Calls `POST /api/orders` within an atomic database transaction. Reserves inventory items and generates a unique tracking code (e.g., `ORD-202611-0482`).

### 3.7 Two-Factor Order Tracking & Thermal Receipt
- **Routes:** `/track-order` & `/orders/:order_number`
- **Component Files:** [`OrderTrackingView.vue`](file:///c:/Kenan%20Cake/Client/src/views/customer/OrderTrackingView.vue) & [`OrderStatusView.vue`](file:///c:/Kenan%20Cake/Client/src/views/customer/OrderStatusView.vue)
- **Features & Architecture:**
  - **Two-Factor Lookup:** Requires both the Order Number and Customer Phone Number or Email to prevent unauthorized access.
  - **Visual Order Progression Pipeline:**
    - 🔵 `Pending`: Order received and assigned to branch kitchen.
    - 🟡 `Baking / Preparing`: Pastry chefs are actively baking and decorating.
    - 🟣 `Out for Delivery`: Assigned to branch courier with estimated arrival time.
    - 🟢 `Delivered / Ready for Pickup`: Successfully completed.
  - **Printable Thermal Receipt:** Generates a formatted 80mm or standard A4 receipt complete with order timestamp, line-item pricing, tax breakdowns, pickup QR code, and branch telephone numbers.

### 3.8 Interactive Branch Locator (Leaflet & OpenStreetMap)
- **Route:** `/branches`
- **Component File:** [`Client/src/views/customer/BranchesView.vue`](file:///c:/Kenan%20Cake/Client/src/views/customer/BranchesView.vue)
- **Features & Architecture:**
  - **Interactive Map Canvas:** High-performance Leaflet map centered on Dessie, Ethiopia (`11.1333° N, 39.6333° E`).
  - **Dessie Branch Pins:**
    1. **Main Branch (Piazza HQ):** Commercial Center, Central Kitchen, Dessie Piazza.
    2. **Buabuha Branch:** Near Buabuha High School / Main Road.
    3. **Fuad Branch:** Commercial District, Fuad Building.
    4. **Erobit Branch:** Market Hub, Erobit Center.
  - **Branch Information Cards:** Direct phone contact, operating hours (6:30 AM – 9:30 PM), delivery coverage radii, and "Make My Primary Branch" selector.

### 3.9 Customer Account, Addresses & Authentication
- **Routes:** `/login`, `/register`, `/account`
- **Component Files:** [`LoginView.vue`](file:///c:/Kenan%20Cake/Client/src/views/customer/LoginView.vue), [`RegisterView.vue`](file:///c:/Kenan%20Cake/Client/src/views/customer/RegisterView.vue), [`AccountView.vue`](file:///c:/Kenan%20Cake/Client/src/views/customer/AccountView.vue)
- **Features & Architecture:**
  - **Stateless Bearer Auth:** Stores Sanctum token securely in `localStorage` with automatic renewal and session expiry handling.
  - **Customer Profile:** Manage delivery addresses across Dessie, update phone numbers, and view complete order history with one-click reordering.
  - **Email Verification Flow:** 6-digit cryptographic verification code delivered to customer email.

### 3.10 Support Pages (About, Contact, FAQ)
- **Routes:** `/about`, `/contact`, `/faq`
- **Features:**
  - Inquiries submitted via `POST /api/contact` with rate limiting protection.
  - Comprehensive FAQ covering custom cake lead times (24–48 hours notice), allergen warnings, and refund policies.

---

## 4. Back-Office Management Portal (Admin & Staff Website)

The Back-Office Portal is housed in [`AdminLayout.vue`](file:///c:/Kenan%20Cake/Client/src/layouts/AdminLayout.vue) and protected by `admin.auth` and role-based guards. It gives management and branch staff full operational control over daily bakery activities.

### 4.1 Global Management Layout & Navigation
- **Navigation Sidebar:** High-contrast espresso `#2D1914` background with Lucide icons. Navigation links display active indicators in raspberry pink `#E91655`.
- **Top Header:** Features the Super Admin persona switcher (which enables rapid testing of different roles without logging out), Amharic/English toggle, real-time unread alert badge, and current branch context pill.
- **Responsive Layout:** Dynamically collapses on tablet and mobile viewports with a slide-over mobile drawer.

```mermaid
flowchart LR
    subgraph Roles["10 Operational Roles"]
        SA["Super Admin"]
        MBM["Main Branch Manager"]
        BM["Branch Manager"]
        BA["Branch Admin"]
        BS["Branch Seller"]
        BSC["Branch Seller / Cashier"]
        CS["Cashier"]
        ST["Branch Staff"]
        SV["Servant"]
        DS["Delivery Staff"]
    end

    subgraph Views["19 Back-Office Management Views"]
        V1["Overview & KPIs"]
        V2["Orders & Counter POS"]
        V3["Branch Inventory"]
        V4["Hub Dispatches & Transfers"]
        V5["Custom Cake Studio Pipeline"]
        V6["Catalog & Branch Pricing"]
        V7["Seller Daily Reports (Level 1)"]
        V8["Manager Consolidated Reports (Level 2)"]
        V9["Salaries & Payroll (Level 3)"]
        V10["Branch Setup & Delivery Zones"]
        V11["Users & Role Allocations"]
        V12["Payments & Financial Reconciliation"]
        V13["System Settings & CMS Banners"]
        V14["Notifications & Threshold Alerts"]
        V15["Staff Account & Wage Slip"]
    end

    SA --> V1 & V8 & V9 & V10 & V11 & V12 & V13 & V14 & V15
    MBM --> V1 & V2 & V3 & V4 & V5 & V6 & V8 & V14 & V15
    BM --> V1 & V2 & V3 & V4 & V5 & V6 & V8 & V14 & V15
    BA --> V1 & V2 & V3 & V4 & V5 & V6 & V8 & V14 & V15
    BS --> V2 & V3 & V6 & V7 & V14 & V15
    BSC --> V2 & V3 & V6 & V7 & V14 & V15
    CS --> V2 & V6 & V7 & V14 & V15
    ST --> V2 & V3 & V4 & V6 & V14 & V15
    SV --> V2 & V5 & V14 & V15
    DS --> V2 & V5 & V14 & V15
```

### 4.2 User Roles & Access Control Hierarchy (RBAC)

The platform enforces strict server-side and client-side access control across 10 distinct roles:

| Role Name | Scope | Core Responsibilities & Permitted Views |
|---|---|---|
| **Super Admin** | Network-Wide (All Branches) | Simplified Admin Portal containing exactly 6 approved sections: Dashboard (Overview & KPIs), Users & Staff, Branches, Salary & Wage Settings, Notifications, and My Account. Operational inventory, dispatches, orders, and reports belong to managers and staff. |
| **Main Branch Manager** | Central Hub & Network Overview | Central production hub oversight, stock dispatch creation, multi-branch performance analytics, inventory, and manager report reviews. |
| **Branch Manager** | Single Branch | Local branch operations, stock receiving, inventory management, seller report verification, daily consolidation, and staff management (branch orders and custom cakes handled by Branch Sellers). |
| **Branch Admin** | Single Branch | Local branch administrative management, product pricing overrides, stock counts, and daily report auditing. |
| **Branch Seller** | Single Branch | Counter sales, branch orders management, custom cake request review & pricing quotes for assigned branch, walk-in customer POS ordering, stock lookups, and Level 1 daily sales report compilation. |
| **Branch Seller / Cashier** | Single Branch | Combined counter sales POS, branch orders & custom cakes handling, cash drawer reconciliation, receipt issuance, and Level 1 daily report compilation. |
| **Cashier** | Single Branch | Dedicated cash desk settlement, receipt printing, payment method logging, and cash handover reports. |
| **Branch Staff** | Single Branch | Bakery kitchen operations, order preparation status updates, physical inventory counts, and incoming stock receipt logging. |
| **Servant** | Single Branch | Dining area order assistance, table delivery status tracking, and customer custom cake inquiry assistance. |
| **Delivery Staff** | Single Branch | Order dispatch confirmation, mobile-optimized route viewing, and delivery completion confirmation. |

---

### 4.3 Comprehensive Breakdown of All 19 Management Views

#### 1. Executive Overview & Analytics Dashboard
- **Route:** `/admin/overview`
- **Component File:** [`Client/src/views/admin/OverviewView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/OverviewView.vue)
- **Authorized Roles:** Super Admin, Main Branch Manager, Branch Manager, Branch Admin
- **Features:**
  - **4 Top KPI Cards:** Daily Orders, Revenue Today (ETB), Out for Delivery, and Delivered Today with sparklines and comparison against yesterday.
  - **Delivery Status Breakdown:** Visual progress tracker for Pending, Preparing, Out for Delivery, and Delivered orders.
  - **Best-Selling Pastries:** Ranked list of top-performing items with units sold and total revenue.
  - **Weekly Revenue Area Chart:** Smooth SVG gradient area chart illustrating 7-day revenue performance.
  - **Inventory Low-Stock Alerts:** Alert cards for ingredients/products below safety thresholds with one-click `Reorder` CTAs.
  - **Recent Orders Table:** Live order feed with customer names, item count, total price, pastel status pills, and quick action buttons.
  - **Branch Comparison Matrix (Super Admin):** Multi-branch comparative sales, stock levels, and daily order volumes.

#### 2. Orders Management & POS Counter
- **Route:** `/admin/orders`
- **Component File:** [`Client/src/views/admin/OrdersView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/OrdersView.vue)
- **Authorized Roles:** All Staff Roles
- **Features:**
  - **Interactive Status Tabs:** Filter orders by All, Pending, Baking / Preparing, Out for Delivery, Completed, and Cancelled.
  - **Touchscreen POS Fast Checkout:** Embedded counter ordering mode allowing sellers to quickly add items, select payment methods (Cash, Telebirr, CBE), and finalize in-store sales in under 15 seconds.
  - **Kitchen Workflow Status Transitions:** Seamlessly update orders from `Pending` -> `Preparing` -> `Out for Delivery` -> `Delivered`.
  - **Thermal Receipt Printing:** Instant browser print dialog for 80mm thermal printers with formatted branch header, itemized tax invoice, and pickup QR code.

#### 3. Branch Inventory & Stock Reconciliation
- **Route:** `/admin/inventory`
- **Component File:** [`Client/src/views/admin/InventoryView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/InventoryView.vue)
- **Authorized Roles:** Super Admin, Main Branch Manager, Branch Manager, Branch Admin, Branch Staff, Sellers
- **Features:**
  - Real-time stock counts across bakery items, raw ingredients (flour, butter, sugar, chocolate), and packaging supplies.
  - Low-stock visual warnings (amber for low stock, red for zero stock).
  - Physical stock count adjustment modal with mandatory audit reason logging (Spillage, Expiry, Kitchen Tasting, Count Correction).
  - Complete inventory transaction ledger tracking every stock addition and deduction.

#### 4. Distribution & Central Hub Transfers
- **Route:** `/admin/distribution`
- **Component File:** [`Client/src/views/admin/DistributionView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/DistributionView.vue)
- **Authorized Roles:** Super Admin, Main Branch Manager, Branch Manager, Branch Admin, Branch Staff
- **Features:**
  - **Two-Phase Transfer Architecture:**
    1. **Phase 1 (Dispatch):** Main Branch selects destination branch, packs items, and dispatches the manifest.
    2. **Phase 2 (Receive):** Destination branch inspects delivery, records received quantities, notes discrepancies, and accepts the stock into local inventory.
  - Status pipeline: `Draft` -> `Dispatched / In-Transit` -> `Received` -> `Discrepancy / Resolved`.
  - Full delivery manifest inspection with driver contact details and departure timestamps.

#### 5. New Stock Transfer Manifest
- **Route:** `/admin/transfers/new`
- **Component File:** [`Client/src/views/admin/NewTransferView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/NewTransferView.vue)
- **Authorized Roles:** Super Admin, Main Branch Manager
- **Features:**
  - Multi-item dispatch builder with real-time stock availability validation from the Main Branch central inventory.
  - Prevents over-dispatching items beyond current on-hand warehouse quantities.

#### 6. Custom Cake Commission Pipeline
- **Route:** `/admin/custom-cakes`
- **Component File:** [`Client/src/views/admin/CustomCakesView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/CustomCakesView.vue)
- **Authorized Roles:** All Staff Roles
- **Features:**
  - **3D Render Preview:** Visual inspection of customer 3D cake builder snapshots, including frosting color, tier specifications, and top inscriptions.
  - **Chef Quotation System:** Pastry chefs input bespoke pricing based on ingredients, design complexity, and required lead time.
  - **Deposit & Balance Settlement:** Tracks initial deposit payments and remaining balance upon pickup.
  - **Production Status Pipeline:** `Requested` -> `Quoted` -> `Quote Accepted` -> `In Baking` -> `Ready for Pickup` -> `Delivered`.

#### 7. Products & Dynamic Branch Pricing
- **Route:** `/admin/products`
- **Component File:** [`Client/src/views/admin/ProductsPricesView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/ProductsPricesView.vue)
- **Authorized Roles:** Branch Managers, Branch Admins, Staff, Sellers, Cashiers
- **Features:**
  - Product catalog management: Add new products, edit descriptions, upload food photography, and assign categories.
  - **Branch-Specific Price Overrides:** Allows branches to define localized selling prices while maintaining network baseline pricing.
  - Category manager: Create and organize categories (Cakes, Pastries, Bread, Seasonal).

#### 8. Seller Daily Sales Report (Level 1 Reporting)
- **Route:** `/admin/seller-reports`
- **Component File:** [`Client/src/views/admin/SellerDailyReportView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/SellerDailyReportView.vue)
- **Authorized Roles:** Branch Sellers, Cashiers, Branch Staff
- **Features:**
  - Automated compilation of all sales completed during the seller's active work shift.
  - Clear separation between **Booked Sales** (orders placed) and **Cash Collected** (cash physically in drawer).
  - Payment method breakdown: Cash, Telebirr, CBE Birr, Chapa.
  - Submission pipeline: Submits shift report to the Branch Manager for formal auditing and verification.

#### 9. Manager Consolidated Daily Reports (Level 2 Reporting)
- **Route:** `/admin/manager-reports`
- **Component File:** [`Client/src/views/admin/ManagerOrderReportsView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/ManagerOrderReportsView.vue)
- **Authorized Roles:** Super Admin, Main Branch Manager, Branch Manager, Branch Admin
- **Features:**
  - **Verification Engine:** Branch Managers review individual seller reports, verify cash handovers, and either `Verify & Approve` or `Return with Notes` for corrections.
  - **Consolidation Workflow:** Consolidates all verified seller reports for the branch into a single authoritative Branch Daily Financial Statement.
  - Submits the consolidated statement to Super Admin Headquarters.

#### 10. Salaries & Employee Payroll (Level 3 Governance)
- **Route:** `/admin/salaries`
- **Component File:** [`Client/src/views/admin/SalariesView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/SalariesView.vue)
- **Authorized Roles:** Super Admin Only
- **Features:**
  - Confidential employee compensation profiles decoupled from general user tables.
  - Base salary setup, monthly sales performance bonuses, and deductions.
  - Review and approval workflow for employee wage correction requests.

#### 11. Branch Provisioning & Delivery Zones
- **Route:** `/admin/branches`
- **Component File:** [`Client/src/views/admin/BranchManagementView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/BranchManagementView.vue)
- **Authorized Roles:** Super Admin Only
- **Features:**
  - Provision new bakery branches across Dessie.
  - Configure precise GPS coordinates (Latitude, Longitude) for map rendering.
  - Define custom delivery sub-city zones and delivery fee surcharges.
  - One-click emergency toggle to enable or pause online customer shopping for any individual branch.

#### 12. User Accounts & Role-Based Quotas
- **Route:** `/admin/users`
- **Component File:** [`Client/src/views/admin/UsersRolesView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/UsersRolesView.vue)
- **Authorized Roles:** Super Admin, Main Branch Manager, Branch Manager, Branch Admin
- **Features:**
  - Create staff accounts and assign roles across the 10-tier RBAC system.
  - Immediate account status toggling (`Active`, `Inactive`, `Suspended`).
  - Automatic session invalidation: Suspended accounts have their Sanctum Bearer tokens revoked immediately.
  - Branch staff quota monitoring preventing over-hiring beyond branch allocations.

#### 13. Financial Payments & Reconciliation
- **Route:** `/admin/payments`
- **Component File:** [`Client/src/views/admin/PaymentsView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/PaymentsView.vue)
- **Authorized Roles:** Super Admin, Main Branch Manager, Branch Manager, Branch Admin
- **Features:**
  - Network-wide transaction feed displaying all customer payment attempts.
  - Inspection of payment gateway metadata (Chapa transaction references, Telebirr phone numbers, bank transfer slips).
  - Secure customer refund processing with automated inventory reversal.

#### 14. System Settings & Dynamic CMS Banners
- **Route:** `/admin/settings`
- **Component File:** [`Client/src/views/admin/SettingsView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/SettingsView.vue)
- **Authorized Roles:** Super Admin Only
- **Features:**
  - Storewide parameters: VAT tax rate (default 15%), standard delivery fees, support telephone numbers, and email addresses.
  - CMS Banner Manager: Upload, reorder, or deactivate promotional announcement banners displayed on the customer storefront.
  - Database maintenance triggers: Manual snapshot backup generation and expired cart purge execution.

#### 15. Notification Center & Threshold Rules
- **Route:** `/admin/notifications`
- **Component File:** [`Client/src/views/admin/NotificationsView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/NotificationsView.vue)
- **Authorized Roles:** All Staff Roles
- **Features:**
  - Real-time notification feed: New incoming web orders, custom cake quote requests, stock dispatch notices, and low-inventory warnings.
  - Mark individual or all notifications as read.
  - Customizable alert threshold rules (e.g., trigger SMS or system alert when flour drops below 20 kg).

#### 16. My Account & Staff Wage Transparency
- **Route:** `/admin/my-account`
- **Component File:** [`Client/src/views/admin/MyAccountView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/MyAccountView.vue)
- **Authorized Roles:** All Authenticated Staff Members
- **Features:**
  - Update personal profile, contact information, and security password.
  - Transparent personal earnings view: Staff can review their own base salary, active bonuses, and payment history without exposing other staff members' data.
  - Submit salary correction or bonus review requests directly to Super Admin.

#### 17. System Audit Trail
- **Route:** `/admin/audit-logs`
- **Component File:** [`Client/src/views/admin/AuditLogView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/AuditLogView.vue)
- **Authorized Roles:** Super Admin, Main Branch Manager, Branch Manager
- **Features:**
  - Tamper-evident operational ledger recording every administrative mutation.
  - Logs user ID, IP address, user agent, affected entity, before-and-after JSON state, and precise timestamp.

#### 18. Staff Operational Reports
- **Route:** `/admin/staff-reports` (Redirects to `/admin/seller-reports`)
- **Component File:** [`Client/src/views/admin/StaffReportsView.vue`](file:///c:/Kenan%20Cake/Client/src/views/admin/StaffReportsView.vue)

#### 19. Legacy Reports Redirection
- **Route:** `/admin/reports` (Redirects smoothly to `/admin/overview` maintaining unified analytics)

---

## 5. Frontend Engineering & State Management

The frontend is built using **Vue 3** (Composition API with `<script setup>`) and compiled with **Vite 5**.

### 5.1 Pinia Reactive Store Architecture
The application coordinates state across specialized Pinia stores located in [`Client/src/stores/`](file:///c:/Kenan%20Cake/Client/src/stores):

| Store Name | File Path | Key State & Responsibilities |
|---|---|---|
| `auth` | [`auth.js`](file:///c:/Kenan%20Cake/Client/src/stores/auth.js) | Authenticated user profile, Sanctum token, role verification (`isSuperAdmin`, `isBranchManager`, `isSeller`), login/logout lifecycle. |
| `cart` | [`cart.js`](file:///c:/Kenan%20Cake/Client/src/stores/cart.js) | Cart line items, branch inventory validation, coupon discounts, subtotal/tax/delivery computations, localStorage synchronization. |
| `branch` | [`branch.js`](file:///c:/Kenan%20Cake/Client/src/stores/branch.js) | Active customer branch context (Piazza, Buabuha, Fuad, Erobit), branch catalog filtering, delivery coverage checking. |
| `toast` | [`toast.js`](file:///c:/Kenan%20Cake/Client/src/stores/toast.js) | Non-blocking toast notifications (success, warning, error, info) with configurable auto-dismiss timers. |
| `dialog` | [`dialog.js`](file:///c:/Kenan%20Cake/Client/src/stores/dialog.js) | Modal confirmation dialogs for destructive actions (e.g., cancel order, adjust inventory, delete user). |
| `theme` | [`theme.js`](file:///c:/Kenan%20Cake/Client/src/stores/theme.js) | Controls dark/light mode classes on `<html>` with system preference detection. |
| `locale` | [`locale.js`](file:///c:/Kenan%20Cake/Client/src/stores/locale.js) | Language switcher toggle between English (`en`) and Amharic (`am` / አማርኛ). |
| `wishlist` | [`wishlist.js`](file:///c:/Kenan%20Cake/Client/src/stores/wishlist.js) | Favorite products list with instant local storage saving and server synchronization. |

### 5.2 Routing Pipeline & Navigation Guards
The router in [`Client/src/router/index.js`](file:///c:/Kenan%20Cake/Client/src/router/index.js) enforces strict navigation lifecycle guards:
1. **Authentication Guard:** Verifies presence of a valid Sanctum token before accessing any `/admin/*` child route.
2. **Role Authorization Guard:** Matches `to.meta.roles` against `user.role`. If unauthorized, redirects to the user's primary landing view (e.g., sellers to `/admin/orders`, managers to `/admin/overview`).
3. **Smooth Page Transitions:** Coordinates with [`usePageTransition.js`](file:///c:/Kenan%20Cake/Client/src/composables/usePageTransition.js) and `waitForPageLeave()` to ensure exit animations complete before new views render.
4. **Dynamic Metadata:** Automatically updates document `<title>` and `<meta name="description">` tags for SEO.

### 5.3 Reusable UI Components & Composables
- [`ProductCard.vue`](file:///c:/Kenan%20Cake/Client/src/components/ProductCard.vue): Consistent bakery item presentation with image loading fallbacks, price displays, and stock badges.
- [`BranchPickerModal.vue`](file:///c:/Kenan%20Cake/Client/src/components/BranchPickerModal.vue): Accessible modal allowing customers to switch their preferred branch at any time.
- [`ToastNotification.vue`](file:///c:/Kenan%20Cake/Client/src/components/ToastNotification.vue): Floating notification container rendering animated status toasts.
- [`ModalDialog.vue`](file:///c:/Kenan%20Cake/Client/src/components/ModalDialog.vue): Reusable accessible modal dialog with backdrop blur and escape key listeners.
- [`EmptyState.vue`](file:///c:/Kenan%20Cake/Client/src/components/EmptyState.vue) & [`ErrorState.vue`](file:///c:/Kenan%20Cake/Client/src/components/ErrorState.vue): Standardized visual illustrations for zero-data views and network failures.

---

## 6. Backend RESTful API Reference for the Website

The Laravel 11 backend exposes RESTful JSON endpoints defined in [`Backend/routes/api.php`](file:///c:/Kenan%20Cake/Backend/routes/api.php).

### 6.1 Authentication & Profile APIs
| Method | Endpoint | Access | Description / Rate Limit |
|---|---|---|---|
| `POST` | `/api/auth/login` | Public | Staff & customer login. Returns Sanctum token. *Throttled: 5/min* |
| `POST` | `/api/auth/register` | Public | Customer account registration. *Throttled: 60/min* |
| `POST` | `/api/auth/send-verification-code` | Public | Dispatches 6-digit email confirmation code. *Throttled: 15/min* |
| `POST` | `/api/auth/verify-email` | Public | Confirms email code and activates account. *Throttled: 30/min* |
| `POST` | `/api/auth/forgot-password` | Public | Generates password reset token. *Throttled: 30/min* |
| `POST` | `/api/auth/reset-password` | Public | Resets user password with valid token. *Throttled: 30/min* |
| `GET` | `/api/auth/user` | Authenticated | Returns current authenticated user and role profile. |
| `POST` | `/api/auth/logout` | Authenticated | Revokes current Sanctum Bearer token. |
| `PATCH` | `/api/auth/profile` | Authenticated | Updates user profile name, email, or telephone. |
| `POST` | `/api/auth/change-password` | Authenticated | Validates existing password and applies new password. |

### 6.2 Catalog, Branch & Pricing APIs
| Method | Endpoint | Access | Description |
|---|---|---|---|
| `GET` | `/api/branches` | Public | List of all active Dessie branches with coordinates and hours. |
| `GET` | `/api/branches/{id}/delivery-zones` | Public | Returns sub-cities and delivery fee surcharges for a branch. |
| `GET` | `/api/categories` | Public | List of all active product categories. |
| `GET` | `/api/products` | Public | Catalog listing with optional `?branch_id=` and `?category_id=`. |
| `GET` | `/api/products/{id}` | Public | Detailed product data with nutritional notes and allergen info. |
| `GET` | `/api/products/{id}/branch-availability` | Public | Stock availability and localized pricing across all branches. |
| `POST` | `/api/admin/products` | Protected | Create a new product. *Roles: Managers, Admins, Staff* |
| `PATCH` | `/api/admin/products/{id}` | Protected | Update product details. *Roles: Managers, Admins, Staff* |
| `DELETE` | `/api/admin/products/{id}` | Protected | Soft-delete product. *Roles: Managers, Admins, Staff* |
| `PUT` | `/api/admin/branch-prices` | Protected | Batch update branch-specific selling prices. |

### 6.3 Cart, Orders & Checkout APIs
| Method | Endpoint | Access | Description |
|---|---|---|---|
| `GET` | `/api/cart` | Public / Auth | Retrieve customer database-backed shopping cart. |
| `POST` | `/api/cart/sync` | Public / Auth | Synchronize local storage items with database cart. |
| `POST` | `/api/promotions/validate` | Public | Validate promotional coupon code and calculate discount. |
| `POST` | `/api/orders` | Public / Auth | Submit customer web order. Runs in DB transaction. *Throttled: 30/min* |
| `POST` | `/api/orders/track` | Public | Two-factor order lookup (`order_number` + `phone`). *Throttled: 15/min* |
| `GET` | `/api/admin/orders` | Protected | Management orders feed (scoped to user's branch). |
| `POST` | `/api/admin/orders/pos` | Protected | Fast counter POS order creation by branch staff. |
| `PATCH` | `/api/admin/orders/{id}/status` | Protected | Transition order status (`Pending` -> `Preparing` -> `Delivered`). |
| `PATCH` | `/api/admin/orders/{id}/branch` | Super Admin | Reassign order fulfillment to a different branch. |

### 6.4 3D Custom Cake Commission APIs
| Method | Endpoint | Access | Description |
|---|---|---|---|
| `POST` | `/api/custom-cakes/upload-image` | Public | Upload WebGL 3D canvas snapshot image. *Throttled: 60/min* |
| `POST` | `/api/custom-cakes` | Public / Auth | Submit bespoke custom cake commission. *Throttled: 30/min* |
| `GET` | `/api/admin/custom-cakes` | Protected | List custom cake requests for the branch. |
| `PATCH` | `/api/admin/custom-cakes/{id}/quote` | Protected | Pastry chef submits pricing quote for custom cake. |
| `POST` | `/api/custom-cakes/{id}/accept-quote` | Authenticated | Customer accepts quotation and initiates deposit payment. |
| `PATCH` | `/api/admin/custom-cakes/{id}/status` | Protected | Advance custom cake baking and completion workflow. |

### 6.5 Logistics, Transfers & Inventory APIs
| Method | Endpoint | Access | Description |
|---|---|---|---|
| `GET` | `/api/admin/inventory` | Protected | Current stock counts and low-stock alerts for the branch. |
| `POST` | `/api/admin/inventory/adjust` | Protected | Record physical stock adjustment with mandatory audit reason. |
| `GET` | `/api/admin/transfers/dashboard` | Protected | Overview of active two-phase stock dispatches and receipts. |
| `POST` | `/api/admin/dispatches` | Hub Managers | Create and dispatch stock transfer manifest from Main Branch. |
| `POST` | `/api/admin/dispatches/{id}/receive` | Branch Staff | Destination branch confirms receipt of items and quantities. |

### 6.6 Three-Level Hierarchical Sales Reporting APIs
| Method | Endpoint | Access | Description |
|---|---|---|---|
| `GET` | `/api/admin/reports/seller/today-orders` | Branch Sellers | List orders processed by the active seller during shift. |
| `POST` | `/api/admin/reports/seller/daily` | Branch Sellers | Level 1: Submit daily shift sales report to Branch Manager. |
| `GET` | `/api/admin/reports/manager/seller-reports` | Branch Managers | Level 2: Review submitted seller reports for the branch. |
| `POST` | `/api/admin/reports/manager/verify/{id}` | Branch Managers | Audit, verify, or return seller shift report with notes. |
| `POST` | `/api/admin/reports/manager/consolidate-and-submit` | Branch Managers | Consolidate verified reports into Branch Daily Statement. |
| `GET` | `/api/admin/reports/super-admin/overview` | Super Admin | Level 3: Review network-wide consolidated financial reports. |
| `POST` | `/api/admin/reports/super-admin/consolidated/{id}/verify` | Super Admin | Headquarters formal verification and audit sign-off. |

### 6.7 Financial, Payroll & Administration APIs
| Method | Endpoint | Access | Description |
|---|---|---|---|
| `GET` | `/api/admin/payments` | Managers / Admins | Financial transaction ledger and gateway references. |
| `POST` | `/api/payments/webhook` | Public | Chapa payment webhook with fail-closed HMAC-SHA256 verification. |
| `GET` | `/api/admin/salaries` | Super Admin | Confidential employee salary and compensation ledger. |
| `PUT` | `/api/admin/salaries/{userId}` | Super Admin | Update base salary or bonus allocations for an employee. |
| `GET` | `/api/admin/salaries/my-account` | Authenticated Staff | Staff personal wage slip and bonus transparency view. |
| `POST` | `/api/admin/database/backup` | Super Admin | Generates encrypted database snapshot and verifies integrity. |

---

## 7. Database Schema & Entity-Relationship Architecture

The database runs on **MySQL 8.0 / MariaDB** using the **InnoDB engine** with strict foreign keys, high-precision GPS coordinates, and row-level locking (`lockForUpdate()`).

```mermaid
erDiagram
    BRANCHES ||--o{ USERS : employs
    BRANCHES ||--o{ BRANCH_INVENTORY : tracks
    BRANCHES ||--o{ BRANCH_PRODUCT_PRICES : overrides
    BRANCHES ||--o{ ORDERS : fulfills
    BRANCHES ||--o{ CUSTOM_CAKE_REQUESTS : prepares
    BRANCHES ||--o{ STOCK_DISPATCHES : dispatches_from
    BRANCHES ||--o{ STOCK_DISPATCHES : receives_at
    BRANCHES ||--o{ SELLER_DAILY_REPORTS : compiles
    BRANCHES ||--o{ DELIVERY_ZONES : covers

    USERS ||--o{ ORDERS : places
    USERS ||--|| EMPLOYEE_PROFILES : compensated_by
    USERS ||--o{ SELLER_DAILY_REPORTS : authors
    USERS ||--o{ AUDIT_LOGS : performs

    CATEGORIES ||--o{ PRODUCTS : groups
    PRODUCTS ||--o{ BRANCH_INVENTORY : stocked_as
    PRODUCTS ||--o{ BRANCH_PRODUCT_PRICES : priced_at
    PRODUCTS ||--o{ ORDER_ITEMS : contains
    PRODUCTS ||--o{ STOCK_DISPATCH_ITEMS : dispatched_as

    ORDERS ||--o{ ORDER_ITEMS : includes
    ORDERS ||--o{ PAYMENTS : settled_by
    STOCK_DISPATCHES ||--o{ STOCK_DISPATCH_ITEMS : manifests
```

### 7.1 Primary Database Tables
1. **`branches`:** Stores physical branch records (ID, name, unique branch code, type `Main` or `Regular`, GPS latitude/longitude, phone, operating status, and `is_shopping_enabled`).
2. **`users`:** Staff and customer accounts (ID, name, email, phone, encrypted password, role, branch assignment, and account status `Active`, `Inactive`, or `Suspended`).
3. **`employee_profiles`:** Confidential compensation profiles decoupled from user tables (ID, user ID, base salary in ETB, bonus rate, bank account details).
4. **`categories`:** Product categories (ID, name, slug, description, display order).
5. **`products`:** Master product catalog (ID, category ID, name, slug, baseline price, description, image path, dietary flags, is_active).
6. **`branch_product_prices`:** Branch-specific price overrides (branch ID, product ID, override price in ETB).
7. **`branch_inventory`:** Local stock counts per branch (branch ID, product ID / ingredient name, current quantity on hand, unit, reorder threshold).
8. **`orders`:** Customer and POS orders (ID, order number, customer ID, branch ID, fulfillment type `Delivery` or `Pickup`, subtotal, tax, delivery fee, discount, total in ETB, status `Pending`, `Preparing`, `Out for Delivery`, `Delivered`, `Cancelled`, payment method, delivery address, timestamps).
9. **`order_items`:** Individual line items inside an order (order ID, product ID, quantity, unit price, line total, custom specifications).
10. **`custom_cake_requests`:** Bespoke 3D cake commissions (ID, customer ID, branch ID, tier count, shape, flavor, frosting color hex, topper type, inscription text, snapshot image URL, quoted price in ETB, deposit paid, status).
11. **`stock_dispatches` & `stock_dispatch_items`:** Two-phase central hub inventory transfer manifests (ID, manifest code, source branch ID, destination branch ID, status, dispatcher user ID, receiver user ID, items, dispatched quantities, received quantities).
12. **`seller_daily_reports` & `consolidated_order_reports`:** Three-level daily sales financial reconciliations (report ID, branch ID, author user ID, verifying manager user ID, booked sales, cash collected, breakdown by payment gateway, status `Draft`, `Submitted`, `Verified`, `Consolidated`, `Approved`).
13. **`payments`:** Financial payment records (ID, order ID, gateway `Chapa`, `Telebirr`, `CBE`, `Cash`, transaction reference, amount, currency `ETB`, status `Pending`, `Successful`, `Failed`, `Refunded`).
14. **`website_settings` & `banners`:** Storefront configuration parameters (tax rate, delivery fee, store phone, email, hero banner images, promo text, active flags).

---

## 8. Configuration, Development & Production Deployment

### 8.1 Local Development Setup

#### 1. Backend API (Laravel 11)
```powershell
# Navigate to backend directory
cd "c:\Kenan Cake\Backend"

# Ensure dependencies are installed
composer install

# Configure environment (.env)
# Verify DB_DATABASE=kenan_cake_db, DB_USERNAME=root, DB_PASSWORD=
php artisan key:generate

# Run database migrations
php artisan migrate

# Launch local development server
php artisan serve --host=127.0.0.1 --port=8000
```

#### 2. Frontend Application (Vue 3 + Vite)
```powershell
# Navigate to client directory
cd "c:\Kenan Cake\Client"

# Ensure npm dependencies are installed
npm install

# Launch Vite development server
npm run dev -- --host 0.0.0.0 --port 5173
```
The website is now accessible in any browser:
- **Customer Storefront:** `http://localhost:5173/`
- **Management Portal:** `http://localhost:5173/admin`

### 8.2 Production Build & Optimization
To compile the frontend for production deployment:
```powershell
cd "c:\Kenan Cake\Client"
npm run build
```
- **Output Directory:** `c:\Kenan Cake\Client\dist`
- **Compilation Output:** Optimized HTML, compressed CSS chunks, and split vendor JavaScript chunks (`vendor-core`, `vendor-leaflet`, `vendor-three`).
- Zero compilation errors, fully ready for static file serving via Nginx.

### 8.3 Production Nginx Reverse Proxy Configuration
Below is the standard production Nginx block for deploying the Kenean Cake & Bread web platform:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name keneancake.com www.keneancake.com;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name keneancake.com www.keneancake.com;

    # SSL Certificates
    ssl_certificate /etc/letsencrypt/live/keneancake.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/keneancake.com/privkey.pem;

    # Root Directory for Vue 3 SPA Build
    root /var/www/kenan-cake/Client/dist;
    index index.html;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    # Gzip Compression
    gzip on;
    gzip_types text/plain text/css application/json application/javascript text/xml application/xml application/xml+rss text/javascript image/svg+xml;

    # Frontend SPA Fallback
    location / {
        try_files $uri $uri/ /index.html;
    }

    # Backend API Ingress
    location /api {
        proxy_pass http://127.0.0.1:8000;
        proxy_http_version 1.1;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }

    # Public Storage Disks (Product Images & 3D Snapshots)
    location /storage {
        alias /var/www/kenan-cake/Backend/storage/app/public;
        expires 30d;
        add_header Cache-Control "public, max-age=2592000, immutable";
    }

    # Static Assets Cache Headers
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, max-age=31536000, immutable";
    }
}
```

---

## 9. Conclusion & Maintenance Summary
The **Kenean Cake & Bread Website** delivers a complete, secure, and modern digital presence tailored to the bakery's multi-branch physical operations in Dessie, Ethiopia.

### Quick File Directory Reference
- **Design Tokens:** [`Client/src/assets/dashboard-theme.css`](file:///c:/Kenan%20Cake/Client/src/assets/dashboard-theme.css)
- **Customer Storefront Views:** [`Client/src/views/customer/`](file:///c:/Kenan%20Cake/Client/src/views/customer)
- **Management Portal Views:** [`Client/src/views/admin/`](file:///c:/Kenan%20Cake/Client/src/views/admin)
- **3D Cake Studio:** [`Client/src/views/customer/CustomCakeBuilderView.vue`](file:///c:/Kenan%20Cake/Client/src/views/customer/CustomCakeBuilderView.vue)
- **Branch GIS Map:** [`Client/src/views/customer/BranchesView.vue`](file:///c:/Kenan%20Cake/Client/src/views/customer/BranchesView.vue)
- **API Routes:** [`Backend/routes/api.php`](file:///c:/Kenan%20Cake/Backend/routes/api.php)
- **API Controllers:** [`Backend/app/Http/Controllers/`](file:///c:/Kenan%20Cake/Backend/app/Http/Controllers)
