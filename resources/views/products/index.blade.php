<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Products') }}
            </h2>

            @auth
                <a href="{{ route('products.create') }}"
                   class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition duration-150 ease-in-out bg-gray-800 border border-transparent rounded-md hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    {{ __('New Product') }}
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    <th class="px-4 py-3">Name</th>
                                    <th class="px-4 py-3">SKU</th>
                                    <th class="px-4 py-3">Price</th>
                                    <th class="px-4 py-3">Updated</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse ($products as $product)
                                    <tr>
                                        <td class="px-4 py-3 font-medium text-gray-900">
                                            <div class="flex items-center gap-3">
                                                @if ($product->image_path)
                                                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="" class="h-9 w-9 rounded-md object-cover border border-gray-200" />
                                                @else
                                                    <div class="h-9 w-9 rounded-md bg-slate-100 border border-slate-200"></div>
                                                @endif

                                                <a class="hover:underline" href="{{ route('products.show', $product) }}">
                                                    {{ $product->name }}
                                                </a>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-gray-700">{{ $product->sku }}</td>
                                        <td class="px-4 py-3 text-gray-700">${{ number_format((float) $product->price, 2) }}</td>
                                        <td class="px-4 py-3 text-gray-700">{{ $product->updated_at->diffForHumans() }}</td>
                                        <td class="px-4 py-3">
                                            @php
                                                $productViewPayload = [
                                                    'id' => $product->id,
                                                    'name' => $product->name,
                                                    'sku' => $product->sku,
                                                    'price' => number_format((float) $product->price, 2),
                                                    'description' => $product->description,
                                                    'imageUrl' => $product->image_path ? asset('storage/' . $product->image_path) : null,
                                                    'editUrl' => route('products.edit', $product),
                                                ];
                                            @endphp
                                            <div class="flex items-center justify-end gap-2">
                                                <button type="button"
                                                        class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-100"
                                                        data-product-view='@json($productViewPayload)'
                                                        aria-label="View details">
                                                    <svg class="w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path>
                                                        <circle cx="12" cy="12" r="3"></circle>
                                                    </svg>
                                                    <span class="hidden sm:inline">View</span>
                                                </button>

                                                @auth
                                                    <a href="{{ route('products.edit', $product) }}"
                                                       class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-sm font-medium text-indigo-700 hover:bg-indigo-50"
                                                       aria-label="Edit product">
                                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <path d="M12 20h9"></path>
                                                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
                                                        </svg>
                                                        <span class="hidden sm:inline">Edit</span>
                                                    </a>

                                                    <form method="POST" action="{{ route('products.destroy', $product) }}" data-confirm="delete">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-sm font-medium text-red-700 hover:bg-red-50"
                                                                aria-label="Delete product">
                                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                                <path d="M3 6h18"></path>
                                                                <path d="M8 6V4h8v2"></path>
                                                                <path d="M19 6l-1 14H6L5 6"></path>
                                                                <path d="M10 11v6"></path>
                                                                <path d="M14 11v6"></path>
                                                            </svg>
                                                            <span class="hidden sm:inline">Delete</span>
                                                        </button>
                                                    </form>
                                                @endauth
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="px-4 py-8 text-center text-gray-500" colspan="5">
                                            No products yet. Click “New Product” to add one.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
