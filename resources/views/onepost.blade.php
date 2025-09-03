@extends('layouts.layout')

@section('title')
    {{ $data->caption }}
@endsection

@section('caption')
    <div class="py-3 px-4 border-bottom">
        <h2 class="fw-bold">{{ $data->caption }}</h2>
    </div>
@endsection

@section('content')

 {{-- Изображение поста --}}
    @if(!empty($data->postimg))
    <div class="mb-4 text-center">
        <img class="img-fluid rounded shadow-sm"
             style="max-height: 350px; object-fit: cover;"
             src="{{ asset('storage/' . $data->postimg) }}"
             alt="изображение поста">
    </div>
    @endif



<div class="container py-4">

    {{-- Теги --}}
    <div class="mb-3">
        @foreach (explode(' ', $data->tags) as $tag)
            @if (!empty($tag))
                <span class="badge bg-warning text-dark me-1">{{ $tag }}</span>
            @endif
        @endforeach
    </div>

    {{-- Кнопки редактирования --}}
    @if(auth()->id() == $data->userid)
    <div class="d-flex gap-2 mb-4">
        <a href="{{ route('postmodify', $data->id) }}" class="btn btn-outline-warning rounded-pill">
            ✏️ Редактировать
        </a>
        <a href="{{ route('postdelete', $data->id) }}" class="btn btn-outline-danger rounded-pill">
            🗑️ Удалить
        </a>
    </div>
    @endif
<div class="py-3 px-4 border-bottom">
        <h5 class="fw-bold" style="color:darkred;"><em>Автор: {{ $data->authorname }}</em>  |  {{ $data->categoryname }}</h5>
        <em>{{ $data->publicyear }}</em>

    </div>

    {{-- Контент поста --}}
    <div class="mb-5">
        <p class="fs-5">{{ $data->content }}</p>
    </div>

<div class="py-3 px-4 border-bottom">
        <h4 class="fw-bold" style="color:darkred;">Цена: {{ $data->price }}</h4>


<div class="d-flex justify-content-center gap-3" style="padding-top: 10px; padding-left: 5px; padding-bottom: 5px ">
         <form action="{{route('buybook-form')}}" method="post" name="buybook-form">
        @csrf
        <input type="hidden" name="price" value="{{ $data->price }}">
        <input type="hidden" name="bookid" value="{{ $data->id }}">
        <button {{$bookbuyed}} type="submit"
                class="btn btn-primary py-2"
                style="background-color: #6f42c1; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; transition: background-color 0.3s ease;"
                onmouseover="this.style.backgroundColor='#a64ca6'"
                onmouseout="this.style.backgroundColor='#6f42c1'">
            Купить 🛒
        </button>
    </form>
<!-- Кнопка -->
@if($bookavb == '1')
<button  type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#pdfModal">
  Открыть PDF
</button>

@endif
</div>




@if($bookavb == '1')
<!-- Модальное окно -->
<div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="pdfModalLabel">Просмотр PDF</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
      </div>
      <div class="modal-body">
        <div class="ratio ratio-16x9">
          <iframe src="{{ asset('storage/' . $data->bookfile) }}" allowfullscreen></iframe>
        </div>
      </div>
    </div>
  </div>
</div>
@endif

    </div>









    {{-- Комментарии --}}
    <div class="mb-4">
        <h5 class="mb-3">💬 Комментарии</h5>

        @auth
        <div class="text-end mb-3">
            <a href="#comment-form" class="btn btn-sm text-white"
               style="background-color: #6f42c1; transition: background-color 0.3s;"
               data-bs-toggle="modal"
               data-bs-target="#commentModal"
               onmouseover="this.style.backgroundColor='#8540d4'"
               onmouseout="this.style.backgroundColor='#6f42c1'">
               ➕ Добавить комментарий
            </a>
        </div>
        @endauth

        @forelse($comments as $each)
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted">{{ $each->name }}</h6>
                <p class="card-text">{{ \Illuminate\Support\Str::limit($each->comment, 120) }}</p>
                <div class="text-end">
                    <small class="text-muted">{{ $each->updated_at }}</small>
                </div>
            </div>
        </div>
        @empty
        <p class="text-muted">Комментариев пока нет.</p>
        @endforelse
    </div>

    {{-- Модальное окно добавления комментария --}}
    <div class="modal fade" id="commentModal" tabindex="-1" aria-labelledby="commentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-purple text-white">
                    <h5 class="modal-title">Добавить комментарий</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('newcomment-form') }}" method="POST">
                        @csrf
                        <input type="hidden" name="post_id" value="{{ $data->id }}">
                        <div class="mb-3">
                            <label for="content" class="form-label">Комментарий</label>
                            <textarea class="form-control" id="content" name="content" rows="3" required></textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Отправить</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>







@endsection



{{-- Скрипт Модального окна --}}




