<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $product->name }}
            </h2>

            @auth
                <a href="{{ route('products.edit', $product) }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Edit') }}
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-4">
                    @if ($product->image_path)
                        <div>
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="" class="h-48 w-full rounded-md object-cover border border-gray-200" />
                        </div>
                    @endif

                    <div>
                        <div class="text-sm text-gray-500">SKU</div>
                        <div class="font-medium">{{ $product->sku }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Price</div>
                        <div class="font-medium">${{ number_format((float) $product->price, 2) }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Description</div>
                        <div class="whitespace-pre-wrap text-gray-800">{{ $product->description ?: '—' }}</div>
                    </div>

                    <div class="pt-2 flex items-center justify-between">
                        <a href="{{ route('products.index') }}" class="text-sm text-gray-600 hover:underline">Back to Products</a>

                        @auth
                            <form method="POST" action="{{ route('products.destroy', $product) }}" data-confirm="delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:underline">Delete</button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
