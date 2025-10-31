<section>
    <header>
        <h2 class="text-lg font-lg text-gray-900">
            Пользователи системы
        </h2>
    </header>

    <table class="table mt-6">
        <thead>
        <tr>
            <th>Имя</th>
            <th>Email</th>
            <th>Активирован</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                @if($user->is_admin == 0)
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->is_active == 1 ? 'Да' : 'Нет'}}</td>
                    <td>
                        <form method="POST" action="{{ route('profile.deactivate', $user) }}">
                            @csrf
                            @method('PUT')
                            <button class="font-medium text-blue-600 dark:text-blue-500 hover:underline"
                                type="submit">{{ $user->is_active == 1 ? 'Деактивировать' : 'Активировать' }}
                            </button>
                        </form>
                    </td>
                @endif
            </tr>
        @endforeach
        </tbody>
    </table>

</section>
