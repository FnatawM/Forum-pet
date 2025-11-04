@extends('layout.main')
@section('content')
    <div>
        <div>{{$post->id}}.{{$post->title}}</div>
        <div>{{$post->content}}</div>
    </div>
    <div>
        <a class="btn btn-success" href="{{route('posts.edit', $post->id)}}">Редактировать</a>
    </div>
    <div>
        <form action="{{route('posts.delete', $post->id)}}" method="post">
        @csrf
        @method('delete')
        <input type="submit" value="Удалить" class="btn btn-danger">
        </form>
    </div>
    <div>
        <a class="btn btn-dark" href="{{route('posts.index')}}">Назад</a>
    </div>
@endsection
