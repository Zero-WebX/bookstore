@extends('layouts.layout')

@auth
@else
<script>window.location.href="/login"</script>
@endauth


@section('title')
	Новый пост
@endsection
@section('caption')


@endsection

@section('content')
	

@endsection

@section('newpubform')
<div style="align-content: center; width: 100%; padding-top: 10px">
	<h5>Добавление новой книги</h5>
<form action="{{route('newpub-form')}}" method="post" name="newpub-form" enctype="multipart/form-data">
	@csrf
            <div class="form-group" >
                <label  for="caption">Название книги :</label>
                <input  type="text" class="form-control" id="caption" name="caption" placeholder="Введите название книги" required>
            </div>
	
	       <div class="form-group" >
                <label  for="postimg">Обложка книги:</label>
                <input  type="file" class="form-control" id="postimg" name="postimg" accept="image/*">
            </div>

            <div class="form-group" >
                <label  for="bookfile">Файл книги:</label>
                <input  type="file" class="form-control" id="bookfile" name="bookfile" accept=".pdf, .fb2, .djvu">
            </div>

	      
	    <div class="form-group" >
                <label  for="tags">Теги:(вводить через пробел)</label>
                <input  type="text" class="form-control" id="tags" name="tags" placeholder="коучинг программирование отдых" >
            </div>
	<div class="form-group" >
               <label for="author">Выберите автора:</label>
<select class="form-control" name="author" id="author" required>
  <option value="" >--Выберите автора--</option>

@foreach($authors as $each)

  <option value="{{$each->id}}">{{$each->authorname}}</option>


  @endforeach
</select>



            </div>
<div class="form-group">
  <label for="year">Год написания:</label>
  <input class="form-control" type="text" id="year" name="year" maxlength="4" pattern="\d{4}" required>
</div>

<div class="form-group" >
<label for="category">Выберите категорию:</label>
<select class="form-control" name="category" id="category" required>
  <option value="" >--Выберите категорию--</option>

@foreach($data as $each)

  <option value="{{$each->id}}">{{$each->categoryname}}</option>


  @endforeach
</select>
</div>
<label><input type="radio" name="status" value="active" checked> Активна</label><br>
  <label><input type="radio" name="status" value="hidden"> Скрыта</label><br>
  <label><input type="radio" name="status" value="archived"> Архивирована</label>

            <div class="form-group">
                <label for="content">Описание:</label>
                <textarea type="text" class="form-control" id="content" rows="5" placeholder="Введите текст" name="content" required></textarea>
            </div>





	  <div class="form-group" >
                <label  for="price">Цена книги :</label>
                <input  type="number" class="form-control" id="cost" name="price" placeholder="Введите цену" required>
            </div>
<div class="form-group" >
	<div class="form-check form-switch">
  <input class="form-check-input" type="checkbox" name="is_available" value="1" id="availabilitySwitch" checked>
  <label class="form-check-label" for="availabilitySwitch">Доступна</label>
</div>
	</div>
	<hr>
	<button type="submit" class="btn btn-primary  py-2" style="background-color: purple; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; transition: background-color 0.3s ease;"
        onmouseover="this.style.backgroundColor='#a64ca6'"
        onmouseout="this.style.backgroundColor='purple'" >Опубликовать</button>

        </form>
 </div>






	
 @endsection 