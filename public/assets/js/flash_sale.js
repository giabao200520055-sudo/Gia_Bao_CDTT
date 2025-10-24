
    var swiper = new Swiper(".flashSaleSwiper", {
        loop: true,
        autoplay: {
            delay: 3000, 
            disableOnInteraction: false,
        },
        slidesPerView: 3,
        spaceBetween: 20,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        breakpoints: {
            768: { slidesPerView: 3 }, // Desktop
            640: { slidesPerView: 2 }, // Tablet
            320: { slidesPerView: 1 }, // Mobile
        }
    });
