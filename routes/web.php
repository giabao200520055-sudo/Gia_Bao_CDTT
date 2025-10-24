<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Container\Attributes\Auth;

use App\Http\Controllers\frontend\{
    HomeController,
    ProductController as UserProductController,
    ContactController as UserContactController,
    CartController,
    AuthUserController,
    ChatbotController,
    PostController as UserPosstController,
};

use App\Http\Controllers\backend\{
    BannerController,
    BrandController,
    CategoryController,
    ContactController,
    DashboardController,
    ProductController,
    AuthController,
    MenuController,
    OrderController,
    OrderDetailController,
    PostController,
    TopicController,
    UserController,
   
};

Route::get('loginuser', [AuthUserController::class, 'login'])->name('site.login');
Route::post('dologinuser', [AuthUserController::class, 'dologin'])->name('site.dologin');
Route::get('logoutuser', [AuthUserController::class, 'logout'])->name('site.logout');
Route::get('registeruser', [AuthUserController::class, 'register'])->name('site.register');
Route::get('info', [AuthUserController::class, 'info'])->name('site.info');
Route::post('doregister', [AuthUserController::class, 'doregister'])->name('site.doregister');

Route::get('/chatbot', [ChatbotController::class, 'chatbot'])->name('site.chatbot');
Route::post('/chatbot', [ChatbotController::class, 'chat'])->name('site.chat');



Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('site.home');
});

Route::controller(UserPosstController::class)->group(function () {
    Route::get('/post', 'post')->name('site.post'); 
    Route::get('/post/detail/{slug}', 'postdetail')->name('site.post_detail'); 
    Route::get('/page', 'page')->name('site.page'); 
    Route::get('/page/detail/{slug}', 'pagedetail')->name('site.page_detail'); 
});


Route::controller(UserProductController::class)->group(function () {
    Route::get('/product', 'index')->name('site.product');
    Route::get('/search', 'search')->name('site.search');

    Route::post('/ajax/product-filter', 'ajaxFilter')->name('site.product.ajax');
    
    Route::get('/product/{slug}', 'detail')->name('site.product_detail');
});


Route::controller(UserContactController::class)->group(function () {
    Route::get('/contact', 'index')->name('site.contact');
});


Route::controller(CartController::class)->group(function () {
    Route::post('/add-to-cart', 'addToCart')->name('site.add_to_cart');
    Route::get('/cart', 'viewCart')->name('site.cart');
    Route::post('/cart/update', 'updateCart')->name('site.cart.update');
    Route::post('/cart/remove/{id}',  'removeItem')->name('site.cart.remove');
    Route::get('/cart/checkout',  'checkoutForm')->name('site.checkout')->middleware('loginuser');
    Route::post('/cart/checkout',  'processCheckout')->name('site.checkout.process');
    Route::get('/cart/total-qty',  'totalQty')->name('site.cart.total_qty');

});









// TRANG QUẢNG TRỊ
Route::get('login', [AuthController::class, 'login'])->name('admin.login');
Route::post('dologin', [AuthController::class, 'dologin'])->name('admin.dologin');
Route::get('logout', [AuthController::class, 'logout'])->name('admin.logout');



Route::prefix('admin')->middleware('loginadmin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::prefix('product')->controller(ProductController::class)->group(function () {
        Route::get('trash', 'trash')->name('product.trash');
        Route::get('delete/{product}', 'delete')->name('product.delete');
        Route::get('restore/{product}', 'restore')->name('product.restore');
        Route::get('status/{product}', 'status')->name('product.status');
    });
    Route::resource('product', ProductController::class);


    Route::prefix('banner')->controller(BannerController::class)->group(function () {
        Route::get('trash', 'trash')->name('banner.trash');
        Route::get('delete/{banner}', 'delete')->name('banner.delete');
        Route::get('restore/{banner}', 'restore')->name('banner.restore');
        Route::get('status/{banner}', 'status')->name('banner.status');
    });
    Route::resource('banner', BannerController::class);


    Route::prefix('brand')->controller(BrandController::class)->group(function () {
        Route::get('trash', 'trash')->name('brand.trash');
        Route::get('delete/{brand}', 'delete')->name('brand.delete');
        Route::get('restore/{brand}', 'restore')->name('brand.restore');
        Route::get('status/{brand}', 'status')->name('brand.status');
    });
    Route::resource('brand', BrandController::class);


    Route::prefix('category')->controller(CategoryController::class)->group(function () {
        Route::get('trash', 'trash')->name('category.trash');
        Route::get('delete/{category}', 'delete')->name('category.delete');
        Route::get('restore/{category}', 'restore')->name('category.restore');
        Route::get('status/{category}', 'status')->name('category.status');
    });
    Route::resource('category', CategoryController::class);


    Route::prefix('contact')->controller(ContactController::class)->group(function () {
        Route::get('trash', 'trash')->name('contact.trash');
        Route::get('delete/{contact}', 'delete')->name('contact.delete');
        Route::get('restore/{contact}', 'restore')->name('contact.restore');
        Route::get('status/{contact}', 'status')->name('contact.status');
    });
    Route::resource('contact', ContactController::class);


    Route::prefix('menu')->controller(MenuController::class)->group(function () {
        Route::get('trash', 'trash')->name('menu.trash');
        Route::get('delete/{menu}', 'delete')->name('menu.delete');
        Route::get('restore/{menu}', 'restore')->name('menu.restore');
        Route::get('status/{menu}', 'status')->name('menu.status');
    });
    Route::resource('menu', MenuController::class);


    Route::prefix('order')->controller(OrderController::class)->group(function () {
        Route::get('trash', 'trash')->name('order.trash');
        Route::get('delete/{order}', 'delete')->name('order.delete');
        Route::get('restore/{order}', 'restore')->name('order.restore');
        Route::get('status/{order}', 'status')->name('order.status');
    });
    Route::resource('order', OrderController::class);

    Route::prefix('orderDetail')->controller(OrderDetailController::class)->group(function () {
        Route::get('trash', 'trash')->name('orderDetail.trash');
        Route::get('delete/{orderDetail}', 'delete')->name('orderDetail.delete');
        Route::get('restore/{orderDetail}', 'restore')->name('orderDetail.restore');
        Route::get('status/{orderDetail}', 'status')->name('orderDetail.status');
    });
    Route::resource('orderDetail', OrderDetailController::class);

    Route::prefix('post')->controller(PostController::class)->group(function () {
        Route::get('trash', 'trash')->name('post.trash');
        Route::get('delete/{post}', 'delete')->name('post.delete');
        Route::get('restore/{post}', 'restore')->name('post.restore');
        Route::get('status/{post}', 'status')->name('post.status');
    });
    Route::resource('post', PostController::class);


    Route::prefix('topic')->controller(TopicController::class)->group(function () {
        Route::get('trash', 'trash')->name('topic.trash');
        Route::get('delete/{topic}', 'delete')->name('topic.delete');
        Route::get('restore/{topic}', 'restore')->name('topic.restore');
        Route::get('status/{topic}', 'status')->name('topic.status');
    });
    Route::resource('topic', TopicController::class);


    Route::prefix('user')->controller(UserController::class)->group(function () {
        Route::get('trash', 'trash')->name('user.trash');
        Route::get('delete/{user}', 'delete')->name('user.delete');
        Route::get('restore/{user}', 'restore')->name('user.restore');
        Route::get('status/{user}', 'status')->name('user.status');
        Route::get('suggest', 'suggest')->name('user.suggest'); // gọi ý tìm kiếm 



    });
    Route::resource('user', UserController::class);
});
