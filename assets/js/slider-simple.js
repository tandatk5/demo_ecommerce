// Simple Slider - Đơn giản hóa
document.addEventListener('DOMContentLoaded', function() {
    console.log('Simple slider script loaded');
    
    // Đợi một chút để đảm bảo Bootstrap đã load
    setTimeout(function() {
        // Kiểm tra Bootstrap
        if (typeof bootstrap !== 'undefined') {
            console.log('Bootstrap is available');
            
            // Lấy carousel element
            var carouselElement = document.getElementById('carouselExampleCaptions');
            if (carouselElement) {
                console.log('Carousel element found');
                
                // Khởi tạo carousel đơn giản
                try {
                    var carousel = new bootstrap.Carousel(carouselElement, {
                        interval: 5000,
                        ride: 'carousel'
                    });
                    console.log('Carousel initialized successfully');
                    
                } catch (error) {
                    console.error('Error initializing carousel:', error);
                }
                
            } else {
                console.error('Carousel element not found');
            }
            
        } else {
            console.error('Bootstrap is not available');
        }
    }, 100);
});
