<?php
  
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Image; //Intervention Image
use Illuminate\Support\Facades\Storage; //Laravel Filesystem
use Mail;
use Illuminate\Support\Facades\Hash;
use Auth;
use Carbon\Carbon;
use App\Models\sliders;
use App\Models\subcategory;
use App\Models\category;
use App\Models\products;
use App\Models\comment;
use App\Models\homeproducts;
use App\Models\testimonial;
use App\Models\siteinfo;
use App\Models\User;
use App\Models\Enquries;
use App\Mail\DemoMail;
use App\Models\orders;
use App\Models\orderslist;
use Illuminate\Support\Facades\Http;
  
class FrontendController extends Controller
{
	
		 public function userindex()
    {
        $role = Auth::user()->role;
        $checkrole = explode(',', $role);
		
		if (in_array('admin', $checkrole)) {
                return redirect()->route('admin.home');
            }else if (in_array('manager', $checkrole)) {
                return redirect()->route('manager.home');
            }else{
                return redirect()->route('home');
            }
		
    }
	
	
       public function index()
    {
		$sliders = sliders::get();
		$category = category::where('status', 1)->orderBy('id', 'ASC')->get();
		$products = products::where('status', 1)->inRandomOrder()->paginate(8);
		$sliderows = subcategory::where('status', 1)->orderBy('id', 'DESC')->get();
		$homeproducts = homeproducts::get();
		$hallproducts = products::where('status', 1)->get();
		return view('welcome',compact('sliders','category','sliderows','products','homeproducts','hallproducts')); 
    } 
    
    	
       public function search()
    {
		$sliders = sliders::get();
		$category = category::where('status', 1)->orderBy('id', 'ASC')->get();
		
		$sliderows = subcategory::where('status', 1)->orderBy('id', 'DESC')->get();
		
		$products = products::where('status', 1)->inRandomOrder()->get();
		
		return view('pages.search',compact('sliders','category','sliderows','products')); 
    } 
    
        public function categorys()
    {
		$sliders = sliders::get();
		$category = category::where('status', 1)->orderBy('id', 'ASC')->get();
		$products = products::where('status', 1)->inRandomOrder()->paginate(8);
		$sliderows = subcategory::where('status', 1)->orderBy('id', 'DESC')->get();
		return view('pages.categorys',compact('sliders','category','sliderows','products')); 
    } 
    
  
   
   public function about()
    {
		return view('pages/about'); 
    } 
	
	     
   
   public function contact()
    {
		return view('pages/contact'); 
    } 
	   
   public function products(Request $request, $id)
    {
		$category = category::where('status', 1)->get();
		$sliderows = subcategory::where('status', 1)->where('cid', $id)->orderBy('id', 'DESC')->get();
		$products = products::where('status', 1)->where('cid', $id)->orderBy('id', 'DESC')->get();
		return view('pages/products',compact('category','sliderows','products')); 
    } 
	
	
	 public function subcategory(Request $request, $id)
    {
		$subcategory = subcategory::where('status', 1)->findOrFail($id);
		$category = category::where('status', 1)->get();
		$sliderows = subcategory::where('status', 1)->where('cid', $subcategory->cid)->orderBy('id', 'DESC')->get();
		$products = products::where('status', 1)->where('cid', $subcategory->cid)->where('scid', $id)->orderBy('id', 'DESC')->get();
		return view('pages/subcategory',compact('category','sliderows','products')); 
    } 
	
	  	   
   public function singleproducts(Request $request, $id)
    {
		$singleproducts = products::where('status', 1)->findOrFail($id);
		$relatedproducts = products::where('status', 1)->where('cid', $singleproducts->cid)->orderBy('id', 'DESC')->paginate(4);
		$comment = comment::where('status', 1)->where('pid', $id)->orderBy('id', 'DESC')->get();
		
		
		
            $ratingValues = [];
        
            foreach ($comment as $aRating) {
                $ratingValues[] = $aRating->rating;
            }
            
            if(collect($ratingValues)->sum() == 0){
                $ratingAverage = 0;
            }else{
               $ratingAverage = collect($ratingValues)->sum() / $comment->count(); 
            }
            
            
            
        
    
		return view('pages/singleproducts',compact('singleproducts','relatedproducts','comment','ratingAverage')); 
    } 
	
	
	
	 public function cart()
    {
        $products = products::where('status', 1)->orderBy('id', 'DESC')->get();
        return view('pages/cart',compact('products'));
    }
	
	
	 public function addToCart($id)
    {
        $product = products::findOrFail($id);
          
        $cart = session()->get('cart', []);
  
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
				"prodid" => $id,
                "quantity" => 1,
				"image" => $product->simage,
				// Charge the sale price when one is set (the shop shows it as the price to pay)
				"price" => (!empty($product->disprice) && $product->disprice > 0 && $product->disprice < $product->price) ? $product->disprice : $product->price,
				"disprice" => $product->disprice,
				"pieces" => $product->pieces,
					];
				
				
        }
          
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }
	
	
	public function update(Request $request)
    {
        // Security: only existing cart items, whole quantities 1-99 (no negative totals)
        $cart = session()->get('cart', []);
        $qty = filter_var($request->quantity, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]]);
        if($request->id && $qty !== false && isset($cart[$request->id])){
            $cart[$request->id]["quantity"] = $qty;
            session()->put('cart', $cart);
            session()->flash('success', 'Cart updated successfully');
        }
    }
	
	
	public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            session()->flash('success', 'Product removed successfully');
        }
    }
	   
   public function agents()
    {
		$agents = agents::where('status', 1)->get();
		return view('pages/agents',compact('agents')); 
    } 	
	   
   public function searchproductlist(Request $request)
    {
		$search = trim((string) $request->searchAgent);
        // Only active products; the OR conditions are grouped so status always applies
        $products = products::where('status', 1)
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                  ->orWhere('weight', 'like', '%'.$search.'%')
                  ->orWhere('price', 'like', '%'.$search.'%');
            })->get();
	   
	   $sliders = sliders::get();
		$category = category::where('status', 1)->orderBy('id', 'ASC')->get();
		
		$sliderows = subcategory::where('status', 1)->orderBy('id', 'DESC')->get();
		
		
		return view('pages.search',compact('sliders','category','sliderows','products','search'));

    }
		   
   public function searchproduct(Request $request)
    {
        // Live suggestions for the header search box. Everything is escaped (was a reflected XSS).
        $search = trim((string) $request->search);
        if ($search === '') {
            return '';
        }

        $products = products::where('status', 1)
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                  ->orWhere('weight', 'like', '%'.$search.'%');
            })->limit(5)->get();

        if ($products->isEmpty()) {
            return '<div class="mb-sg-none">No products found for &ldquo;'.e($search).'&rdquo;</div>';
        }

        $output = '';
        foreach ($products as $row) {
            $price = $row->disprice ?: $row->price;
            $output .= '<a class="mb-sg" href="'.e(route('singleproducts', $row->id)).'">'
                .'<img src="'.e(asset('assets/img/products/'.$row->simage)).'" alt="" width="44" height="44">'
                .'<span><b>'.e($row->name).'</b><small>$'.e($price).' / '.e($row->measurements).'</small></span></a>';
        }
        $output .= '<a class="mb-sg-all" href="'.e(route('searchproductlist', ['searchAgent' => $search])).'">See all results for &ldquo;'.e($search).'&rdquo; &rarr;</a>';

        return $output;
    } 
	
			   
   public function agentsname(Request $request,$id)
    {
		$data=agents::find($id);
		$testimonial=testimonial::where('status', 1)->where('agentID', $id)->get();
		return view('pages/agent',compact('data','id','testimonial')); 
    } 
	
		   
   public function services()
    {
		
		$services = services::where('status', 1)->get();
		return view('pages/services',compact('services')); 
    } 
		   
			   
   public function preapproved()
    {
		return view('pages/preapproved'); 
    } 
		   

		   
   public function buyingprocess()
    {
		return view('pages/buyingprocess'); 
    } 
		   

		   
   public function waystoholdtitle()
    {
		return view('pages/waystoholdtitle'); 
    } 
		   

		   
   public function typesofhomes()
    {
		return view('pages/typesofhomes'); 
    } 
		   

		   
   public function newvsexisitinghomes()
    {
		return view('pages/newvsexisitinghomes'); 
    } 
		   
	
	  public function propertyevaluation()
    {
		return view('pages/propertyevaluation'); 
    } 
	
	
	  public function whysellwithrealtyplusplus()
    {
		return view('pages/whysellwithrealtyplusplus'); 
    } 
	
	
	  public function sellingprocess()
    {
		return view('pages/sellingprocess'); 
    } 
	
	
	  public function exchanges()
    {
		return view('pages/exchanges'); 
    } 
		
	
	  public function listings(Request $request)
    {
		
		$search = $request->searchAgent;
        $listings=listing::where('id','like','%'.$request->searchAgent.'%')
        ->orwhere('title','like','%'.$request->searchAgent.'%')
        ->orwhere('size','like','%'.$request->searchAgent.'%')
        ->orwhere('type','like','%'.$request->searchAgent.'%')
        ->orwhere('builtyear','like','%'.$request->searchAgent.'%')
        ->orwhere('floor','like','%'.$request->searchAgent.'%')
        ->orwhere('feature','like','%'.$request->searchAgent.'%')
        ->orwhere('other','like','%'.$request->searchAgent.'%')
        ->orwhere('othertwo','like','%'.$request->searchAgent.'%')
        ->orwhere('address','like','%'.$request->searchAgent.'%')
        ->orwhere('area','like','%'.$request->searchAgent.'%')
        ->orwhere('buldinename','like','%'.$request->searchAgent.'%')
        ->orwhere('pincode','like','%'.$request->searchAgent.'%')
        ->orwhere('district','like','%'.$request->searchAgent.'%')
        ->orwhere('state','like','%'.$request->searchAgent.'%')
        
       ->get();
	   
	   $heartlist = heartlist::get();
	   $gallery = gallery::get();
	   
		return view('pages/listings',compact('search','listings','heartlist','gallery')); 
    } 
		
	
	  public function listing(Request $request,$id)
    {
        $gallery = gallery::get();
		$listing=listing::find($id);
		$agents=agents::find($listing->aid);
		return view('pages/listing',compact('listing','agents','gallery')); 
    } 
	
	
		public function contactsubmit(Request $request)
    {
		request()->validate([
        'name' => 'required',
        'email' => 'required|email|max:191',
        
        'phone' => 'required',
        'subject' => 'required',
       
		],
		[
			'name.required' => 'Please Enter Name',
			'email.required' => 'Please Enter Email',
			'email.email' => 'Please enter a valid email address',
			
			'phone.required' => 'Please Enter Phone',
			'subject.required' => 'Please Enter Your Subject',
			
		]);
		
		// Save first, so a mail problem can never lose the customer's message
		$input = $request->only(['name', 'email', 'phone', 'subject', 'message']);
		$id = Enquries::create($input)->id;

		// Notify the shop with the actual message (the old code sent a leftover demo order email
		// and crashed for visitors who were not logged in)
		try {
			Mail::to('babubudda12@gmail.com')->send(new \App\Mail\ContactMessageMail([
				'name'    => (string) $input['name'],
				'email'   => (string) $input['email'],
				'phone'   => (string) $input['phone'],
				'subject' => (string) $input['subject'],
				'message' => (string) ($input['message'] ?? ''),
			]));
		} catch (\Throwable $e) {
			\Illuminate\Support\Facades\Log::error('Contact form email failed: ' . $e->getMessage(), ['enquiry_id' => $id]);
		}

		if($id!==null)
		{
			return back()
                       ->with('success','Enquiry Sent successfully.');
		}
		else
		{
			return back()->with('error' , 'Failed to Send Enquiry');  
		}
		
		
	}
	
		
		public function commentsubmit(Request $request)
    {
		request()->validate([
        'name' => 'required',
        'email' => 'required',
        
        'rating' => 'required',
        'subject' => 'required',
       
		],
		[
			'name.required' => 'Please Enter Name',
			'email.required' => 'Please Enter Email',
			
			'rating.required' => 'Please Give your Rating',
			'subject.required' => 'Please Enter Your Subject',
			
		]);
		
		// Security: only form fields are saved; new reviews always wait for admin approval
		request()->validate(['rating' => 'integer|between:1,5', 'pid' => 'nullable|integer', 'message' => 'nullable|string|max:2000']);
		$input = $request->only(['pid', 'name', 'email', 'rating', 'subject', 'message']);
		$input['uid'] = auth()->id();
		$input['status'] = 0;
		$id=comment::create($input)->id;
		if($id!==null)
		{
			return back()
                       ->with('success','Your Comment Sent successfully.');
		}
		else
		{
			return back()->with('error' , 'Failed to Send Your Comment');  
		}
		
		
	}
		
		
		
		public function agentssubmit(Request $request)
    {
		request()->validate([
        
        'email' => 'required',
        
        'phone' => 'required',
       
		],
		[
			
			'email.required' => 'Please Enter Email',
			
			'phone.required' => 'Please Enter Phone',
			
		]);
		
		$input = $request->all();
		$id=agentenquries::create($input)->id;
		if($id!==null)
		{
			return back()
                       ->with('success','Enquiry Sent successfully.');
		}
		else
		{
			return back()->with('error' , 'Failed to Send Enquiry');  
		}
	}	

	
		public function leartlistsubmit(Request $request)
    {
		request()->validate([
        
       
		],
		[
		
		]);
		
		$input = $request->all();
		$id=heartlist::create($input)->id;
		if($id!==null)
		{
			
	   
		return back()->with('success','Add Wish List successfully.');;
		}
		else
		{
			return back()->with('error' , 'Remove Wish List');  
		}
		
		
	}
	
		
	public function leartlistremove(Request $request)
    {
		
		$heartlista=heartlist::where('sid', $request->sid)->where('aid', $request->aid)->where('uid', $request->uid)->first();
		
		if($heartlista!==null)
		{
			
		
		
		$heartlista->delete();
		
		return back()->with('error','Remove Wish List successfully.');
		}
		else
		{
			
			
	   $heartlist = heartlist::get();
	   
			return back()->with('error' , 'Remove Wish List');  
		}
		
		
	}
	
			
	public function notuserlogin(Request $request)
    {
		
		
		
		return back()->with('error','Plz Ligin To Acces This.');
		
		
		
	}
	
	
}