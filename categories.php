<?php
session_start();
require_once __DIR__ . '/config/database.php';

// Get category_id from URL parameter
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;

// Get all categories
try {
    $categories_stmt = $pdo->query('SELECT * FROM categories ORDER BY name');
    $categories = $categories_stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = "Database error: " . $e->getMessage();
    $categories = [];
}

// Get products by category or all products
try {
    if ($category_id) {
        // Get category information
        $cat_stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
        $cat_stmt->execute([$category_id]);
        $current_category = $cat_stmt->fetch();
        
        if (!$current_category) {
            header('Location: categories.php');
            exit;
        }
        
        // Get products by category
        $products_stmt = $pdo->prepare('
            SELECT p.*, c.name as category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.id 
            WHERE p.category_id = ? 
            ORDER BY p.created_at DESC
        ');
        $products_stmt->execute([$category_id]);
        $products = $products_stmt->fetchAll();
        
        $page_title = $current_category['name'];
        $breadcrumb_category = $current_category['name'];
    } else {
        // Get all products
        $products_stmt = $pdo->query('
            SELECT p.*, c.name as category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.id 
            ORDER BY p.created_at DESC
        ');
        $products = $products_stmt->fetchAll();
        
        $page_title = "All Products";
        $breadcrumb_category = "All Products";
    }
} catch (PDOException $e) {
    $error_message = "Database error: " . $e->getMessage();
    $products = [];
}

include 'header.php';
?>

<!--start page content-->
<div class="page-content">

   <!--start breadcrumb-->
   <div class="py-4 border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0"> 
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="categories.php">Categories</a></li>
          <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($breadcrumb_category) ?></li>
        </ol>
      </nav>
    </div>
   </div>
   <!--end breadcrumb-->

   <!--start product grid-->
   <section class="py-4">
    <h5 class="mb-0 fw-bold d-none">Product Grid</h5>
    <div class="container">
      <div class="btn btn-dark btn-ecomm d-xl-none position-fixed top-50 start-0 translate-middle-y"  data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbarFilter"><span><i class="bi bi-funnel me-1"></i> Filters</span></div>
       <div class="row">
          <div class="col-12 col-xl-3 filter-column">
              <nav class="navbar navbar-expand-xl flex-wrap p-0">
                <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbarFilter" aria-labelledby="offcanvasNavbarFilterLabel">
                  <div class="offcanvas-header">
                    <h5 class="offcanvas-title mb-0 fw-bold text-uppercase" id="offcanvasNavbarFilterLabel">Filters</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                  </div>
                  <div class="offcanvas-body">
                    <div class="filter-sidebar">
                      <div class="card rounded-0">
                        <div class="card-header d-none d-xl-block bg-transparent">
                            <h5 class="mb-0 fw-bold">Filters</h5>
                        </div>
                        <div class="card-body">
                          <div class="mb-4">
                            <h6 class="fw-bold mb-3">Categories</h6>
                            <div class="categories">
                              <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $category): ?>
                                  <div class="form-check category-item">
                                    <input class="form-check-input" type="checkbox" value="<?= $category['id'] ?>" id="cat_<?= $category['id'] ?>" 
                                           <?= ($category_id == $category['id']) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="cat_<?= $category['id'] ?>">
                                      <span class="category-name"><?= htmlspecialchars($category['name']) ?></span>
                                      <?php
                                        // Đếm số sản phẩm trong category
                                        try {
                                            $count_stmt = $pdo->prepare('SELECT COUNT(*) as count FROM products WHERE category_id = ?');
                                            $count_stmt->execute([$category['id']]);
                                            $count = $count_stmt->fetch();
                                            echo '<span class="product-number">(' . $count['count'] . ')</span>';
                                        } catch (PDOException $e) {
                                            echo '<span class="product-number">(0)</span>';
                                        }
                                      ?>
                                    </label>
                                  </div>
                                <?php endforeach; ?>
                              <?php else: ?>
                                <p class="text-muted">No categories found</p>
                              <?php endif; ?>
                            </div>
                          </div>
                          
                          <div class="mb-4">
                            <h6 class="fw-bold mb-3">Price Range</h6>
                            <div class="Price-wrapper">
                              <div class="input-group">
                                <input type="number" class="form-control" placeholder="Min Price" id="minPrice">
                                <span class="input-group-text bg-light border-0">-</span>
                                <input type="number" class="form-control" placeholder="Max Price" id="maxPrice">
                                <button type="button" class="btn btn-primary" onclick="filterByPrice()">
                                  <i class="bi bi-search"></i>
                                </button>
                              </div>
                            </div>
                          </div>
                          
                          <div class="mb-3">
                            <h6 class="fw-bold mb-3">Sort By</h6>
                            <div class="sorting-wrapper">
                              <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="sort" value="newest" id="sortNewest" checked>
                                <label class="form-check-label" for="sortNewest">Newest First</label>
                              </div>
                              <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="sort" value="price_low" id="sortPriceLow">
                                <label class="form-check-label" for="sortPriceLow">Price: Low to High</label>
                              </div>
                              <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="sort" value="price_high" id="sortPriceHigh">
                                <label class="form-check-label" for="sortPriceHigh">Price: High to Low</label>
                              </div>
                              <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="sort" value="name" id="sortName">
                                <label class="form-check-label" for="sortName">Name: A to Z</label>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </nav>
          </div>
          <div class="col-12 col-xl-9">
            <div class="shop-right-sidebar">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between bg-light p-3 rounded">
                     <div class="product-count fw-bold text-primary"><?= count($products) ?> Items Found</div>
                     <div class="view-type hstack gap-2 d-none d-xl-flex">
                      <p class="mb-0 fw-bold">Grid:</p>
                      <div>
                        <a href="javascript:;" class="grid-type-3 d-flex gap-1" onclick="setGridView('grid-3')" title="3 Columns">
                          <span></span>
                          <span></span>
                          <span></span>
                        </a>
                      </div>
                      <div>
                        <a href="javascript:;" class="grid-type-3 d-flex gap-1 active" onclick="setGridView('grid-4')" title="4 Columns">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        </a>
                      </div>
                   </div>
                     <form>
                      <div class="input-group" style="width: 200px;">
                        <span class="input-group-text bg-transparent border-0 fw-bold">Sort:</span>
                        <select class="form-select" id="sortSelect" onchange="sortProducts()">
                          <option value="newest" selected>What's New</option>
                          <option value="price_low">Price: Low to High</option>
                          <option value="price_high">Price: High to Low</option>
                          <option value="name">Name: A to Z</option>
                        </select>
                      </div>
                    </form> 
                  </div>
                </div>
              </div>

              <?php if (!empty($products)): ?>
              <div class="product-grid mt-4" id="productGrid">
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                  <?php foreach ($products as $product): ?>
                    <div class="col">
                      <div class="card h-100">
                        <div class="position-relative overflow-hidden">
                          <div class="product-options d-flex align-items-center justify-content-center gap-3 mx-auto position-absolute bottom-0 start-0 end-0">
                            <a href="javascript:;" onclick="addToWishlist(<?= $product['id'] ?>)" title="Add to Wishlist">
                              <i class="bi bi-heart fs-5"></i>
                            </a>
                            <a href="javascript:;" onclick="addToCart(<?= $product['id'] ?>, 1)" title="Add to Cart">
                              <i class="bi bi-basket3 fs-5"></i>
                            </a>
                            <a href="product-details.php?id=<?= $product['id'] ?>" title="View Details">
                              <i class="bi bi-zoom-in fs-5"></i>
                            </a>
                          </div>
                          <a href="product-details.php?id=<?= $product['id'] ?>" class="d-block">
                            <?php if (!empty($product['thumbnail'])): ?>
                              <img src="assets/images/product-images/<?= htmlspecialchars($product['thumbnail']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                            <?php else: ?>
                              <img src="assets/images/featured-products/01.webp" class="card-img-top" alt="Default Product Image">
                            <?php endif; ?>
                          </a>
                        </div>
                        <div class="card-body d-flex flex-column">
                          <h5 class="mb-2 fw-bold product-short-title"><?= htmlspecialchars($product['name']) ?></h5>
                          <p class="mb-3 product-short-name"><?= htmlspecialchars($product['category_name']) ?></p>
                          <div class="product-price mt-auto">
                            <div class="h4 fw-bold text-primary mb-0">$<?= number_format($product['price'], 2) ?></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div><!--end row-->
              </div>
              <?php else: ?>
              <div class="text-center py-5">
                <i class="bi bi-inbox display-1 text-muted"></i>
                <h4 class="mt-3">No Products Found</h4>
                <p class="text-muted">No products available in this category.</p>
                <a href="categories.php" class="btn btn-dark btn-ecomm">View All Products</a>
              </div>
              <?php endif; ?>

            </div>
          </div>
       </div><!--end row-->
    </div>
  </section>
   <!--start product details-->

</div>
<!--end page content-->

<style>
/* Category Filter Styling */
.category-item {
    margin-bottom: 12px;
    padding: 10px;
    border-radius: 8px;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.category-item:hover {
    background-color: #f8f9fa;
    border-color: #e9ecef;
    transform: translateX(5px);
}

.category-item input[type="checkbox"]:checked + label {
    color: #0d6efd;
    font-weight: 600;
}

.category-item input[type="checkbox"]:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

.category-name {
    font-weight: 500;
    font-size: 1rem;
}

.product-number {
    color: #6c757d;
    font-size: 0.85em;
    margin-left: 8px;
    background-color: #e9ecef;
    padding: 2px 8px;
    border-radius: 12px;
}

/* Product Grid Styling */
.product-grid .card {
    border: 1px solid #e9ecef;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    height: 100%;
}

.product-grid .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    border-color: #0d6efd;
}

.product-grid .card-img-top {
    height: 250px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-grid .card:hover .card-img-top {
    transform: scale(1.05);
}

.product-options {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    padding: 10px;
    border-radius: 8px;
    margin: 10px;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.product-grid .card:hover .product-options {
    opacity: 1;
}

.product-options a {
    color: #6c757d;
    text-decoration: none;
    padding: 8px;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.product-options a:hover {
    color: #0d6efd;
    background-color: #f8f9fa;
    transform: scale(1.1);
}

.product-short-title {
    font-size: 1.1rem;
    line-height: 1.3;
    margin-bottom: 8px;
}

.product-short-name {
    color: #6c757d;
    font-size: 0.9rem;
    margin-bottom: 12px;
}

.product-price .h6 {
    font-size: 1.2rem;
    margin: 0;
}

/* Filter Sidebar Styling */
.filter-sidebar .card {
    border: 1px solid #e9ecef;
    border-radius: 12px;
}

.filter-sidebar .card-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-bottom: 1px solid #dee2e6;
    border-radius: 12px 12px 0 0;
}

.filter-sidebar h6 {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    border: 1px solid #dee2e6;
}

/* Price Range Styling */
.Price-wrapper .input-group {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
}

.Price-wrapper .form-control {
    border: none;
    padding: 12px;
}

.Price-wrapper .btn {
    padding: 12px 16px;
    border-radius: 0 8px 8px 0;
}

/* Grid View Buttons */
.grid-type-3 {
    display: flex;
    gap: 2px;
    padding: 8px;
    border-radius: 6px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.grid-type-3 span {
    width: 8px;
    height: 8px;
    background-color: #dee2e6;
    border-radius: 2px;
    transition: all 0.3s ease;
}

.grid-type-3.active span,
.grid-type-3:hover span {
    background-color: #0d6efd;
}

.grid-type-3:hover {
    background-color: #f8f9fa;
}

/* Responsive Design */
@media (max-width: 768px) {
    .product-grid .card-img-top {
        height: 200px;
    }
    
    .category-item {
        padding: 8px;
    }
    
    .product-options {
        opacity: 1;
        background: rgba(255,255,255,0.9);
    }
}
</style>

<script>
// Filter by price
function filterByPrice() {
    const minPrice = document.getElementById('minPrice').value;
    const maxPrice = document.getElementById('maxPrice').value;
    
    if (minPrice || maxPrice) {
        let url = 'categories.php';
        if (<?= $category_id ?: 'null' ?>) {
            url += '?category=<?= $category_id ?>';
        }
        
        if (minPrice) url += (url.includes('?') ? '&' : '?') + 'min_price=' + minPrice;
        if (maxPrice) url += (url.includes('?') ? '&' : '') + 'max_price=' + maxPrice;
        
        window.location.href = url;
    }
}

// Sort products
function sortProducts() {
    const sortBy = document.getElementById('sortSelect').value;
    let url = 'categories.php';
    
    if (<?= $category_id ?: 'null' ?>) {
        url += '?category=<?= $category_id ?>';
    }
    
    url += (url.includes('?') ? '&' : '?') + 'sort=' + sortBy;
    window.location.href = url;
}

// Set grid view
function setGridView(type) {
    const productGrid = document.getElementById('productGrid');
    const gridButtons = document.querySelectorAll('.grid-type-3');
    const clickedButton = event.target.closest('.grid-type-3');
    
    // Remove active class from all buttons
    gridButtons.forEach(btn => btn.classList.remove('active'));
    
    // Add active class to clicked button
    if (clickedButton) {
        clickedButton.classList.add('active');
    }
    
    // Update grid classes
    const row = productGrid.querySelector('.row');
    if (type === 'grid-3') {
        row.className = 'row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4';
    } else {
        row.className = 'row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4';
    }
}

// Add to cart function
function addToCart(productId, quantity) {
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count in header
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                cartCount.textContent = data.cart_count;
            }
            
            // Show success message
            if (typeof toastr !== 'undefined') {
                toastr.success('Product added to cart successfully!');
            } else {
                alert('Product added to cart successfully!');
            }
        } else {
            if (typeof toastr !== 'undefined') {
                toastr.error(data.message || 'Failed to add product to cart');
            } else {
                alert(data.message || 'Failed to add product to cart');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (typeof toastr !== 'undefined') {
            toastr.error('An error occurred while adding to cart');
        } else {
            alert('An error occurred while adding to cart');
        }
    });
}

// Add to wishlist function (placeholder)
function addToWishlist(productId) {
    if (typeof toastr !== 'undefined') {
        toastr.info('Wishlist feature coming soon!');
    } else {
        alert('Wishlist feature coming soon!');
    }
}

// Category filter checkboxes
document.addEventListener('DOMContentLoaded', function() {
    const categoryCheckboxes = document.querySelectorAll('input[type="checkbox"]');
    
    // Check if there's a category parameter in URL and check the corresponding checkbox
    const urlParams = new URLSearchParams(window.location.search);
    const categoryId = urlParams.get('category');
    
    if (categoryId) {
        const checkbox = document.getElementById('cat_' + categoryId);
        if (checkbox) {
            checkbox.checked = true;
        }
    }
    
    categoryCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                // Uncheck other checkboxes
                categoryCheckboxes.forEach(cb => {
                    if (cb !== this) cb.checked = false;
                });
                
                // Redirect to category page
                window.location.href = 'categories.php?category=' + this.value;
            }
        });
    });
    
    // Add click event to header category links to check corresponding checkboxes
    const headerCategoryLinks = document.querySelectorAll('header .nav-link[href*="categories.php?category="]');
    headerCategoryLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            const categoryId = href.split('=')[1];
            
            // Check the corresponding checkbox
            const checkbox = document.getElementById('cat_' + categoryId);
            if (checkbox) {
                checkbox.checked = true;
            }
            
            // Redirect to the category page
            window.location.href = href;
        });
    });
});
</script>

<?php include 'footer.php'; ?>