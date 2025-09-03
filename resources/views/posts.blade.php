@extends('layouts.layout')

@section('title')
    Библиотека
@endsection

@section('caption')
    <h2 style="padding-left: 15px; padding-top: 15px">Библиотека</h2>
@endsection

@section('content')
<div>
    <form id="filterForm" class="row g-2 m-3">
    <div class="col-12 col-md-3">
        <input type="text" name="search" id="searchInput" class="form-control"
               placeholder="Глобальный поиск"
               value="{{ request('search') }}">
    </div>

    <div class="col-12 col-md-2">
        <select name="category" class="form-select">
            <option value="">Все категории</option>
            @foreach(\App\Models\bookcategory::all() as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->categoryname }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-12 col-md-2">
        <select name="author" class="form-select">
            <option value="">Все авторы</option>
            @foreach(\App\Models\authors::all() as $auth)
                <option value="{{ $auth->id }}" {{ request('author') == $auth->id ? 'selected' : '' }}>
                    {{ $auth->authorname }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-12 col-md-2">
        <input type="number" name="year" class="form-control" placeholder="Год"
               value="{{ request('year') }}">
    </div>

    <div class="col-12 col-md-3 d-grid">
        <button type="submit" class="btn btn-primary">Поиск</button>
    </div>
</form>

    <div class="container">
        <div class="row" id="postContainer">
            @include('partials.postlist', ['data' => $data])
        </div>
    </div>

    <div class="d-flex justify-content-between my-4">
        @if ($data->onFirstPage())
            <button class="btn btn-outline-secondary disabled">← Назад</button>
        @else
            <a href="{{ $data->appends(['search' => request('search')])->previousPageUrl() }}"
               class="btn btn-outline-purple">← Назад</a>
        @endif

        @if ($data->hasMorePages())
            <a href="{{ $data->appends(['search' => request('search')])->nextPageUrl() }}"
               class="btn btn-outline-purple ms-auto">Вперёд →</a>
        @else
            <button class="btn btn-outline-secondary disabled ms-auto">Вперёд →</button>
        @endif
    </div>
</div>
@endsection