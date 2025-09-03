@extends('layouts.layout')

@auth
@else
<script>window.location.href="/login"</script>
@endauth

@section('title')Моя история платежей@endsection

@section('caption')

 <h2 style="padding-left: 15px; padding-top: 15px">Моя история платежей</h2>
@endsection

@section('content')



	
	
	
	
	
	
	<div  class="collapse show mt-2" id="collapseContent">
	
	
	
	@foreach($data as $each)
	
	<div class="alert alert-light d-flex justify-content-between align-items-center border shadow-sm p-3 mb-3">
  <!-- Левая часть: текст -->
  <div>
    <h5 class="mb-1">{{$each->comment}}</h5>
    <p class="mb-0 text-muted">На сумму: <b>{{ $each->cost }}</b> <br><a href="/books/{{$each->purchasebookid}}">{{$each->caption}}</a> <br>{{ $each->created_at }}</p>
  </div>

  <!-- Правая часть: кнопки -->
  <div class="ms-3 d-flex gap-2 ">
	  

	  
	  
	 
	  

	  
   
   
  </div>
</div>
	
	@endforeach
	

		
		
		
		

	</div>
	
</div>	
@endsection