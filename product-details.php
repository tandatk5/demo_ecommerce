<?php 
include 'header.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Connect to database
require_once __DIR__ . '/config/database.php';

// Get product information
$product = null;
$product_images = [];
$category_name = '';

if ($product_id > 0) {
    // Query product with category name
    $stmt = $pdo->prepare('
        SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.id = ?
    ');
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if ($product) {
        $category_name = $product['category_name'];
        
        // Get product additional images
        $img_stmt = $pdo->prepare('SELECT * FROM product_images WHERE product_id = ? ORDER BY id');
        $img_stmt->execute([$product_id]);
        $product_images = $img_stmt->fetchAll();
    }
}

// If product not found, redirect to home page
if (!$product) {
    header('Location: index.php');
    exit;
}
?>
<!--end top header-->


<!--start page content-->
<div class="page-content">


  <!--start breadcrumb-->
  <div class="py-4 border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="categories.php">Shop</a></li>
          <?php if ($category_name): ?>
          <li class="breadcrumb-item"><a href="categories.php?id=<?= $product['category_id'] ?>"><?= htmlspecialchars($category_name) ?></a></li>
          <?php endif; ?>
          <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->


  <!--start product details-->
  <section class="py-4">
    <div class="container">
      <div class="row g-4">
        <div class="col-12 col-xl-7">
          <div class="product-images">
            <div class="main-image-container mb-4">
              <?php if ($product['thumbnail']): ?>
              <!-- Main Image -->
              <div class="main-image-wrapper position-relative overflow-hidden rounded-3" id="mainImageContainer">
                <img src="assets/images/product-images/<?= htmlspecialchars($product['thumbnail']) ?>" 
                     class="img-fluid w-100 main-product-image" 
                     id="mainProductImage"
                     alt="<?= htmlspecialchars($product['name']) ?>"
                     style="height: 500px; object-fit: cover;">
                <div class="image-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center opacity-0">
                  <div class="zoom-icon">
                    <i class="bi bi-zoom-in fs-1 text-white"></i>
                  </div>
                </div>
              </div>
              <?php endif; ?>
            </div>
            
            <!-- Thumbnail Images -->
            <div class="thumbnail-images">
              <div class="row g-3">
                <?php if ($product['thumbnail']): ?>
                <div class="col-3">
                  <div class="thumbnail-item active" onclick="changeMainImage('<?= htmlspecialchars($product['thumbnail']) ?>')">
                    <img src="assets/images/product-images/<?= htmlspecialchars($product['thumbnail']) ?>" 
                         class="img-fluid rounded border" 
                         alt="<?= htmlspecialchars($product['name']) ?>"
                         style="height: 100px; object-fit: cover;">
                  </div>
                </div>
                <?php endif; ?>
                
                <?php foreach ($product_images as $image): ?>
                <div class="col-3">
                  <div class="thumbnail-item" onclick="changeMainImage('<?= htmlspecialchars($image['image_url']) ?>')">
                    <img src="assets/images/product-images/<?= htmlspecialchars($image['image_url']) ?>" 
                         class="img-fluid rounded border" 
                         alt="<?= htmlspecialchars($product['name']) ?>"
                         style="height: 100px; object-fit: cover;">
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-xl-5">
          <div class="product-info">
            <div class="product-header mb-4">
              <h2 class="product-title fw-bold mb-2 text-primary"><?= htmlspecialchars($product['name']) ?></h2>
              <?php if ($product['descriptions']): ?>
              <p class="mb-0 text-muted fs-5"><?= htmlspecialchars($product['descriptions']) ?></p>
              <?php endif; ?>
            </div>
            
            <div class="product-rating mb-4">
              <div class="rating-badge d-inline-flex align-items-center gap-2 bg-light p-3 rounded-3">
                <div class="rating-score">
                  <span class="rating-number fw-bold fs-4">4.8</span>
                  <i class="bi bi-star-fill ms-1 text-warning fs-5"></i>
                </div>
                <div class="vr mx-2"></div>
                <div class="rating-text">
                  <span class="fw-bold">162</span> Ratings
                </div>
              </div>
            </div>
            
            <div class="product-price-section mb-4">
              <div class="price-display d-flex align-items-center gap-3 mb-2">
                <div class="current-price">
                  <span class="h2 fw-bold text-primary"><?= number_format($product['price'], 0, ',', '.') ?>₫</span>
                </div>
                <?php if ($product['price'] > 1000000): ?>
                <div class="original-price">
                  <span class="h5 fw-light text-muted text-decoration-line-through"><?= number_format($product['price'] * 1.5, 0, ',', '.') ?>₫</span>
                </div>
                <div class="discount-badge">
                  <span class="badge bg-danger fs-6">33% OFF</span>
                </div>
                <?php endif; ?>
              </div>
              <p class="fw-bold mb-0 text-success fs-6">
                <i class="bi bi-check-circle me-2"></i>Inclusive of all taxes
              </p>
            </div>
            
            <!-- Stock Information -->
            <div class="stock-info mb-4">
              <div class="stock-badge d-inline-flex align-items-center gap-2 p-3 rounded-3 <?= $product['stock'] > 0 ? 'bg-success bg-opacity-10' : 'bg-danger bg-opacity-10' ?>">
                <i class="bi <?= $product['stock'] > 0 ? 'bi-check-circle text-success' : 'bi-x-circle text-danger' ?> fs-5"></i>
                <span class="fw-bold <?= $product['stock'] > 0 ? 'text-success' : 'text-danger' ?>">
                  <?php if ($product['stock'] > 0): ?>
                    <?= $product['stock'] ?> items available
                  <?php else: ?>
                    Out of stock
                  <?php endif; ?>
                </span>
              </div>
            </div>

            <!-- Pet Information -->
            <div class="pet-info mt-4">
              <h6 class="fw-bold mb-3">Pet Information</h6>
              <div class="row g-3">
                <div class="col-6">
                  <div class="info-item">
                    <span class="text-muted">Age:</span>
                    <span class="fw-bold ms-2">2-3 months</span>
                  </div>
                </div>
                <div class="col-6">
                  <div class="info-item">
                    <span class="text-muted">Gender:</span>
                    <span class="fw-bold ms-2">Male</span>
                  </div>
                </div>
                <div class="col-6">
                  <div class="info-item">
                    <span class="text-muted">Breed:</span>
                    <span class="fw-bold ms-2">Munchkin</span>
                  </div>
                </div>
                <div class="col-6">
                  <div class="info-item">
                    <span class="text-muted">Health:</span>
                    <span class="fw-bold ms-2 text-success">Vaccinated</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Additional Images -->
            <?php if (!empty($product_images)): ?>
            <div class="additional-images mt-4">
              <h6 class="fw-bold mb-3">More Photos</h6>
              <div class="d-flex align-items-center gap-3">
                <?php foreach (array_slice($product_images, 0, 4) as $image): ?>
                <div class="additional-img">
                  <a href="javascript:;" onclick="changeMainImage('<?= htmlspecialchars($image['image_url']) ?>')">
                    <img src="assets/images/product-images/<?= htmlspecialchars($image['image_url']) ?>" width="65" height="65" alt="" class="rounded border">
                  </a>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
            <?php endif; ?>
            <div class="cart-buttons mt-4">
              <div class="buttons d-flex flex-column gap-3">
                <button class="btn btn-lg btn-primary px-5 py-3 add-to-cart-btn" data-product-id="<?= $product['id'] ?>">
                  <i class="bi bi-basket2 me-2"></i>Add to Cart
                </button>
                <button class="btn btn-lg btn-outline-primary px-5 py-3">
                  <i class="bi bi-heart me-2"></i>Add to Wishlist
                </button>
                <button class="btn btn-lg btn-outline-secondary px-5 py-3">
                  <i class="bi bi-share me-2"></i>Share
                </button>
              </div>
            </div>
            <hr class="my-3">
            <div class="product-info">
              <h6 class="fw-bold mb-3">Product Details</h6>
              <?php if ($product['descriptions']): ?>
                <p class="mb-1"><?= nl2br(htmlspecialchars($product['descriptions'])) ?></p>
              <?php else: ?>
                <p class="mb-1">There are many variations of passages of Lorem Ipsum</p>
                <p class="mb-1">All the Lorem Ipsum generators on the Internet tend to repeat</p>
                <p class="mb-1">Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece</p>
                <p class="mb-1">The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested.</p>
              <?php endif; ?>
            </div>
            <hr class="my-3">
            <div class="customer-ratings">
              <h6 class="fw-bold mb-3">Customer Ratings</h6>
              <div class="d-flex align-items-center gap-4 gap-lg-5 flex-wrap flex-lg-nowrap">
                <div class="">
                  <h1 class="mb-2 fw-bold">4.8<span class="fs-5 ms-2 text-warning"><i class="bi bi-star-fill"></i></span></h1>
                  <p class="mb-0">3.8k Verified Buyers</p>
                </div>
                <div class="vr d-none d-lg-block"></div>
                <div class="w-100">
                  <div class="rating-wrrap hstack gap-2 align-items-center">
                    <p class="mb-0">5</p>
                    <div class=""><i class="bi bi-star"></i></div>
                    <div class="progress flex-grow-1 mb-0 rounded-0" style="height: 4px;">
                      <div class="progress-bar bg-success" role="progressbar" style="width: 75%"></div>
                    </div>
                    <p class="mb-0">1528</p>
                  </div>
                  <div class="rating-wrrap hstack gap-2 align-items-center">
                    <p class="mb-0">4</p>
                    <div class=""><i class="bi bi-star"></i></div>
                    <div class="progress flex-grow-1 mb-0 rounded-0" style="height: 4px;">
                      <div class="progress-bar bg-success" role="progressbar" style="width: 65%"></div>
                    </div>
                    <p class="mb-0">253</p>
                  </div>
                  <div class="rating-wrrap hstack gap-2 align-items-center">
                    <p class="mb-0">3</p>
                    <div class=""><i class="bi bi-star"></i></div>
                    <div class="progress flex-grow-1 mb-0 rounded-0" style="height: 4px;">
                      <div class="progress-bar bg-info" role="progressbar" style="width: 45%"></div>
                    </div>
                    <p class="mb-0">258</p>
                  </div>
                  <div class="rating-wrrap hstack gap-2 align-items-center">
                    <p class="mb-0">2</p>
                    <div class=""><i class="bi bi-star"></i></div>
                    <div class="progress flex-grow-1 mb-0 rounded-0" style="height: 4px;">
                      <div class="progress-bar bg-warning" role="progressbar" style="width: 35%"></div>
                    </div>
                    <p class="mb-0">78</p>
                  </div>
                  <div class="rating-wrrap hstack gap-2 align-items-center">
                    <p class="mb-0">1</p>
                    <div class=""><i class="bi bi-star"></i></div>
                    <div class="progress flex-grow-1 mb-0 rounded-0" style="height: 4px;">
                      <div class="progress-bar bg-danger" role="progressbar" style="width: 25%"></div>
                    </div>
                    <p class="mb-0">27</p>
                  </div>
                </div>
              </div>
            </div>

            <hr class="my-3">
            <div class="customer-reviews">
              <h6 class="fw-bold mb-3">Pet Adoption Reviews (156)</h6>
              <div class="reviews-wrapper">
                <div class="d-flex flex-column flex-lg-row gap-3">
                  <div class=""><span class="badge bg-green rounded-0">5<i class="bi bi-star-fill ms-1"></i></span></div>
                  <div class="flex-grow-1">
                    <p class="mb-2">Amazing experience! The puppy we adopted is healthy, well-trained, and came with all necessary vaccinations. The staff was incredibly helpful throughout the process.</p>
                    <div class="review-img">
                      <img src="assets/images/featured-products/05.webp" alt="" width="70">
                    </div>
                    <div class="d-flex flex-column flex-sm-row gap-3 mt-3">
                      <div class="hstack flex-grow-1 gap-3">
                        <p class="mb-0">Sarah Johnson</p>
                        <div class="vr"></div>
                        <div class="date-posted">15 Dec 2023</div>
                      </div>
                      <div class="hstack">
                        <div class=""><i class="bi bi-hand-thumbs-up me-2"></i>68</div>
                        <div class="mx-3"></div>
                        <div class=""><i class="bi bi-hand-thumbs-down me-2"></i>24</div>
                      </div>
                    </div>
                  </div>
                </div>
                <hr>
                <div class="d-flex flex-column flex-lg-row gap-3">
                  <div class=""><span class="badge bg-green rounded-0">4<i class="bi bi-star-fill ms-1"></i></span></div>
                  <div class="flex-grow-1">
                    <p class="mb-2">Great selection of cats! Our new kitten is playful and affectionate. The adoption process was smooth and they provided helpful care instructions.</p>
                    <div class="review-img">
                      <img src="assets/images/featured-products/02.webp" alt="" width="70">
                    </div>
                    <div class="d-flex flex-column flex-sm-row gap-3 mt-3">
                      <div class="hstack flex-grow-1 gap-3">
                        <p class="mb-0">Mike Chen</p>
                        <div class="vr"></div>
                        <div class="date-posted">8 Dec 2023</div>
                      </div>
                      <div class="hstack">
                        <div class=""><i class="bi bi-hand-thumbs-up me-2"></i>58</div>
                        <div class="mx-3"></div>
                        <div class=""><i class="bi bi-hand-thumbs-down me-2"></i>34</div>
                      </div>
                    </div>
                  </div>
                </div>
                <hr>
                <div class="d-flex flex-column flex-lg-row gap-3">
                  <div class=""><span class="badge bg-warning rounded-0 text-dark">3<i class="bi bi-star-fill ms-1"></i></span></div>
                  <div class="flex-grow-1">
                    <p class="mb-2">The bird we adopted is beautiful but took longer to adjust than expected. Staff was supportive with follow-up care advice.</p>
                    <div class="review-img">
                      <img src="assets/images/featured-products/04.webp" alt="" width="70">
                    </div>
                    <div class="d-flex flex-column flex-sm-row gap-3 mt-3">
                      <div class="hstack flex-grow-1 gap-3">
                        <p class="mb-0">Emma Davis</p>
                        <div class="vr"></div>
                        <div class="date-posted">22 Nov 2023</div>
                      </div>
                      <div class="hstack">
                        <div class=""><i class="bi bi-hand-thumbs-up me-2"></i>98</div>
                        <div class="mx-3"></div>
                        <div class=""><i class="bi bi-hand-thumbs-down me-2"></i>41</div>
                      </div>
                    </div>
                  </div>
                </div>
                <hr>
                <div class="d-flex flex-column flex-lg-row gap-3">
                  <div class=""><span class="badge bg-danger rounded-0">2<i class="bi bi-star-fill ms-1"></i></span></div>
                  <div class="flex-grow-1">
                    <p class="mb-2">The rabbit had some health issues that weren't disclosed initially. However, they did provide medical support and replacement options.</p>
                    <div class="review-img">
                      <img src="assets/images/featured-products/01.webp" alt="" width="70">
                    </div>
                    <div class="d-flex flex-column flex-sm-row gap-3 mt-3">
                      <div class="hstack flex-grow-1 gap-3">
                        <p class="mb-0">David Wilson</p>
                        <div class="vr"></div>
                        <div class="date-posted">18 Nov 2023</div>
                      </div>
                      <div class="hstack">
                        <div class=""><i class="bi bi-hand-thumbs-up me-2"></i>26</div>
                        <div class="mx-3"></div>
                        <div class=""><i class="bi bi-hand-thumbs-down me-2"></i>89</div>
                      </div>
                    </div>
                  </div>
                </div>
                <hr>
                <div class="text-center">
                  <a href="javascript:;" class="btn btn-ecomm btn-outline-dark">View All Reviews<i class="bi bi-arrow-right ms-2"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div><!--end row-->
    </div>
  </section>
  <!--start product details-->


  <!--start product details-->
  <section class="section-padding">
    <div class="container">
      <div class="separator pb-3">
        <div class="line"></div>
        <h3 class="mb-0 h3 fw-bold">Similar Products</h3>
        <div class="line"></div>
      </div>
      <div class="similar-products">
        <?php
        // Lấy sản phẩm tương tự (cùng danh mục, khác sản phẩm hiện tại)
        $similar_stmt = $pdo->prepare('
            SELECT * FROM products 
            WHERE category_id = ? AND id != ? 
            ORDER BY created_at DESC 
            LIMIT 8
        ');
        $similar_stmt->execute([$product['category_id'], $product_id]);
        $similar_products = $similar_stmt->fetchAll();
        ?>
        
        <?php if (!empty($similar_products)): ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
          <?php foreach ($similar_products as $similar): ?>
          <div class="col">
            <div class="card h-100">
              <div class="position-relative overflow-hidden">
                <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                  <a href="javascript:;" onclick="addToWishlist(<?= $similar['id'] ?>)" title="Add to Wishlist">
                    <i class="bi bi-heart fs-5"></i>
                  </a>
                  <a href="javascript:;" onclick="addToCart(<?= $similar['id'] ?>, 1)" title="Add to Cart">
                    <i class="bi bi-basket3 fs-5"></i>
                  </a>
                  <a href="product-details.php?id=<?= $similar['id'] ?>" title="View Details">
                    <i class="bi bi-zoom-in fs-5"></i>
                  </a>
                </div>
                <a href="product-details.php?id=<?= $similar['id'] ?>" class="d-block">
                  <?php if ($similar['thumbnail']): ?>
                    <img src="assets/images/product-images/<?= htmlspecialchars($similar['thumbnail']) ?>" 
                         alt="<?= htmlspecialchars($similar['name']) ?>" 
                         class="card-img-top" 
                         style="object-fit:cover; height:250px; width:100%;">
                  <?php else: ?>
                    <img src="assets/images/featured-products/01.webp" 
                         alt="Default Product Image" 
                         class="card-img-top" 
                         style="object-fit:cover; height:250px; width:100%;">
                  <?php endif; ?>
                </a>
              </div>
              <div class="card-body d-flex flex-column">
                <h5 class="mb-2 fw-bold product-short-title"><?= htmlspecialchars($similar['name']) ?></h5>
                <p class="mb-3 product-short-name text-muted"><?= mb_strimwidth(htmlspecialchars($similar['descriptions'] ?? 'Beautiful pet available for adoption'), 0, 60, '...') ?></p>
                <div class="product-price mt-auto">
                  <div class="h5 fw-bold text-primary mb-0"><?= number_format($similar['price'], 0, ',', '.') ?>₫</div>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php else: ?>
        <!-- Nếu không có sản phẩm tương tự, hiển thị sản phẩm mới nhất -->
        <?php
        $latest_stmt = $pdo->query('SELECT * FROM products ORDER BY created_at DESC LIMIT 8');
        $latest_products = $latest_stmt->fetchAll();
        ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
          <?php foreach ($latest_products as $latest): ?>
          <div class="col">
            <div class="card h-100">
              <div class="position-relative overflow-hidden">
                <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                  <a href="javascript:;" onclick="addToWishlist(<?= $latest['id'] ?>)" title="Add to Wishlist">
                    <i class="bi bi-heart fs-5"></i>
                  </a>
                  <a href="javascript:;" onclick="addToCart(<?= $latest['id'] ?>, 1)" title="Add to Cart">
                    <i class="bi bi-basket3 fs-5"></i>
                  </a>
                  <a href="product-details.php?id=<?= $latest['id'] ?>" title="View Details">
                    <i class="bi bi-zoom-in fs-5"></i>
                  </a>
                </div>
                <a href="product-details.php?id=<?= $latest['id'] ?>" class="d-block">
                  <?php if ($latest['thumbnail']): ?>
                    <img src="assets/images/product-images/<?= htmlspecialchars($latest['thumbnail']) ?>" 
                         alt="<?= htmlspecialchars($latest['name']) ?>" 
                         class="card-img-top" 
                         style="object-fit:cover; height:250px; width:100%;">
                  <?php else: ?>
                    <img src="assets/images/featured-products/01.webp" 
                         alt="Default Product Image" 
                         class="card-img-top" 
                         style="object-fit:cover; height:250px; width:100%;">
                  <?php endif; ?>
                </a>
              </div>
              <div class="card-body d-flex flex-column">
                <h5 class="mb-2 fw-bold product-short-title"><?= htmlspecialchars($latest['name']) ?></h5>
                <p class="mb-3 product-short-name text-muted"><?= mb_strimwidth(htmlspecialchars($latest['descriptions'] ?? 'Beautiful pet available for adoption'), 0, 60, '...') ?></p>
                <div class="product-price mt-auto">
                  <div class="h5 fw-bold text-primary mb-0"><?= number_format($latest['price'], 0, ',', '.') ?>₫</div>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <!--end row-->
      </div>
    </div>
  </section>
  <!--end product details-->


</div>
<!--end page content-->


<!-- Custom CSS for Product Details -->
<style>
/* Product Images */
.main-image-wrapper {
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
    cursor: pointer;
}

.main-image-wrapper:hover .image-overlay {
    opacity: 1;
    background-color: rgba(0,0,0,0.3);
}

.image-overlay {
    transition: all 0.3s ease;
}

.zoom-icon {
    background-color: rgba(0,0,0,0.7);
    border-radius: 50%;
    padding: 20px;
    transition: all 0.3s ease;
}

.zoom-icon:hover {
    background-color: rgba(0,0,0,0.9);
    transform: scale(1.1);
}

/* Thumbnail Images */
.thumbnail-item {
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    border-radius: 8px;
    overflow: hidden;
}

.thumbnail-item:hover {
    border-color: #0d6efd;
    transform: scale(1.05);
}

.thumbnail-item.active {
    border-color: #0d6efd;
    box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.25);
}

/* Product Info */
.product-title {
    color: #2c3e50;
    line-height: 1.2;
}

.rating-badge {
    border: 1px solid #e9ecef;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.rating-number {
    color: #f39c12;
}

.price-display {
    align-items: baseline;
}

.current-price {
    color: #0d6efd;
}

.discount-badge {
    font-size: 0.9rem;
}

.stock-badge {
    border: 1px solid;
}

/* Pet Information */
.info-item {
    padding: 12px;
    background-color: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.info-item:hover {
    background-color: #e9ecef;
    transform: translateY(-2px);
}

.info-item .text-muted {
    font-size: 0.9rem;
}

/* Additional Images */
.additional-img {
    cursor: pointer;
    transition: all 0.3s ease;
    border-radius: 8px;
    overflow: hidden;
}

.additional-img:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.additional-img img {
    transition: all 0.3s ease;
}

.additional-img:hover img {
    transform: scale(1.1);
}

/* Buttons */
.btn-primary {
    background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
    border: none;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #0b5ed7 0%, #0a58ca 100%);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
}

.btn-outline-primary {
    border-color: #0d6efd;
    color: #0d6efd;
    transition: all 0.3s ease;
}

.btn-outline-primary:hover {
    background-color: #0d6efd;
    border-color: #0d6efd;
    transform: translateY(-2px);
}

.btn-outline-secondary {
    border-color: #6c757d;
    color: #6c757d;
    transition: all 0.3s ease;
}

.btn-outline-secondary:hover {
    background-color: #6c757d;
    border-color: #6c757d;
    transform: translateY(-2px);
}

/* Responsive Design */
@media (max-width: 768px) {
    .main-product-image {
        height: 300px !important;
    }
    
    .thumbnail-item img {
        height: 80px !important;
    }
    
    .buttons {
        flex-direction: column;
    }
    
    .btn-lg {
        padding: 12px 24px;
        font-size: 1rem;
    }
}

/* Similar Products */
.similar-products .card {
    border: 1px solid #e9ecef;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    height: 100%;
}

.similar-products .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    border-color: #0d6efd;
}

.similar-products .card-img-top {
    height: 200px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.similar-products .card:hover .card-img-top {
    transform: scale(1.05);
}

/* Breadcrumb Styling */
.breadcrumb-item a {
    color: #6c757d;
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb-item a:hover {
    color: #0d6efd;
}

.breadcrumb-item.active {
    color: #0d6efd;
    font-weight: 600;
}
</style>

<!-- JavaScript for Product Details -->
<script>
// Change main image when clicking on thumbnails
function changeMainImage(imageSrc) {
    const mainImage = document.getElementById('mainProductImage');
    if (mainImage) {
        mainImage.src = 'assets/images/product-images/' + imageSrc;
        
        // Update active thumbnail
        document.querySelectorAll('.thumbnail-item').forEach(item => {
            item.classList.remove('active');
        });
        event.target.closest('.thumbnail-item').classList.add('active');
    }
}

// Add to cart functionality
document.addEventListener('DOMContentLoaded', function() {
    const addToCartBtn = document.querySelector('.add-to-cart-btn');
    if (addToCartBtn) {
        addToCartBtn.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            addToCart(productId, 1);
        });
    }
});

// Add to cart function (you can customize this)
function addToCart(productId, quantity) {
    // Add your cart logic here
    console.log('Adding product ' + productId + ' to cart with quantity ' + quantity);
    
    // Show success message
    if (typeof toastr !== 'undefined') {
        toastr.success('Product added to cart successfully!');
    } else {
        alert('Product added to cart successfully!');
    }
}
</script>

<?php include 'footer.php'; ?>