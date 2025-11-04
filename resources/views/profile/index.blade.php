@extends('layout.main')
@section('content')
    <div class="ms-5">
        <div>
            <p>ФИО: {{ $profile->full_name }}</p>
            <p>Описание: {{ $profile->description }}</p>
            @if($profile->photo)
                <img src="{{ asset('storage/' . $profile->photo) }}"
                     alt="Фото"
                     class="mt-2"
                     style="width:180px; height:auto;">
            @endif
        </div>
        <div>
            <a href="{{ route('profile.edit') }}" class="btn btn-success mt-3 mb-3">Редактировать профиль</a>
        </div>
    </div>
@endsection
