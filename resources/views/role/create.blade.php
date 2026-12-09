@extends('layouts.main')

@section('title', 'Создание роли')

@section('content')
<div class="row justify-content-center">

    <div class="col-sm-8 col-md-6 col-lg-4">
        <h1 class="text-center fs-2">Создание роли</h1>
        <form action="{{ route ('role.store') }}" method="post">

            @csrf

            <div class="mb-3">
                <label for="name" class="form-label mb-0">Роль</label>
                <input name="name"
                    type="text"
                    class="form-control @error('name') is-invalid @enderror"
                    id="name"
                    placeholder="Роль" value="{{ old('name') }}">
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Создать</button>

        </form>
    </div>
</div>

@endsection