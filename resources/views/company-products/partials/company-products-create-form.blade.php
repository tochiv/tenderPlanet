<section>
    <form method="post" action="{{ route('companyProducts.store') }}" class="mt-6 space-y-6">
        @csrf
        <div>
            <x-input-label for="name" :value="__('Название товара')"/>
            <x-text-input name="name"
                          class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                          value=""/>
        </div>
        <div>
            <x-input-label for="products" :value="__('Классификатор товаров')"/>
            <select
                class="productSelect bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                name="products[]" multiple="multiple">
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->code . ' - ' . $product->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Сохранить') }}</x-primary-button>
        </div>
    </form>

    <script>
        $(document).ready(function () {
            $('.productSelect').select2();
        });
    </script>
</section>
