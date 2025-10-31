<section>
    <form method="post" action="{{ route('companyProducts.update', $companyProduct) }}" class="mt-6 space-y-6">
        @csrf
        @method('PUT')
        <div>
            <x-input-label for="name" :value="__('Название')"/>
            <x-text-input value="{{ $companyProduct->name }}" name="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500"/>
        </div>
        <div>
            <x-input-label for="products" :value="__('Категория')"/>
            <select class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    name="category" >
                @if($companyProduct->category)
                    <option value="{{ $companyProduct->category->id }}">{{ $companyProduct->category->name }}</option>
                @foreach($categories as $category)
                    @if($category->id != $companyProduct->category->id)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endif
                @endforeach
                @else
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                @endif
            </select>
        </div>
        <div>
            <x-input-label for="tenders" :value="__('Описание')"/>
            @if($companyProduct->feature)
                <textarea name="feature" type="text" class="mt-1 block w-[450px] border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{$companyProduct->feature}}</textarea>
            @else
                <x-text-area name="feature" type="text" class="mt-1 block w-[450px]" value=""/>
            @endif

        </div>
        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Сохранить') }}</x-primary-button>
        </div>
    </form>
</section>
