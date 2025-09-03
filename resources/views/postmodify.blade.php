@extends('layouts.layout')

@auth
@else
<script>window.location.href="/login"</script>
@endauth


@section('title')
	Редактирование поста
@endsection
@section('caption')
<h2>Редактирование книги</h2>

@endsection

@section('content')
	

@endsection

@section('modifyform')
<div style="align-content: center; width: 100%; padding-top: 10px">
<form action="{{route('modifypub-form')}}" method="post" name="modifypub-form" enctype="multipart/form-data">
	@csrf
    <input type="hidden" name="post_id" value="{{ $data->id }}">

    <div class="form-group">
        <label for="caption">Название книги:</label>
        <input type="text" class="form-control" id="caption" name="caption" value="{{ $data->caption }}" required>
    </div>

    <div class="form-group">
        <label for="postimg">Изображение обложки:</label>
        <input type="file" class="form-control" id="postimg" name="postimg" accept="image/*">
    </div>

    <div class="form-group">
        <label for="tags">Теги:</label>
        <input type="text" class="form-control" id="tags" name="tags" value="{{ $data->tags }}">
    </div>

    <div class="d-flex justify-content-between alert bg-white p-2 m-2">
        <img class="border rounded p-1" style="width: 100%; height: 25vh; object-fit:contain; border-style:groove"
             src="{{ asset('storage/'.$data->postimg) }}" alt="изображение поста" id="preview">
    </div>


<div class="form-group">
  <label for="author">Выберите категорию:</label>
  <select class="form-control" name="category" id="category" required>
    <option value="">--Выберите категорию--</option>

    @foreach($categories as $each)
      <option value="{{ $each->id }}" {{ $each->id ==  $data->category ? 'selected' : '' }}>
        {{ $each->categoryname }}
      </option>
    @endforeach
  </select>
</div>


    <div class="form-group">
  <label for="author">Выберите автора:</label>
  <select class="form-control" name="author" id="author" required>
    <option value="">--Выберите автора--</option>

    @foreach($authors as $each)
      <option value="{{ $each->id }}" {{ $each->id ==  $data->author ? 'selected' : '' }}>
        {{ $each->authorname }}
      </option>
    @endforeach
  </select>
</div>

    <div class="form-group">
        <label for="content">Содержание:</label>
        <textarea class="form-control" id="content" rows="5" name="content" required>{{ $data->content }}</textarea>
    </div>


<label>
  <input type="radio" name="status" value="active" {{ $data->status === 'active' ? 'checked' : '' }}>
  Активна
</label><br>

<label>
  <input type="radio" name="status" value="hidden" {{ $data->status === 'hidden' ? 'checked' : '' }}>
  Скрыта
</label><br>

<label>
  <input type="radio" name="status" value="archived" {{ $data->status === 'archived' ? 'checked' : '' }}>
  Архивирована
</label>

            <div class="form-group">
                <label for="content">Описание:</label>
                <textarea type="text" class="form-control" id="content" rows="5" placeholder="Введите текст" name="content" required>{{ $data->content}}</textarea>
            </div>





      <div class="form-group" >
                <label  for="price">Цена книги :</label>
                <input  type="number" class="form-control" id="cost" name="price" placeholder="Введите цену" value="{{ $data->price }}" required>
            </div>
<div class="form-group" >
    <div class="form-check form-switch">
  <input class="form-check-input" type="checkbox" name="is_available" value="{{ $data->avb }}" id="availabilitySwitch" checked>
  <label class="form-check-label" for="availabilitySwitch">Доступна</label>
</div>
    </div>


    </div>





    <hr>
    <button type="submit" class="btn btn-primary py-2" style="background-color:purple;">Сохранить</button>
    <a href="{{ route('postdelete', $data->id) }}" class="btn btn-danger py-2">Удалить</a>
</form>
</div>



<!--Скрипт для подставки временного изображения начало -->
<script>
document.getElementById('postimg').addEventListener("change", function(event) {
	const file = event.target.files[0];// Получаем файл
	
	if (file) {
		const reader = new FileReader();
		reader.onload = function(e){
			document.getElementById("preview").src = e.target.result;//Обновляем изображение
			
		};
		reader.readAsDataURL(file);
	}
});
</script>
<!--Скрипт для подставки временного изображения конец -->

<!--Скрипт для добавления и удаления слайдов -->

 @endsection 