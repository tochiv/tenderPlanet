<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <section>
                        <form method="post" action="{{ route('product.update', $product) }}" class="mt-6 space-y-6">
                            @csrf
                            @method('POST')
                            <div>
                                <x-input-label for="tenders" :value="__('Описание')"/>
                                @if($product->feature)
                                    <textarea name="feature" type="text"
                                              class="mt-1 block w-[450px] border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{$product->feature}}</textarea>
                                @else
                                    <x-text-area name="feature" type="text" class="mt-1 block w-[450px]" value=""/>
                                @endif
                            </div>
                            <div class="flex items-center gap-4">
                                <x-primary-button>{{ __('Сохранить') }}</x-primary-button>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
