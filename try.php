<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bestseller Products</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    /* Reset and base styles */
body {
  font-family: 'Inter', Arial, sans-serif;
  margin: 0;
  color: #191919;
  background: #fafbfc;
}
.breadcrumb {
  background: #fff;
  padding: 12px 32px;
  font-size: 13px;
  color: #888;
}
.container {
  display: flex;
  padding: 0 32px;
  margin-top: 12px;
}
.sidebar {
  flex: 0 0 280px;
  background: #fff;
  padding: 24px 20px 0 0;
  min-height: 100vh;
  border-radius: 10px;
  border: 1px solid #ececec;
  margin-right: 32px;
}
.main-content {
  width: 100%;
  min-width: 0;
}
/* Sidebar */
.filter-section {
  margin-bottom: 30px;
}
.filter-section h3 {
  margin: 0 0 14px 0;
  font-size: 15px;
  color: #222;
  font-weight: 600;
}
.filter-list {
  list-style: none;
  padding: 0;
  margin: 0;
}
.filter-list li {
  margin-bottom: 8px;
  font-size: 15px;
}
.filter-list label {
  margin-left: 7px;
  cursor: pointer;
}
.filter-list span {
  color: #aaa;
  font-size: 13px;
}
.multi-col {
  columns: 2;
}
.reset-btn {
  background: none;
  border: none;
  color: #bebebe;
  text-align: right;
  cursor: pointer;
  font-size: 13px;
  margin-top: 8px;
  margin-bottom: 0;
  padding: 0;
}
.price-slider {
  margin: 10px 0;
}
.price-slider input[type="range"] {
  width: 100%;
  margin: 0;
}
.price-values {
  display: flex;
  gap: 4px;
  align-items: center;
  font-size: 13px;
  margin-top: 4px;
}
.price-values input[type="number"] {
  width: 45px;
  border: 1px solid #ececec;
  border-radius: 4px;
  padding: 4px 6px;
  font-size: 13px;
  font-family: inherit;
  background: #f7f7f7;
}
.sidebar-promo {
  border-radius: 8px;
  overflow: hidden;
  margin-top: 30px;
  text-align: center;
  background: #f8e6d2;
  padding: 0 0 18px 0;
  box-shadow: 0 4px 16px 0 rgba(0,0,0,0.07);
}
.sidebar-promo img {
  width: 100%;
  display: block;
}
.promo-text {
  color: #533820;
  font-size: 16px;
  margin-top: 7px;
}
.promo-text .small {
  font-size: 13px;
  color: #845b3e;
}

/* Main Content */
.top-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.top-header h2 {
  font-size: 20px;
  font-weight: 700;
}
.sort-by {
  color: #888;
  font-size: 15px;
  display: flex;
  align-items: center;
  gap: 7px;
}
.sort-by select {
  padding: 6px 20px 6px 10px;
  border-radius: 4px;
  border: 1px solid #ececec;
  font-size: 15px;
  font-family: inherit;
  background: #fff;
  outline: none;
}

/* Banner */
.promo-banner {
  background: #fff7e5;
  border-radius: 12px;
  display: flex;
  align-items: center;
  margin: 30px 0 36px 0;
  height: 110px;
  padding: 0 24px;
  justify-content: space-between;
  min-width: 0;
}
.promo-content {
  flex: 2;
}
.promo-badge {
  background: #ff9f43;
  color: #fff;
  border-radius: 50%;
  padding: 10px 15px;
  font-size: 16px;
  font-weight: 700;
  position: absolute;
  left: 38px;
  top: 20px;
  z-index: 2;
  display: inline-block;
  transform: translateY(-10px);
}
.promo-content h3 {
  font-size: 23px;
  margin: 0 0 13px 0;
  font-weight: 700;
  color: #533820;
}
.shop-now {
  background: #ff9f43;
  border: none;
  border-radius: 3px;
  color: #fff;
  font-size: 15px;
  padding: 8px 22px;
  cursor: pointer;
  font-weight: 600;
}
.promo-banner img {
  max-width: 180px;
  max-height: 90px;
  margin-left: 18px;
  border-radius: 7px;
  box-shadow: 0 4px 18px #ffe5b7;
}

/* Products Grid */
.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill,minmax(220px,1fr));
  gap: 23px;
}
.product-card {
  background: #fff;
  border-radius: 9px;
  overflow: hidden;
  box-shadow: 0 4px 16px 0 rgba(0,0,0,0.04);
  border: 1px solid #ececec;
  transition: box-shadow 0.3s;
  position: relative;
  display: flex;
  flex-direction: column;
}
.product-card:hover {
  box-shadow: 0 8px 32px 0 rgba(0,0,0,0.11);
  border-color: #ff9f43;
}
.product-img {
  position: relative;
  background: #f6f6f6;
  height: 180px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.product-img img {
  max-width: 95%;
  max-height: 90%;
  display: block;
}
.product-actions {
  position: absolute;
  right: 12px;
  bottom: 12px;
  display: flex;
  gap: 7px;
}
.product-actions .icon {
  background: #fff;
  border: none;
  border-radius: 50%;
  width: 34px;
  height: 34px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  box-shadow: 0 2px 8px rgba(0,0,0,0.09);
  color: #bcbcbc;
  font-size: 17px;
  transition: color 0.2s, box-shadow 0.2s;
}
.product-actions .icon:hover {
  color: #ff9f43;
  box-shadow: 0 2px 12px #fffadd;
}
.badge.discount {
  position: absolute;
  top: 15px;
  right: 12px;
  background: #ff4d4f;
  color: #fff;
  border-radius: 18px;
  font-size: 13px;
  font-weight: 600;
  padding: 4px 14px;
  z-index: 2;
}
.product-info {
  padding: 15px 15px 14px 15px;
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}
.product-title {
  font-size: 15px;
  font-weight: 500;
  margin-bottom: 7px;
}
.product-pricing {
  font-size: 15px;
  font-weight: 700;
  color: #ff9f43;
  margin-bottom: 8px;
  display: flex;
  gap: 10px;
  align-items: center;
}
.old-price {
  text-decoration: line-through;
  color: #c0c0c0;
  font-weight: 400;
}
.product-rating {
  font-size: 13px;
  color: #ffd600;
  display: flex;
  gap: 8px;
  align-items: center;
}
.product-rating .reviews {
  color: #888;
  font-size: 12px;
  margin-left: 7px;
}
.stars {
  color: #ffd600;
}

.pagination {
  margin: 38px 0 28px 0;
  display: flex;
  gap: 8px;
  align-items: center;
  justify-content: flex-end;
}
.page-btn {
  background: #fff;
  border: 1px solid #ececec;
  color: #888;
  border-radius: 6px;
  padding: 6px 13px;
  font-size: 15px;
  margin: 0 2px;
  cursor: pointer;
  font-weight: 500;
  transition: background 0.17s, color 0.19s;
}
.page-btn.active,
.page-btn:hover {
  background: #ff9f43;
  color: #fff;
  border-color: #ff9f43;
}

/* Responsive */
@media (max-width: 1100px) {
  .container {
    flex-direction: column;
    padding: 0 10px;
  }
  .sidebar {
    margin-right: 0;
    margin-bottom: 24px;
    min-height: unset;
    width: 100%;
    padding: 18px 8px 0 8px;
  }
  .main-content {
    min-width: 0;
    width: 100%;
  }
}
@media (max-width: 750px) {
  .sidebar,
  .breadcrumb {
    padding: 16px 6px;
  }
  .promo-banner {
    flex-direction: column;
    height: auto;
    padding: 18px;
    align-items: flex-start;
  }
  .promo-banner img {
    margin: 15px 0 0 0;
    max-width: 100%;
  }
  .products-grid {
    grid-template-columns: 1fr 1fr;
    gap: 18px;
  }
}
@media (max-width: 480px) {
  .products-grid {
    grid-template-columns: 1fr;
    gap: 12px;
  }
  .main-content {
    padding: 0;
  }
  .sidebar-promo img {
    height: 95px;
  }
}

  </style>
</head>
<body>
  <nav class="breadcrumb">
    <span>Home / Bestseller</span>
  </nav>
  <div class="container">
    <aside class="sidebar">
      <div class="filter-section">
        <h3>Categories</h3>
        <ul class="filter-list">
          <li><input type="checkbox" id="bagel"><label for="bagel">Bagel <span>(8)</span></label></li>
          <li><input type="checkbox" id="bakers-rack"><label for="bakers-rack">Baker's rack <span>(22)</span></label></li>
          <li><input type="checkbox" id="beans"><label for="beans">Beans <span>(12)</span></label></li>
          <li><input type="checkbox" id="bestseller"><label for="bestseller">Bestseller <span>(22)</span></label></li>
          <li><input type="checkbox" id="biscuit"><label for="biscuit">Biscuit <span>(6)</span></label></li>
          <li><input type="checkbox" id="bread"><label for="bread">Bread <span>(8)</span></label></li>
          <li><input type="checkbox" id="breakfast"><label for="breakfast">Breakfast <span>(16)</span></label></li>
        </ul>
      </div>
      <div class="filter-section">
        <h3>Filter</h3>
        <span>22 products</span>
      </div>
      <div class="filter-section">
        <h3>Price</h3>
        <span class="small">The highest price is ₹1000</span>
        <div class="price-slider">
          <input type="range" min="0" max="67" step="1" id="priceRange">
          <div class="price-values">
            <input type="number" min="0" max="67" value="0" id="minPrice"> -
            <input type="number" min="0" max="67" value="67" id="maxPrice">
          </div>
        </div>
        <button class="reset-btn">Reset</button>
      </div>
      <div class="filter-section">
        <h3>Size</h3>
        <ul class="filter-list multi-col">
          <li><input type="checkbox" id="1kg"><label for="1kg">1kg <span>(19)</span></label></li>
          <li><input type="checkbox" id="2kg"><label for="2kg">2kg <span>(9)</span></label></li>
          <li><input type="checkbox" id="3kg"><label for="3kg">3kg <span>(8)</span></label></li>
          <li><input type="checkbox" id="5kg"><label for="5kg">5kg <span>(9)</span></label></li>
          <li><input type="checkbox" id="7kg"><label for="7kg">7kg <span>(10)</span></label></li>
          <li><input type="checkbox" id="10kg"><label for="10kg">10kg <span>(1)</span></label></li>
          <li><input type="checkbox" id="1ltr"><label for="1ltr">1ltr <span>(1)</span></label></li>
        </ul>
        <button class="reset-btn">Reset</button>
      </div>
      <div class="filter-section">
        <h3>Material</h3>
        <ul class="filter-list">
          <li><input type="checkbox" id="canada"><label for="canada">Canada <span>(2)</span></label></li>
          <li><input type="checkbox" id="german"><label for="german">German <span>(1)</span></label></li>
          <li><input type="checkbox" id="germany"><label for="germany">Germany <span>(4)</span></label></li>
          <li><input type="checkbox" id="greek"><label for="greek">Greek <span>(1)</span></label></li>
          <li><input type="checkbox" id="india"><label for="india">India <span>(12)</span></label></li>
        </ul>
        <button class="reset-btn">Reset</button>
      </div>
      <div class="filter-section">
        <h3>Brand</h3>
        <ul class="filter-list">
          <li><input type="checkbox" id="vegist"><label for="vegist">Vegist <span>(22)</span></label></li>
        </ul>
        <button class="reset-btn">Reset</button>
      </div>
      <div class="filter-section">
        <h3>Product type</h3>
        <ul class="filter-list">
          <li><input type="checkbox" id="vegetable"><label for="vegetable">Vegetable <span>(1)</span></label></li>
        </ul>
        <button class="reset-btn">Reset</button>
      </div>
      <div class="filter-section">
        <h3>Availability</h3>
        <ul class="filter-list">
          <li><input type="checkbox" id="in-stock"><label for="in-stock">In stock <span>(22)</span></label></li>
          <li><input type="checkbox" id="out-of-stock"><label for="out-of-stock">Out of stock <span>(1)</span></label></li>
        </ul>
        <button class="reset-btn">Reset</button>
      </div>
      <div class="sidebar-promo">
        <img src="img/logo_4fb2fd33-71bc-449e-ba9f-517aafe2b723.webp" alt="Bakery Shop">
        <div class="promo-text"><span>Bakery shop</span><br><span class="small">Premium Quality</span></div>
      </div>
    </aside>
    <main class="main-content">
      <div class="top-header">
        <h2>Bestseller (22)</h2>
        <div class="sort-by">
          Sort by:
          <select>
            <option>Alphabetically, Z–A</option>
            <option>Alphabetically, A–Z</option>
            <option>Price, low to high</option>
            <option>Price, high to low</option>
          </select>
        </div>
      </div>
      <!-- <div class="promo-banner">
        <div class="promo-content">
          <span class="promo-badge">30% off</span>
          <h3>Bakery product flat 30% off</h3>
          <button class="shop-now">Shop Now</button>
        </div>
        <img src="https://images.unsplash.com/photo-1502741338009-cac2772e18bc?auto=format&fit=crop&w=600&q=80" alt="Bakery Product">
      </div> -->
      <div class="products-grid">
        <!-- Sample Product Card -->
        <div class="product-card">
          <div class="product-img">
            <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80" alt="Tomato">
            <span class="badge discount">32%</span>
            <div class="product-actions">
              <button class="icon"><i class="fa-regular fa-heart"></i></button>
              <button class="icon"><i class="fa-regular fa-eye"></i></button>
              <button class="icon"><i class="fa-solid fa-basket-shopping"></i></button>
            </div>
          </div>
          <div class="product-info">
            <div class="product-title">Vegetable tomato</div>
            <div class="product-pricing">
              <span class="price">$55.00</span>
              <span class="old-price">$65.00</span>
            </div>
            <div class="product-rating">
              <span class="stars">★★★★★</span>
              <span class="reviews">No reviews</span>
            </div>
          </div>
        </div>
        <!-- Repeat above for more products or use JavaScript to populate -->
      </div>
      <div class="pagination">
        <button class="page-btn active">1</button>
        <button class="page-btn">2</button>
        <button class="page-btn">&gt;</button>
      </div>
    </main>
  </div>
  <script>
    // --- Price Range Slider Sync ---
const priceRange = document.getElementById('priceRange');
const minPriceInput = document.getElementById('minPrice');
const maxPriceInput = document.getElementById('maxPrice');
if (priceRange && minPriceInput && maxPriceInput) {
  priceRange.addEventListener('input', e => {
    minPriceInput.value = 0;
    maxPriceInput.value = e.target.value;
  });
  minPriceInput.addEventListener('change', () => {
    if (+minPriceInput.value < 0) minPriceInput.value = 0;
    if (+minPriceInput.value > +maxPriceInput.value)
      minPriceInput.value = maxPriceInput.value;
  });
  maxPriceInput.addEventListener('change', () => {
    if (+maxPriceInput.value > 67) maxPriceInput.value = 67;
    if (+maxPriceInput.value < +minPriceInput.value)
      maxPriceInput.value = minPriceInput.value;
    priceRange.value = maxPriceInput.value;
  });
}

// --- Reset Buttons for Filters ---
document.querySelectorAll('.reset-btn').forEach(btn => {
  btn.addEventListener('click', function () {
    const section = btn.closest('.filter-section');
    if (!section) return;
    section.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
    if (section.querySelector('#minPrice')) minPriceInput.value = 0;
    if (section.querySelector('#maxPrice')) {
      maxPriceInput.value = 67;
      priceRange.value = 67;
    }
  });
});

// --- Pagination ---
const pageBtns = document.querySelectorAll('.page-btn');
pageBtns.forEach(btn => {
  btn.addEventListener('click', function() {
    pageBtns.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  });
});

// --- Product Actions (Wishlist/Quick View/Cart) ---
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.product-actions .icon').forEach(iconBtn => {
    iconBtn.addEventListener('click', e => {
      let action = '';
      if (iconBtn.querySelector('.fa-heart')) action = 'Added to wishlist!';
      else if (iconBtn.querySelector('.fa-eye')) action = 'Quick view!';
      else if (iconBtn.querySelector('.fa-basket-shopping')) action = 'Added to cart!';
      iconBtn.classList.add('active-action');
      setTimeout(() => iconBtn.classList.remove('active-action'), 700);
      if(action) alert(action);
    });
  });
});

  </script>
</body>
</html>
