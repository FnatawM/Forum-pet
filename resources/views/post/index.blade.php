@extends('layout.main')
@section('content')
    <div class="ms-5">
        <div>
            <button type="submit" class="btn btn-success mt-3 mb-3"><a href="{{route('posts.create')}}">Создать пост</a></button>
        </div>
        @foreach($posts as $post)
            <div><a href="{{route('posts.show', $post->id)}}">{{$post-> id}}.{{$post->title}}</a></div>
        @endforeach

        <div class="mt-3">
            {{$posts->links()}}
        </div>
    </div>
@endsection
