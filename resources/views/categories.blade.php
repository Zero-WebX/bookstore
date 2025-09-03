@extends('layouts.layout')

@auth
@else
<script>window.location.href="/login"</script>
@endauth

@section('title')Категории@endsection

@section('caption')

 <h2 style="padding-left: 15px; padding-top: 15px">Список категорий книг </h2>



@endsection

@section('content')
<button
    type="button"
    class="btn btn-primary mb-3"
    data-bs-toggle="modal"
    data-bs-target="#addCategoryModal"
>
    ➕ Добавить категорию
</button>

<div class="collapse show mt-2" id="collapseContent">
    @foreach($data as $each)
    <div class="alert alert-light border shadow-sm p-3 mb-3">
        <div class="row align-items-center">
            <!-- Левая часть: текст -->
            <div class="col-12 col-md-8">
                <h5 class="mb-1">{{ $each->categoryname }}</h5>
                <p class="mb-0 text-muted">{{ $each->created_at }}</p>
            </div>

            <!-- Правая часть: кнопки -->
            <div class="col-12 col-md-4 mt-3 mt-md-0 d-flex flex-column flex-md-row justify-content-md-end gap-2">


                    <button
    type="button"
    class="btn btn-success w-100 w-md-auto"
    data-bs-toggle="modal"
    data-bs-target="#editCategoryModal"
    data-id="{{ $each->id }}"
    data-name="{{ $each->categoryname }}"
>
    Изменить
</button>


                <form action="{{ route('delete-category') }}" method="post" name="delete-category" class="w-100 w-md-auto">
                    @csrf
                    <input type="hidden" name="idcategory" value="{{ $each->id }}">
                    <button type="submit" class="btn btn-outline-danger w-100 w-md-auto">
                        Удалить
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
	
	
	
	
	
	

	
</div>	
<!-- Модальное окно добавления категории -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="{{ route('newcategory') }}" method="POST" name="newcategory">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="addCategoryLabel">Новая категория</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="newcategoryname" class="form-label">Название категории</label>
            <input type="text" class="form-control" id="newcategoryname" name="categoryname" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
          <button type="submit" class="btn btn-primary">Добавить</button>
        </div>
      </form>
    </div>
  </div>
</div>




<!-- Модальное окно редактирования категории -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editProfileLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="{{route('modifycategory')}}" method="POST" name="modifycategory" >
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="editcategoryLabel">Редактировать категорию</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
        </div>
        <div class="modal-body">
          <!-- Имя -->
          <div class="mb-3">
            <label for="category" class="form-label">Категория</label>
            <input type="text" class="form-control" id="categoryname" name="categoryname" value="">
          </div>

          <input type="hidden" name="idcategory" value="">
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
          <button type="submit" class="btn btn-primary">Сохранить</button>
        </div>
      </form>
    </div>
  </div>
</div>







<script>
document.addEventListener('DOMContentLoaded', function () {
    const editModal = document.getElementById('editCategoryModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const categoryId = button.getAttribute('data-id');
        const categoryName = button.getAttribute('data-name');

        // Заполняем поля модального окна
        editModal.querySelector('input[name="categoryname"]').value = categoryName;
        editModal.querySelector('input[name="idcategory"]').value = categoryId;
    });
});
</script>
@endsection