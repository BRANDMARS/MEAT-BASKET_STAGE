@extends('layouts.app')
@section('title', 'Our Agents')

@section('headscripts')
<style>

body {
        background-size: cover;
        background: url({{ asset('assets/images/about-bg.png') }}) center;
    }
	
	
    .agent-hero {
        min-height: 200px;
        background-size: cover;
        background: url({{ asset('assets/images/agents-bg.jpg') }}) center no-repeat;
    }

    .agent-hero>div {
        padding: 100px 20%;
        background-color: rgba(0, 0, 0, 0.5);
        min-height: 100%;
    }

    input[type='submit'],
    .card-body {
        font-family: 'Bootstrap-icons';
    }

    input[type='text'],
    input[type='submit'] {
        padding: 15px;
    }
</style>
@stop

 
@section('content')



<div class="container-fluid mb-5">
    <div class="row agent-hero d-flex justify-content-center align-items-center">
        <div>
            <form action="{{ route('searchagentlist') }}" method="post">
				@csrf  
								@method('POST')
                <div class="input-group mb-3">
                    <input required type="text" id="searchAgent" name="searchAgent" class="form-control input-text" style="border-radius: 0;" placeholder="Enter an address, neighborhood, city, or ZIP code" aria-label="Recipient's username" aria-describedby="basic-addon2">
                    <div class="input-group-append">
                        <input value="&#xF52A;" type="submit" class="btn btn-outline-light btn-lg" style="border-radius: 0;">
                    </div>
                </div>
            </form>
			
			<div id="search_list"></div>
			
			
            <h2 class="text-center text-white">Find Our Qualified Agents</h2>
        </div>
    </div>
</div>


<section id="team" class="team">

      <!--  Section Title -->
      <div class="container section-title aos-init aos-animate" data-aos="fade-up">
        <h2>Our Qualified Agents</h2>
       
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-5">
		
		<?php $i=1; $a=1; ?>
		@foreach($agents as $row)
			
			
          <div class="col-lg-4 col-md-6 member aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
            <div class="member-img" >
			
			<style>
			 .srevice-img{{$i++}}{
			background: url({{ asset("assets/img/agents/$row->profilepic") }});
			height: 250px;
			background-size: cover;
			-webkit-background-size: cover;
			-moz-background-size: cover;
			-o-background-size: cover;
			position: center;
			border-top-left-radius: 6px;
			border-top-right-radius: 6px;
		  
		  }
		  /* Search Ends */
		</style>
		
		<div class="srevice-img{{$a++}}">
		</div>
              
              <div class="social">
                <a href="{{$row->twitter}}"><i class="bi bi-twitter"></i></a>
                <a href="{{$row->facebook}}"><i class="bi bi-facebook"></i></a>
                <a href="{{$row->instagram}}"><i class="bi bi-instagram"></i></a>
                <a href="{{$row->linkedin}}"><i class="bi bi-linkedin"></i></a>
              </div>
            </div>
            <div class="member-info text-center">
             <h4> <a href="{{ route('agentsname',$row->id) }}">{{$row->firstname}} {{$row->lastname}}</a></h4> </h4>
               <p>{{$row->agentType}} &copy; | DRE #{{$row->dre}}</p>
                            <p>
                                <i class="fa fa-envelope"></i> {{$row->email}}<br>
                               <i class="fa fa-phone-square"></i> {{$row->phone}}</p>

            </div>
          </div><!-- End Team Member -->
		 @endforeach
		  
        </div>

      </div>

    </section>
	
	

	<br>
	<br>
	
	@section('morescripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
		
		 <script>
            $(document).ready(function(){
             $('#searchAgent').on('keyup',function(){
                 var query= $(this).val();
				 if( query.length==0){ 
					
					document.getElementById("search_list").style.display="none";
					
				 }else{
                 $.ajax({
                    url:"{{ route('searchAgent') }}",
                    type:"GET",
                    data:{'search':query},
                    success:function(data){
						document.getElementById("search_list").style.display="block";
                        $('#search_list').html(data);
                    }
				 }); }
             //end of ajax call
            });
            });
        </script>
		
		
@stop

@endsection





