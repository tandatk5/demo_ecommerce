$(document).ready(function() {
    // Xử lý thêm sản phẩm vào giỏ hàng
    $('.add-to-cart-btn, .add-to-cart-quick').on('click', function(e) {
        e.preventDefault();
        
        var productId = $(this).data('product-id');
        var quantity = 1; // Mặc định thêm 1 sản phẩm
        
        // Hiển thị loading
        var $btn = $(this);
        var originalText = $btn.html();
        $btn.html('<i class="bi bi-hourglass-split"></i> Đang thêm...').prop('disabled', true);
        
        // Gửi request AJAX
        $.ajax({
            url: 'add_to_cart.php',
            type: 'POST',
            data: {
                product_id: productId,
                quantity: quantity
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Cập nhật số lượng trong giỏ hàng
                    $('.cart-badge').text(response.cart_count);
                    
                    // Hiển thị thông báo thành công
                    if (typeof toastr !== 'undefined') {
                        toastr.success('Đã thêm ' + response.product_name + ' vào giỏ hàng!');
                    } else {
                        alert('Đã thêm sản phẩm vào giỏ hàng!');
                    }
                    
                    // Khôi phục button
                    $btn.html(originalText).prop('disabled', false);
                } else {
                    // Hiển thị thông báo lỗi
                    if (typeof toastr !== 'undefined') {
                        toastr.error(response.message || 'Có lỗi xảy ra!');
                    } else {
                        alert(response.message || 'Có lỗi xảy ra!');
                    }
                    
                    // Khôi phục button
                    $btn.html(originalText).prop('disabled', false);
                }
            },
            error: function() {
                // Hiển thị thông báo lỗi
                if (typeof toastr !== 'undefined') {
                    toastr.error('Có lỗi xảy ra khi thêm sản phẩm!');
                } else {
                    alert('Có lỗi xảy ra khi thêm sản phẩm!');
                }
                
                // Khôi phục button
                $btn.html(originalText).prop('disabled', false);
            }
        });
    });
    
    // Xử lý thêm sản phẩm với số lượng tùy chọn (nếu có)
    $('.add-to-cart-with-qty').on('click', function(e) {
        e.preventDefault();
        
        var productId = $(this).data('product-id');
        var quantity = parseInt($(this).closest('.product-item').find('.quantity-input').val()) || 1;
        
        if (quantity <= 0) {
            if (typeof toastr !== 'undefined') {
                toastr.error('Số lượng phải lớn hơn 0!');
            } else {
                alert('Số lượng phải lớn hơn 0!');
            }
            return;
        }
        
        // Hiển thị loading
        var $btn = $(this);
        var originalText = $btn.html();
        $btn.html('<i class="bi bi-hourglass-split"></i> Đang thêm...').prop('disabled', true);
        
        // Gửi request AJAX
        $.ajax({
            url: 'add_to_cart.php',
            type: 'POST',
            data: {
                product_id: productId,
                quantity: quantity
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Cập nhật số lượng trong giỏ hàng
                    $('.cart-badge').text(response.cart_count);
                    
                    // Hiển thị thông báo thành công
                    if (typeof toastr !== 'undefined') {
                        toastr.success('Đã thêm ' + response.product_name + ' vào giỏ hàng!');
                    } else {
                        alert('Đã thêm sản phẩm vào giỏ hàng!');
                    }
                    
                    // Khôi phục button
                    $btn.html(originalText).prop('disabled', false);
                } else {
                    // Hiển thị thông báo lỗi
                    if (typeof toastr !== 'undefined') {
                        toastr.error(response.message || 'Có lỗi xảy ra!');
                    } else {
                        alert(response.message || 'Có lỗi xảy ra!');
                    }
                    
                    // Khôi phục button
                    $btn.html(originalText).prop('disabled', false);
                }
            },
            error: function() {
                // Hiển thị thông báo lỗi
                if (typeof toastr !== 'undefined') {
                    toastr.error('Có lỗi xảy ra khi thêm sản phẩm!');
                } else {
                    alert('Có lỗi xảy ra khi thêm sản phẩm!');
                }
                
                // Khôi phục button
                $btn.html(originalText).prop('disabled', false);
            }
        });
    });
});

