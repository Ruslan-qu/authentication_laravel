@extends('layouts.main')

@section('title', 'Редактировать роль')

@section('content')
<div class="row justify-content-center">

    <div class="col-sm-8 col-md-6 col-lg-4">
        <h1 class="text-center">Редактировать роль</h1>
        <form action="{{ route ('role.update', ['role' => $role]) }}" method="post">
            @method('PUT')
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Роль</label>
                <input name="name" type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                    placeholder="Роль" value="{{ $role->name }}">
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-secondary w-100">Редактировать</button>

        </form>

    </div>
</div>

@endsection