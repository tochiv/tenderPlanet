<section>
    <header class="flex items-center justify-between">
        <h2 class="text-lg font-lg text-gray-900">
            Пороговые значения отбора тендеров
        </h2>
    </header>

    <form method="post" action="{{ route('selection.update', $setting) }}" class="mt-6 space-y-6">
        @csrf
        @method('PUT')
        <div class="flex">
            <div>
                <x-input-label for="price" :value="__('Порог отбора по цене, %')"/>
                <x-text-input id="price" name="price" type="text" class="mt-1 block" value="{{ $setting->price_tender_selection }}"/>
            </div>

            <div class="ml-4">
                <x-input-label for="quantity" :value="__('Порог отбора по количеству, %')"/>
                <x-text-input id="quantity" name="quantity" type="text" class="mt-1 block" value="{{ $setting->quantity_tender_selection }}"/>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Сохранить') }}</x-primary-button>
        </div>
    </form>
</section>
