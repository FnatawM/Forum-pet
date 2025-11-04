@extends('layout.main')

@section('content')
    <div class="ms-5">
        <h2>Редактирование профиля</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label for="full_name" class="form-label">ФИО</label>
                <input type="text" name="full_name" id="full_name" class="form-control"
                       value="{{ old('full_name', $profile->full_name) }}">
                @error('full_name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Описание</label>
                <textarea name="description" id="description" class="form-control">{{ old('description', $profile->description) }}</textarea>
                @error('description') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="photo" class="form-label">Фото</label>
                <input type="file" name="photo" id="photo" class="form-control">
                @if($profile->photo)
                    <img src="{{ asset('storage/' . $profile->photo) }}" alt="Фото" class="mt-2" width="150">
                @endif
                @error('photo') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Сохранить</button>
            <a href="{{ route('profile.index') }}" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
@endsection
