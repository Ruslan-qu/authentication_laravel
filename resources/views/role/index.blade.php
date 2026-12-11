@extends('layouts.main')

@section('title', 'Роли')

@section('content')
<div class="table-responsive text-center pt-4">
    <table class="table table-hover table-striped-columns table-sm align-middle 
        border-info shadow p-3 mb-5 bg-body-tertiary rounded">
        <thead class="table-secondary">

            <tr>
                <th scope="col1">Должность</th>
                <th scope="col2">Редактировать</th>
                <th scope="col3">Удалить профиль</th>
            </tr>

        </thead>

        <tbody class="table-group-divider">
            @foreach ($roles as $role)
            <tr>
                <td>{{ $role->name }}</td>
                <td><a href="{{ route ('role.edit', ['role' => $role]) }}"
                        class="btn btn-outline-secondary">
                        Изменить
                    </a></td>

                <form action="{{ route ('role.destroy', ['role' => $role]) }}" method="post">
                    @method('DELETE')
                    @csrf
                    <td>
                        <button class="btn btn-outline-danger" type="submit">Удалить</button>
                    </td>
                </form>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection