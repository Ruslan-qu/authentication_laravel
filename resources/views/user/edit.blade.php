@extends('layouts.main')

@section('title', 'Редактировать профиль')

@section('content')
<div class="row justify-content-center">

    <div class="col-sm-8 col-md-6 col-lg-4">
        <h1 class="text-center">Редактировать профиль</h1>
        <form action="{{ route ('user.update', ['user' => $user]) }}" method="post">
            @method('PUT')
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Имя</label>
                <input name="name" type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                    placeholder="Имя" value="{{ $user->name }}">
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                    placeholder="email" value="{{ $user->email }}">
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            <div class="form-field mb-3">
                <label for="role_id" class="form-select">Должность</label>
                <select
                    name="role_id"
                    class="form-control @error('role_id') is-invalid @enderror"
                    id="role_id"
                    type="role_id">
                    @foreach ($roles as $role)
                    @can('select-roles-1', $role)
                    <option value="1" selected>Пользователь</option>
                    @endcan
                    @can('select-roles-2', $role)
                    <option value="1">Пользователь</option>
                    <option value="2" selected>Админ</option>
                    @endcan
                    @can('select-roles-3', $role)
                    <option value="1">Пользователь</option>
                    <option value="2">Админ</option>
                    @endcan
                    @endforeach
                </select>
                @error('role_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            <button type="submit" class="btn btn-secondary">Редактировать</button>

            <a href="{{ route('password.request') }}"
                class="link-secondary link-offset-2 link-underline-opacity-0 link-underline-opacity-100-hover ms-3">
                Сменить пароль
            </a>

        </form>

    </div>
</div>

@endsection