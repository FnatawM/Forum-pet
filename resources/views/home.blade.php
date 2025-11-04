@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Привет!') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                        <p>{{ __('Ты зарегистрировался на форуме.') }}</p>
                        <p>{{__('Вот навигация для тебя ↓')}}</p>

                </div>
                <div class="container">
                    <div class="btn-group mb-4" role="group">
                        <a class="btn btn-outline-primary" href="{{ route('main.index') }}">Главная</a>
                        <a class="btn btn-outline-primary" href="{{ route('posts.index') }}">Посты</a>
                        <a class="btn btn-outline-primary" href="{{ route('profile.index') }}">Профиль</a>
                        <a class="btn btn-outline-primary" href="{{ route('contacts.index') }}">Контакты</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
