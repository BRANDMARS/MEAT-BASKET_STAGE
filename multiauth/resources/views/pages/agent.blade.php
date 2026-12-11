@extends('layouts.app')
@section('title', 'Agent')

@section('headscripts')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<style>

body {
        background-size: cover;
        background: url({{ asset('assets/images/about-bg.png') }}) center;
    }
	
	
    .page-hero {
        min-height: 200px;
        background: url('https://via.placeholder.com/1000X300');
    }
	
	    .agent-hero {
        min-height: 50px;
        background-size: cover;
        background: url({{ asset('assets/images/agents-bg.jpg') }}) center no-repeat;
    }

    .agent-hero>div {
        padding: 100px 20%;
        background-color: rgba(0, 0, 0, 0.5);
        min-height: 100%;
    }
	
	
	</style>
@stop

 
@section('content')


<div class="container-fluid mb-0">
    <div class="row agent-hero d-flex justify-content-center align-items-center">
        <div>
        
        </div>
    </div>
</div>




<div class="container">
    <div class="row my-5">
        <div class="col-lg-4 text-center">
		
            <img src='{{ asset("assets/img/agents/") }}/{{$data->profilepic}}' class="mb-3 img-fluid " alt="" style="width:200px;height:200px">
            <div>
                <h2>{{$data->firstname}} {{$data->lastname}}</h2>
                <p class="text-left">
                {{$data->agentType}} | DRE# {{$data->dre}}<br>
               {{$data->email}}
                </p>
                <p>M: {{$data->phone}}</p>
                <div class="d-flex justify-content-center mb-3">
                    <a href="{{$data->facebook}}" class="text-dark"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-facebook me-3" viewBox="0 0 16 16">
                        <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z" />
                    </svg></a>
                    <a href="{{$data->facebook}}" class="text-dark"> <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-twitter me-3" viewBox="0 0 16 16">
                        <path d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z" />
                    </svg></a>
                    <a href="{{$data->linkedin}}" class="text-dark"> <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-linkedin me-3" viewBox="0 0 16 16">
                        <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016a5.54 5.54 0 0 1 .016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z" />
                    </svg></a>
					
					<a href="{{$data->instagram}}"><i class="bi bi-instagram me-3 text-dark" style="font-size:20px;"></i></a>
					
					
                </div>
                <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#workWithModal">Work with {{$data->firstname}} {{$data->lastname}}</button>
            </div>
        </div>
        <div class="col-lg-8">
            <h2>About {{$data->firstname}} {{$data->lastname}}</h2>
            <div class="my-3">
          {!!$data->description!!}
            </div>
            <div class="owl-carousel">
				
				@foreach ($testimonial as $row)
                <div class="card">
                    <div class="card-header">
					{{$row->name}}
                    </div>
                    <div class="card-body">
                        <div class="mb-0">
                            <p>{!!$row->desc!!}</p>
                            <footer class="blockquote-footer pull-right">{{$row->category}}</footer>
                        </div>
                    </div>
                </div>
				@endforeach
           
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="workWithModal" tabindex="-1" aria-labelledby="workWithModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="workWithModalLabel">Work With {{$data->firstname}} {{$data->lastname}}</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
    <form action="{{ route('agentssubmit') }}" class="" method="POST" accept-charset="utf-8" >
								@csrf  
								@method('POST')
								
								<input type="hidden" class="form-control" value="{{$data->id}}" id="recipient-name" name="aid">
								@guest
				<input type="hidden" class="form-control" value="" id="recipient-name" name="uid">
				@else
				<input type="hidden" class="form-control" value="{{auth()->user()->id}}" id="recipient-name" name="uid">
				@endguest
								
								
								
          <div class="form-group">
            <div class="row">
                <div class="col-lg-6"><label for="" class="col-form-label">First Name</label>
            <input type="text" class="form-control" id="recipient-name" name="fname"></div>
                <div class="col-lg-6"><label for="" class="col-form-label">Last Name</label>
            <input type="text" class="form-control" id="recipient-name" name="lname"></div>
            <div class="col-lg-12">
            <div class="input-group my-3">
  <input type="email" class="form-control" placeholder="Email" name="email" aria-label="Recipient's username" aria-describedby="basic-addon2">
  <span class="input-group-text" id="basic-addon2">@</span>
</div>
            </div>
            <div class="col-lg-12">
            <div class="input-group flex-nowrap">
  <span class="input-group-text" id="addon-wrapping"><i class="bi bi-telephone"></i></span>
  <input type="text" class="form-control" placeholder="Phone Number" name="phone" aria-label="Username" aria-describedby="addon-wrapping">
</div>
            </div>
            <div class="col-lg-12">
                <h6 class="my-3">I am interested in:</h6>
                <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
  <input type="radio" class="btn-check" value="Sell" name="interested" id="btnradio1" autocomplete="off" checked>
  <label class="btn btn-outline-primary" for="btnradio1">Sell</label>

  <input type="radio" class="btn-check" value="Buy" name="interested" id="btnradio2" autocomplete="off">
  <label class="btn btn-outline-primary" for="btnradio2">Buy</label>

  <input type="radio" class="btn-check" value="Rent" name="interested" id="btnradio3" autocomplete="off">
  <label class="btn btn-outline-primary" for="btnradio3">Rent</label>
</div>
            </div>
            </div>
          </div>
       
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
	  
	   </form>
    </div>
  </div>
</div>

@section('morescripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $(document).ready(function() {

        var owl = $('.owl-carousel');
        owl.owlCarousel({
            items: 2,
            loop: true,
            margin: 10,
            autoplay: true,
            autoplayTimeout: 2500,
            autoplayHoverPause: true
        });
        $('.play').on('click', function() {
            owl.trigger('play.owl.autoplay', [1000])
        })
        $('.stop').on('click', function() {
            owl.trigger('stop.owl.autoplay')
        });
    });
</script>
@stop
@endsection