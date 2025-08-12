<?php include 'header.php'; ?>
<?php
require_once __DIR__ . '/config/database.php';

// Determine user_id or session_id
$user_id = null;
$session_id = null;

if (!empty($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $session_id = $_SESSION['cart_session_id'] ?? null;
}

// Get cart from database
$cart_items = [];
$subtotal = 0;
$cart_count = 0;

if ($user_id || $session_id) {
    if ($user_id) {
        $stmt = $pdo->prepare('
            SELECT ci.*, p.name, p.price, p.thumbnail 
            FROM cart_items ci 
            JOIN products p ON ci.product_id = p.id 
            WHERE ci.user_id = ?
        ');
        $stmt->execute([$user_id]);
    } else {
        $stmt = $pdo->prepare('
            SELECT ci.*, p.name, p.price, p.thumbnail 
            FROM cart_items ci 
            JOIN products p ON ci.product_id = p.id 
            WHERE ci.session_id = ?
        ');
        $stmt->execute([$session_id]);
    }
    
    $cart_items = $stmt->fetchAll();
    
    // Calculate total
    foreach ($cart_items as $item) {
        $subtotal += $item['quantity'] * $item['price'];
        $cart_count += $item['quantity'];
    }
}

$tax_fee = round($subtotal * 0.05, 2);
$total = $subtotal + $tax_fee;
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
          <li class="breadcrumb-item active" aria-current="page">Cart</li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->

  <!--start product details-->
  <section class="section-padding">
    <div class="container">
      <div class="d-flex align-items-center px-3 py-2 border mb-4">
        <div class="text-start">
          <h4 class="mb-0 h4 fw-bold">My Bag (<span class="cart-count"><?= $cart_count ?></span> items)</h4>
        </div>
        <div class="ms-auto">
          <a href="index.php" class="btn btn-light btn-ecomm">Continue Shopping</a>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-12 col-xl-8">
          <?php if (empty($cart_items)): ?>
            <div class="alert alert-info">Your cart is empty.</div>
          <?php else: ?>
            <?php foreach ($cart_items as $item): ?>
            <div class="card rounded-0 mb-3 cart-item-row" data-product-id="<?= $item['product_id'] ?>">
              <div class="card-body">
                <div class="d-flex flex-column flex-lg-row gap-3 align-items-center">
                  <div class="product-img">
                    <?php if ($item['thumbnail']): ?>
                      <img src="assets/images/product-images/<?= htmlspecialchars($item['thumbnail']) ?>" width="100" alt="<?= htmlspecialchars($item['name']) ?>">
                    <?php else: ?>
                      <img src="assets/images/no-image.png" width="100" alt="No image">
                    <?php endif; ?>
                  </div>
                  <div class="product-info flex-grow-1">
                    <h5 class="fw-bold mb-0"><?= htmlspecialchars($item['name']) ?></h5>
                    <div class="product-price d-flex align-items-center gap-2 mt-2">
                      <div class="h6 fw-bold" data-price="<?= $item['price'] ?>"><?= number_format($item['price'], 0, ',', '.') ?>₫</div>
                    </div>
                    <div class="mt-3 hstack gap-2 align-items-center">
                      <label class="me-2 mb-0">Qty:</label>
                      <input type="number" min="1" class="form-control form-control-sm cart-qty-input" value="<?= $item['quantity'] ?>" style="width:70px; display:inline-block;">
                      <button class="btn btn-sm btn-outline-dark ms-2 update-cart-btn">Update</button>
                    </div>
                  </div>
                  <div class="d-none d-lg-block vr"></div>
                  <div class="d-grid gap-2 align-self-start align-self-lg-center">
                    <button type="button" class="btn btn-danger btn-sm remove-cart-btn"><i class="bi bi-x-lg me-2"></i>Remove</button>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
        <div class="col-12 col-xl-4">
          <div class="card rounded-0 mb-3">
            <div class="card-body">
              <h5 class="fw-bold mb-4">Order Summary</h5>
              <div class="hstack align-items-center justify-content-between">
                <p class="mb-0">Bag Total</p>
                <p class="mb-0 subtotal-text"><?= number_format($subtotal, 0, ',', '.') ?>₫</p>
              </div>
              <hr>
              <div class="hstack align-items-center justify-content-between">
                <p class="mb-0">Tax (5%)</p>
                <p class="mb-0 taxfee-text">+<?= number_format($tax_fee, 0, ',', '.') ?>₫</p>
              </div>
              <hr>
              <div class="hstack align-items-center justify-content-between fw-bold text-content">
                <p class="mb-0">Total Amount</p>
                <p class="mb-0 total-text"><?= number_format($total, 0, ',', '.') ?>₫</p>
              </div>
              <div class="d-grid mt-4">
                <button type="button" class="btn btn-primary btn-lg py-3 px-5 place-order-btn" <?= empty($cart_items) ? 'disabled' : '' ?>>
                  <i class="bi bi-cart-check me-2"></i>Place Order
                </button>
              </div>
            </div>
          </div>
        </div>
      </div><!--end row-->
    </div>
  </section>
  <!--end product details-->
</div>
<!--end page content-->
<?php include 'footer.php'; ?>
<script>
$(document).ready(function() {
  // Update quantity
  $('.update-cart-btn').on('click', function() {
    var $row = $(this).closest('.cart-item-row');
    var productId = $row.data('product-id');
    var qty = $row.find('.cart-qty-input').val();
    $.post('update_cart.php', {action: 'update', product_id: productId, quantity: qty}, function(res) {
      if(res.success) {
        toastr.success('Cart updated!');
        $('.cart-count, .cart-badge').text(res.cart_count);
        $row.find('.cart-qty-input').val(qty);
        $('.subtotal-text').text(res.subtotal.toLocaleString('en-US') + '₫');
        $('.taxfee-text').text('+' + res.tax_fee.toLocaleString('en-US') + '₫');
        $('.total-text').text(res.total.toLocaleString('en-US') + '₫');
      } else {
        toastr.error('Update failed!');
      }
    }, 'json');
  });

  // Remove product
  $('.remove-cart-btn').on('click', function() {
    var $row = $(this).closest('.cart-item-row');
    var productId = $row.data('product-id');
    $.post('update_cart.php', {action: 'delete', product_id: productId}, function(res) {
      if(res.success) {
        toastr.success('Removed from cart!');
        $row.remove();
        $('.cart-count, .cart-badge').text(res.cart_count);
        $('.subtotal-text').text(res.subtotal.toLocaleString('en-US') + '₫');
        $('.taxfee-text').text('+' + res.tax_fee.toLocaleString('en-US') + '₫');
        $('.total-text').text(res.total.toLocaleString('en-US') + '₫');
        if(res.cart_count == 0) location.reload();
      } else {
        toastr.error('Remove failed!');
      }
    }, 'json');
  });

  // Handle Place Order button
  $('.place-order-btn').on('click', function() {
    if ($('.cart-item-row').length === 0) {
      toastr.error('Your cart is empty, cannot place order');
      return;
    }

    var cartItems = [];
    $('.cart-item-row').each(function() {
      var $row = $(this);
      var productId = $row.data('product-id');
      var productName = $row.find('.product-info h5').text();
      var price = parseFloat($row.find('.product-price .h6').data('price'));
      var quantity = parseInt($row.find('.cart-qty-input').val());

      if (quantity <= 0 || isNaN(quantity)) {
        toastr.error('Invalid product quantity');
        return false;
      }

      cartItems.push({
        productId: productId,
        name: productName,
        price: price,
        quantity: quantity,
        total: price * quantity
      });
    });

    if (cartItems.length === 0) {
      toastr.error('Error');
      return;
    }

    <?php if (!empty($_SESSION['user_id'])): ?>
    var userInfo = {
      name: '<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>',
      email: '<?= htmlspecialchars($_SESSION['user_email'] ?? '') ?>',
      phone: '<?= htmlspecialchars($_SESSION['user_phone'] ?? '') ?>'
    };

    if (userInfo.name) $('#customerName').val(userInfo.name);
    if (userInfo.email) $('#customerEmail').val(userInfo.email);
    if (userInfo.phone) $('#customerPhone').val(userInfo.phone);
    <?php endif; ?>

    var orderItemsTable = $('#orderItemsTable');
    orderItemsTable.empty();

    var subtotal = 0;
    cartItems.forEach(function(item) {
      var row = '<tr>' +
        '<td>' + item.name + '</td>' +
        '<td>' + item.price.toLocaleString('en-US') + '₫</td>' +
        '<td>' + item.quantity + '</td>' +
        '<td>' + item.total.toLocaleString('en-US') + '₫</td>' +
        '</tr>';
      orderItemsTable.append(row);
      subtotal += item.total;
    });

    var tax = Math.round(subtotal * 0.05);
    var total = subtotal + tax;

    $('#orderSubtotal').text(subtotal.toLocaleString('en-US') + '₫');
    $('#orderTax').text(tax.toLocaleString('en-US') + '₫');
    $('#orderTotal').text(total.toLocaleString('en-US') + '₫');

    $('#orderModal').modal('show');
  });

  $('#confirmOrderBtn').on('click', function() {
    var $btn = $(this);
    var originalText = $btn.html();

    $btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i>Processing...');

    toastr.info('Processing your order, please wait...', 'Notification', {
      timeOut: 0,
      extendedTimeOut: 0,
      closeButton: false
    });

    var formData = {
      customer_name: $('#customerName').val(),
      customer_email: $('#customerEmail').val(),
      customer_phone: $('#customerPhone').val(),
      customer_address: $('#customerAddress').val(),
      payment_method: $('#paymentMethod').val(),
      order_notes: $('#orderNotes').val()
    };

    if (!formData.customer_name || !formData.customer_email || !formData.customer_phone || !formData.customer_address || !formData.payment_method) {
      toastr.error('Please fill in all required information');
      $btn.prop('disabled', false).html(originalText);
      return;
    }

    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(formData.customer_email)) {
      toastr.error('Invalid email');
      $btn.prop('disabled', false).html(originalText);
      return;
    }

    var phoneRegex = /^[0-9+\-\s()]{10,}$/;
    if (!phoneRegex.test(formData.customer_phone)) {
      toastr.error('Invalid phone number');
      $btn.prop('disabled', false).html(originalText);
      return;
    }

    $.post('process_order.php', formData, function(res) {
      if (res.success) {
        toastr.clear();
        $('#orderModal').modal('hide');
        $('#orderNumberDisplay').text(res.order_number);
        $('#orderSuccessModal').modal('show');
        $('#orderForm')[0].reset();
        $('.cart-count, .cart-badge').text('0');
        setTimeout(function() {
          location.reload();
        }, 3000);
      } else {
        toastr.clear();
        toastr.error(res.message || 'Error processing order');
        $btn.prop('disabled', false).html(originalText);
      }
    }, 'json').fail(function(xhr, status, error) {
      toastr.clear();
      console.error('Error:', xhr.responseText);
      toastr.error('An error occurred while connecting to the server: ' + error);
      $btn.prop('disabled', false).html(originalText);
    });
  });
});
</script>


<!--start size modal-->
<div class="modal" id="SizeModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-0">
      <div class="modal-body">
        <div class="d-flex gap-3">
          <div class="product-img">
            <img src="assets/images/featured-products/01.webp" width="80" alt="">
          </div>
          <div class="product-info flex-grow-1">
            <h6 class="fw-bold mb-0">AKS - Checked Straight Kurta</h6>
            <div class="product-price d-flex align-items-center gap-2 mt-2">
              <div class="h6 fw-bold">$458</div>
              <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
              <div class="h6 fw-bold text-danger">(70% off)</div>
            </div>
          </div>
          <div class="">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
        </div>
        <hr>
        <div class="size-chart mt-4">
          <h5 class="fw-bold mb-4">Select Size</h5>
          <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="">
              <button type="button">XS</button>
            </div>
            <div class="">
              <button type="button">S</button>
            </div>
            <div class="">
              <button type="button">M</button>
            </div>
            <div class="">
              <button type="button">L</button>
            </div>
            <div class="">
              <button type="button">XL</button>
            </div>
            <div class="">
              <button type="button">XXL</button>
            </div>
            <div class="">
              <button type="button">3XL</button>
            </div>
            <div class="">
              <button type="button">4XL</button>
            </div>
            <div class="">
              <button type="button">5XL</button>
            </div>
            <div class="">
              <button type="button">6XL</button>
            </div>
            <div class="">
              <button type="button">7XL</button>
            </div>
            <div class="">
              <button type="button">8XL</button>
            </div>
          </div>
        </div>

        <div class="d-grid mt-4">
          <button type="button" class="btn btn-dark btn-ecomm">Done</button>
        </div>

      </div>
    </div>
  </div>
</div>
<!--end size modal-->


<!--start qty modal-->
<div class="modal" id="QtyModal" tabindex="-1">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content rounded-0">
      <div class="modal-body">
        <div class="d-flex align-items-center justify-content-between">
          <div class="">
            <h5 class="fw-bold mb-0">Select Quantity</h5>
          </div>
          <div class="">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
        </div>
        <hr>
        <div class="size-chart">
          <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="">
              <button type="button">1</button>
            </div>
            <div class="">
              <button type="button">2</button>
            </div>
            <div class="">
              <button type="button">3</button>
            </div>
            <div class="">
              <button type="button">4</button>
            </div>
            <div class="">
              <button type="button">5</button>
            </div>
            <div class="">
              <button type="button">6</button>
            </div>
            <div class="">
              <button type="button">7</button>
            </div>
            <div class="">
              <button type="button">8</button>
            </div>
            <div class="">
              <button type="button">9</button>
            </div>
            <div class="">
              <button type="button">10</button>
            </div>
            <div class="">
              <button type="button">11</button>
            </div>
            <div class="">
              <button type="button">12</button>
            </div>
          </div>
        </div>

        <div class="d-grid mt-4">
          <button type="button" class="btn btn-dark btn-ecomm">Done</button>
        </div>

      </div>
    </div>
  </div>
</div>
<!--end qty modal-->

<!-- Order Confirmation Modal -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="orderModalLabel">
          <i class="bi bi-cart-check me-2"></i>Order Confirmation
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="orderForm">
          <!-- Order Summary -->
          <div class="order-summary mb-4">
            <h6 class="fw-bold mb-3">Order Summary</h6>
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead class="table-light">
                  <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                  </tr>
                </thead>
                <tbody id="orderItemsTable">
                  <!-- Order items will be populated here -->
                </tbody>
                <tfoot class="table-light">
                  <tr>
                    <td colspan="3" class="fw-bold">Subtotal:</td>
                    <td class="fw-bold" id="orderSubtotal">0₫</td>
                  </tr>
                  <tr>
                    <td colspan="3">Tax (5%):</td>
                    <td id="orderTax">0₫</td>
                  </tr>
                  <tr class="table-primary">
                    <td colspan="3" class="fw-bold">Total:</td>
                    <td class="fw-bold" id="orderTotal">0₫</td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>

          <!-- Customer Information -->
          <div class="customer-info">
            <h6 class="fw-bold mb-3">Customer Information</h6>
            <div class="row g-3">
              <div class="col-md-6">
                <label for="customerName" class="form-label">Full Name *</label>
                <input type="text" class="form-control" id="customerName" name="customerName" required>
              </div>
              <div class="col-md-6">
                <label for="customerEmail" class="form-label">Email *</label>
                <input type="email" class="form-control" id="customerEmail" name="customerEmail" required>
              </div>
              <div class="col-md-6">
                <label for="customerPhone" class="form-label">Phone *</label>
                <input type="tel" class="form-control" id="customerPhone" name="customerPhone" required>
              </div>
              <div class="col-md-6">
                <label for="paymentMethod" class="form-label">Payment Method *</label>
                <select class="form-select" id="paymentMethod" name="paymentMethod" required>
                  <option value="">Select payment method</option>
                  <option value="cod">Cash on Delivery (COD)</option>
                  <option value="bank_transfer">Bank Transfer</option>
                  <option value="credit_card">Credit Card</option>
                </select>
              </div>
              <div class="col-12">
                <label for="customerAddress" class="form-label">Delivery Address *</label>
                <textarea class="form-control" id="customerAddress" name="customerAddress" rows="3" required placeholder="Enter your full delivery address"></textarea>
              </div>
              <div class="col-12">
                <label for="orderNotes" class="form-label">Order Notes (Optional)</label>
                <textarea class="form-control" id="orderNotes" name="orderNotes" rows="2" placeholder="Any special instructions or notes for your order"></textarea>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="confirmOrderBtn">
          <i class="bi bi-check-circle me-2"></i>Confirm Order
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Order Success Modal -->
<div class="modal fade" id="orderSuccessModal" tabindex="-1" aria-labelledby="orderSuccessModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="orderSuccessModalLabel">
          <i class="bi bi-check-circle me-2"></i>Order Placed Successfully!
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <div class="mb-4">
          <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
        </div>
        <h6 class="fw-bold mb-3">Thank you for your order!</h6>
        <p class="mb-3">Your order has been placed successfully. We will contact you soon to confirm the details.</p>
        <div class="alert alert-info">
          <strong>Order Number:</strong> <span id="orderNumberDisplay"></span>
        </div>
        <p class="text-muted">You will receive an email confirmation shortly.</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal" onclick="window.location.href='index.php'">
          <i class="bi bi-house me-2"></i>Continue Shopping
        </button>
      </div>
    </div>
  </div>
</div>

<!--Start Back To Top Button-->
<a href="javaScript:;" class="back-to-top"><i class="bi bi-arrow-up"></i></a>
<!--End Back To Top Button-->


<!-- JavaScript files -->
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/slick/slick.min.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/loader.js"></script>


</body>

</html>