<section>
    <header class="flex items-center justify-between">
        <h2 class="text-lg font-lg text-gray-900">
            Связанные товары
        </h2>
        <div class="flex">
            <a href="{{ route('companyProducts.create') }}">
                <x-primary-button>
                    {{ __('Добавить') }}
                </x-primary-button>
            </a>
        </div>
    </header>
    <table class="table mt-6">
        <thead>
        <tr>
            <th>Наименование Footberg</th>
            <th>Категория/Описание</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @foreach($companyProducts as $companyProduct)
            <tr>
                <td>{{ $companyProduct->name }}</td>
                <td>
                    @if($companyProduct->category)
                        Категория: {{ $companyProduct->category->name }}<br>
                    @endif
                        @if($companyProduct->feature)
                            Описание: {{ $companyProduct->feature }}<br>
                        @endif
                </td>
                <td class="flex">
                    <a href="{{ route('companyProducts.edit', $companyProduct) }}">
                        <svg aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"
                             class="w-6 h-6" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <!-- Back to top button -->
    <button style="position: fixed; display: none;" type="button" data-mdb-ripple="true" data-mdb-ripple-color="light" class="inline-block p-3 bg-gray-600 text-white font-medium text-xs leading-tight uppercase rounded-full shadow-md hover:bg-red-700 hover:shadow-lg focus:bg-gray-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-gray-800 active:shadow-lg transition duration-150 ease-in-out bottom-5 right-5" id="btn-back-to-top">
        <svg aria-hidden="true" focusable="false" data-prefix="fas" class="w-4 h-4" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M34.9 289.5l-22.2-22.2c-9.4-9.4-9.4-24.6 0-33.9L207 39c9.4-9.4 24.6-9.4 33.9 0l194.3 194.3c9.4 9.4 9.4 24.6 0 33.9L413 289.4c-9.5 9.5-25 9.3-34.3-.4L264 168.6V456c0 13.3-10.7 24-24 24h-32c-13.3 0-24-10.7-24-24V168.6L69.2 289.1c-9.3 9.8-24.8 10-34.3.4z"></path></svg>
    </button>
</section>

<script>
    // Get the button
    let mybutton = document.getElementById("btn-back-to-top");

    // When the user scrolls down 20px from the top of the document, show the button
    window.onscroll = function () {
        scrollFunction();
    };

    function scrollFunction() {
        if (
            document.body.scrollTop > 20 ||
            document.documentElement.scrollTop > 20
        ) {
            mybutton.style.display = "block";
        } else {
            mybutton.style.display = "none";
        }
    }
    // When the user clicks on the button, scroll to the top of the document
    mybutton.addEventListener("click", backToTop);

    function backToTop() {
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
    }
</script>
