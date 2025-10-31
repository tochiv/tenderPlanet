<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $product->name . (($product->code) ? (' - ' . $product->code) : '')  }}

        </h2>
        @foreach($product->companyProducts as $companyProduct)
            <p class="text-xs text-gray-500">{{$companyProduct->name}}</p>
        @endforeach
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                @include('products.partials.list-of-tenders')
            </div>
        </div>
    </div>
</x-app-layout>
