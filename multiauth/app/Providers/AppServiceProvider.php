<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\category;
use App\Models\Siteinfo;
use App\Models\products;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         Schema::defaultStringLength(191);

		 // Shared page data is only needed for web pages, not for artisan/composer commands
		 if ($this->app->runningInConsole()) {
			 return;
		 }

		 $Siteinfo=Siteinfo::where('status',1)->find(1);
		 $category = category::orderBy('id', 'ASC')->get();
		 $allproductsa = products::orderBy('id', 'ASC')->where('status',1)->get();
		 $foocategory = category::orderBy('id', 'ASC')->paginate(5);
		 
		 // Store details for the header, home page, footer and contact page.
		 // Managed in Admin → Store Contact Details; falls back to the two shops if the table is missing/empty.
		 $mbStores = [];
		 try {
			 $mbStores = \App\Models\Store::active()->get()->map(fn ($st) => [
				 'id'    => $st->id,
				 'name'  => $st->name,
				 'line1' => collect([$st->address_line1, $st->address_line2])->filter()->join(', '),
				 'line2' => $st->city . ', ' . $st->state . ' ' . $st->zip,
				 'phone' => $st->phone,
				 'email' => $st->email,
				 'hours' => $st->hours,
			 ])->all();
		 } catch (\Throwable $e) {
			 // stores table not migrated yet
		 }
		 if (empty($mbStores)) {
			 $mbStores = [
				 ['id' => null, 'name' => 'Irving', 'line1' => '7979 N MacArthur Blvd', 'line2' => 'Irving, TX 75063', 'phone' => '469-996-9396', 'email' => null, 'hours' => null],
				 ['id' => null, 'name' => 'Frisco', 'line1' => '13089 Main St #200',    'line2' => 'Frisco, TX 75035', 'phone' => '469-347-7117', 'email' => null, 'hours' => null],
			 ];
		 }

		 view()->share(['Siteinfo' => $Siteinfo,'category' => $category,'foocategory' => $foocategory,'allproductsa' => $allproductsa,'mbStores' => $mbStores]);

		 // Header, footer and auth pages: cart count, active category, account link, logo
		 View::composer(['partials.site-head', 'partials.site-header', 'partials.site-footer', 'layouts.auth', 'auth.*'], function ($view) use ($Siteinfo, $category) {
			 $cart = (array) session('cart');
			 $accountUrl = null;
			 if (Auth::check()) {
				 $accountUrl = match (Auth::user()->type) {
					 'admin'   => route('admin.home'),
					 'manager' => route('manager.home'),
					 default   => route('home'),
				 };
			 }
			 $view->with([
				 'mbCartCount'  => array_sum(array_map(fn ($i) => (int) ($i['quantity'] ?? 0), $cart)),
				 'mbCats'       => $category->where('status', 1)->values(),
				 'mbLogo'       => asset('assets/img/logo/mb_logo_round.webp'),
				 'mbSiteName'   => $Siteinfo->name ?? 'Meat Basket',
				 'mbActiveCat'  => request()->routeIs('products') ? (int) request()->route('id') : null,
				 'mbAccountUrl' => $accountUrl,
			 ]);
		 });
		 
    }
}
