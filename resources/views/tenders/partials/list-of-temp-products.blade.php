<section>
    <div class="h-[60vh] overflow-y-auto mt-4">
        <table class="table">
            <thead>
            <tr>
                <th>Наименование</th>
                <th>Удалить</th>
            </tr>
            </thead>
            <tbody>
            @foreach($tender['tempProducts'] as $product)
                <tr>
                    <td>
                        {{ $product->name }}
                    </td>
                    <td>
                        <form action="{{ route('tempProduct.delete', $product) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Вы уверены, что хотите удалить?')" type="submit">
                                <svg aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" class="w-6 h-6" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
            <tbody id="hiddenTable" hidden="">
            </tbody>
        </table>
    </div>
</section>
