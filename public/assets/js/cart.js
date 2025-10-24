
document.addEventListener("DOMContentLoaded", function() {
    let quantityInput = document.getElementById("quantity");
    let increaseBtn = document.getElementById("increase");
    let decreaseBtn = document.getElementById("decrease");
    let addToCartBtn = document.getElementById("addToCart");

    // Xử lý tăng/giảm số lượng
    increaseBtn.addEventListener("click", function() {
        quantityInput.value = parseInt(quantityInput.value) + 1;
    });

    decreaseBtn.addEventListener("click", function() {
        if (parseInt(quantityInput.value) > 1) {
            quantityInput.value = parseInt(quantityInput.value) - 1;
        }
    });

    // Xử lý thêm vào giỏ hàng (lưu vào localStorage tạm thời)
    addToCartBtn.addEventListener("click", function() {
        let product = {
            name: "{{ $product->name ?? 'Máy cưa cầm tay 18V DeWalt DCS391N-KR' }}",
            price: "{{ $product->price ?? 3890000 }}",
            quantity: quantityInput.value,
            image: "{{ asset('assets/image/product/sanpham1.webp') }}"
        };

        let cart = JSON.parse(localStorage.getItem("cart")) || [];
        cart.push(product);
        localStorage.setItem("cart", JSON.stringify(cart));

        alert("Sản phẩm đã được thêm vào giỏ hàng!");
    });
});
