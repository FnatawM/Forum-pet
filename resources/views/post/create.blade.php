@extends('layout.main')
@section('content')
    <div class="ms-5">
        <form action="{{route("posts.store")}}" method="post">
            @csrf
            <div class="mb-3 mt-3" >
                <label for="title" class="form-label">Заголовок</label>
                <input  value="{{old('title')}}" name="title" type="text" class="form-control" id="title">
                @error('title')
                <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
            <div class="mb-3" >
                <label for="content" class="form-label">Контент</label>
                <textarea name="content" class="form-control" id="content">{{old('content')}}</textarea>
                @error('content')
                <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
            <div class="mb-3" >
                <label for="image" class="form-label">Фото</label>
                <input value="{{old('image')}}" name="image" type="text" class="form-control" id="image">
                @error('image')
                <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
            <div class="form">
                <label for="category">Категория</label>
                <select class="form-control" id="category" name="category_id">
                    @foreach($categories as $catogory)
                    <option
                        {{old('catogory_id') == $catogory->id ? 'selected' : ''}}
                        value="{{$catogory->id}}">{{$catogory->title}}</option>
                        @endforeach
                </select>
            </div>
            <div>
                <label for="tags">Теги</label>
                <select multiple class="form-select" id="tags" name="tags[]">
                    @foreach($tags as $tag)
                        <option value="{{$tag->id}}">{{$tag->title}}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-outline-primary mt-2">Отправить</button>
        </form>
    </div>
@endsection
