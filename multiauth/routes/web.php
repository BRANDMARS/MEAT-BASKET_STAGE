<?php
  
use Illuminate\Support\Facades\Route;

// robots.txt: blocks all crawlers unless SEARCH_INDEXING=true (live site only)
Route::get('/robots.txt', function () {
    $body = config('app.search_indexing')
        ? "User-agent: *\nDisallow:\n"
        : "User-agent: *\nDisallow: /\n";
    return response($body, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
});
  
use App\Http\Controllers\HomeController;

use App\Http\Controllers\testimonialController;
use App\Http\Controllers\FrontendController; 
use App\Http\Controllers\agentsController;  

use App\Http\Controllers\AdminController;
use App\Http\Controllers\userController;
use App\Http\Controllers\managerController; 
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminStoreController;
use App\Http\Controllers\Manager\StoreOrderController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
  
Route::get('/', [FrontendController::class, 'index'])->name('index');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::get('/blog', [FrontendController::class, 'blog'])->name('blog');
Route::get('/products/{id}', [FrontendController::class, 'products'])->name('products');
Route::get('/subcategory/{id}', [FrontendController::class, 'subcategory'])->name('subcategory');
Route::get('/singleproducts/{id}', [FrontendController::class, 'singleproducts'])->name('singleproducts');
Route::post('/contact_submit', [FrontendController::class, 'contactsubmit'])->name('contactsubmit');
Route::post('/comment_submit', [FrontendController::class, 'commentsubmit'])->name('commentsubmit');
Route::get('/search', [FrontendController::class, 'search'])->name('search');
Route::get('/categorys', [FrontendController::class, 'categorys'])->name('categorys');

//cart

Route::get('cart', [FrontendController::class, 'cart'])->name('cart');
Route::get('add-to-cart/{id}', [FrontendController::class, 'addToCart'])->name('add.to.cart');
Route::patch('update-cart', [FrontendController::class, 'update'])->name('update.cart');
Route::delete('remove-from-cart', [FrontendController::class, 'remove'])->name('remove.from.cart');
  
  
Route::get('/checkout', 'App\Http\Controllers\CheckoutController@index')->name('checkout');
Route::post('/checkout/done', 'App\Http\Controllers\CheckoutController@checkoutsubmit')->name('checkoutsubmit');
Route::post('/checkout', 'App\Http\Controllers\CheckoutController@response')->name('response');
Route::get('/order/{order}/confirmation', [CheckoutController::class, 'confirmation'])->middleware('auth')->whereNumber('order')->name('order.confirmation');


Route::get('/searchproduct', [FrontendController::class, 'searchproduct'])->name('searchproduct');
Route::any('/searchproductlist', [FrontendController::class, 'searchproductlist'])->name('searchproductlist');


// Removed for security: public demo route that emailed a PDF to a third party.
// Route::get('send-email-pdf', [PDFController::class, 'index']);

Auth::routes();

// Admin sign-in page (only admin accounts get in). /admin goes to the dashboard (or here if signed out).
Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->middleware('throttle:20,1')->name('admin.login.submit');
Route::redirect('/admin', '/admin/home');
  
/*------------------------------------------
--------------------------------------------
All Normal Users Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:user'])->group(function () {
  
    Route::get('/home', [HomeController::class, 'index'])->name('home');
	
	//profile Edit
	Route::get('/user/Profile', [userController::class, 'editsiteinfo'])->name('user.editsiteinfo');
    Route::post('/user/Profile', [userController::class, 'updatesiteinfo'])->name('user.updatesiteinfo');
   
	Route::get('/user/Otders', [userController::class, 'allorders'])->name('user.allorders');
	Route::get('/user/Otder/{id}', [userController::class, 'singleallorder'])->name('user.singleallorder');
});
  
/*------------------------------------------
--------------------------------------------
All Admin Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:admin'])->group(function () {
  
    Route::get('/admin/home', [HomeController::class, 'adminHome'])->name('admin.home');
	
	Route::get('/admin/contact_quries', [AdminController::class, 'contactenquries'])->name('admin.contactenquries');
	Route::post('/admin/contact_quries/{id}', [AdminController::class, 'enquriesdestroy'])->name('enquries.destroy');
	
		
	Route::get('/admin/Profile', [AdminController::class, 'editsiteinfo'])->name('admin.editsiteinfo');
    Route::post('/admin/Profile', [AdminController::class, 'updatesiteinfo'])->name('admin.updatesiteinfo');
   
	
	Route::get('/admin/Siteinfo', [AdminController::class, 'editwebsite'])->name('admin.editwebsite');
    Route::post('/admin/Siteinfo', [AdminController::class, 'updatewebsite'])->name('admin.updatewebsite');
	
	Route::resource('admin/testimonial','App\Http\Controllers\testimonialController');
	Route::resource('admin/agents','App\Http\Controllers\agentsController');

	Route::resource('admin/category','App\Http\Controllers\categoryController');
	Route::resource('admin/subcategory','App\Http\Controllers\subcategoryController');
	Route::resource('admin/products','App\Http\Controllers\productsController');
	Route::resource('admin/sliders','App\Http\Controllers\slidersController');
	Route::resource('admin/vendor','App\Http\Controllers\adminvendorController');
	
	Route::resource('admin/orders','App\Http\Controllers\ordersController');
	
	Route::resource('admin/homeproducts','App\Http\Controllers\homeproductsController');

	// Users: list, order history, password reset
	Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
	Route::get('/admin/users/{user}', [AdminUserController::class, 'show'])->whereNumber('user')->name('admin.users.show');
	Route::put('/admin/users/{user}/password', [AdminUserController::class, 'updatePassword'])->whereNumber('user')->name('admin.users.password');
	// Store managers: add one, or change which store a manager works at
	Route::get('/admin/users/managers/create', [AdminUserController::class, 'createManager'])->name('admin.users.managers.create');
	Route::post('/admin/users/managers', [AdminUserController::class, 'storeManager'])->name('admin.users.managers.store');
	Route::put('/admin/users/{user}/store', [AdminUserController::class, 'updateStore'])->whereNumber('user')->name('admin.users.store');

	// Store Contact Details (stores customers choose at checkout)
	Route::resource('admin/store-contacts', AdminStoreController::class)->parameters(['store-contacts' => 'store'])->names('admin.stores');

});
  
/*------------------------------------------
--------------------------------------------
All Admin Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:manager'])->group(function () {
  
    Route::get('/manager/home', [HomeController::class, 'managerHome'])->name('manager.home');

	Route::resource('manager/managercategory','App\Http\Controllers\managercategoryController');
	Route::resource('manager/managersubcategory','App\Http\Controllers\managersubcategoryController');
	Route::resource('manager/managerproducts','App\Http\Controllers\managerproductsController');
	Route::get('/manager/Profile', [managerController::class, 'editsiteinfo'])->name('manager.editsiteinfo');
    Route::post('/manager/Profile', [managerController::class, 'updatesiteinfo'])->name('manager.updatesiteinfo');

	// Walk-in (in-store) orders + this store's orders. Limited to the manager's own store.
	Route::get('/manager/store-orders', [StoreOrderController::class, 'index'])->name('manager.store-orders.index');
	Route::get('/manager/store-orders/create', [StoreOrderController::class, 'create'])->name('manager.store-orders.create');
	Route::post('/manager/store-orders', [StoreOrderController::class, 'store'])->middleware('throttle:60,1')->name('manager.store-orders.store');
	Route::get('/manager/store-orders/{order}', [StoreOrderController::class, 'show'])->whereNumber('order')->name('manager.store-orders.show');
	Route::put('/manager/store-orders/{order}/status', [StoreOrderController::class, 'updateStatus'])->whereNumber('order')->name('manager.store-orders.status');
	Route::get('/manager/customers/lookup', [StoreOrderController::class, 'lookupCustomer'])->middleware('throttle:120,1')->name('manager.customers.lookup');


});
 