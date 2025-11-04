@extends('layout.main')
@section('content')
    <div>
        <form action="{{route("posts.update", $post->id)}}" method="post">
            @csrf
            @method('patch')
            <div class="mb-3 mt-3" >
                <label for="title" class="form-label">Заголовок</label>
                <input name="title" type="text" class="form-control" id="title" value="{{$post->title}}">
            </div>
            <div class="mb-3" >
                <label for="content" class="form-label">Контент</label>
                <textarea name="content" class="form-control" id="content" >{{$post->content}}</textarea>
            </div>
            <div class="mb-3" >
                <label for="image" class="form-label">Фото</label>
                <input name="image" type="text" class="form-control" id="image" value="{{$post->image}}">
            </div>
            <div class="form">
                <label for="category">Категория</label>
                <select class="form-control" id="category" name="category_id">
                    @foreach($categories as $category)
                        <option
                            {{ $category->id === $post->category_id ? 'selected' : '' }}
                            value="{{ $category->id }}">{{ $category->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tags">Теги</label>
                <select multiple class="form-select" id="tags" name="tags[]">
                    @foreach($tags as $tag)
                        <option
                            @foreach($post->tags as $postTag)
                            {{ $tag->id === $postTag->id ? 'selected' : '' }}
                            @endforeach
                            value="{{$tag->id}}">{{$tag->title}}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-outline-primary mt-2">Обновить</button>
        </form>

    </div>
@endsection
