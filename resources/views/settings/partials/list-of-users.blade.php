<section>
    <header class="flex items-center justify-between">
        <h2 class="text-lg font-lg text-gray-900">
            Пользователи системы
        </h2>
        <a href="{{ route('user.create') }}">
            <x-primary-button>
                {{ __('Добавить пользователя') }}
            </x-primary-button>
        </a>
    </header>

    <table class="table mt-6">
        <thead>
        <tr>
            <th>Имя</th>
            <th>Email</th>
            <th>Статус</th>
            <th>Редактировать</th>
            <th>Удалить</th>
        </tr>
        </thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                @if($user->is_admin == 0)
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->is_active == 1 ? 'Активен' : 'Неактивен'}}</td>
                    <td>
                        <a href="{{ route('user.edit', $user) }}" class="w-24">
                            <span style="display: inline-block;">
                                <svg aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.5"
                                     viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6">
                                    <path
                                        d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"
                                        stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                        </a>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('user.delete', $user) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Вы уверены, что хотите удалить?')">
                                <svg aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.5"
                                     viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6">
                                    <path
                                        d="M22 10.5h-6m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"
                                        stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </button>
                        </form>
                    </td>
                @endif
            </tr>
        @endforeach
        </tbody>
    </table>

</section>
