<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Product Detail') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-4">
                        <a href="{{ route('products.index') }}" class="border-2 border-purple-500 text-purple-500 hover:bg-purple-700 hover:text-white font-bold py-2 px-4 rounded">Back to Products</a>
                        <div class="flex justify-end gap-4">
                            <a href="{{ route('variant.index', ['product_id' => $data->id]) }}" class="border-2 border-purple-500 text-purple-700 hover:bg-purple-500 hover:text-white font-bold py-2 px-4 rounded">
                                <i class="fas fa-edit text-sm mr-2"></i> Variant
                            </a>
                            <a href="{{ route('images.index', ['product_id' => $data->id]) }}" class="border-2 border-purple-500 text-purple-700 hover:bg-purple-500 hover:text-white font-bold py-2 px-4 rounded">
                                <i class="fas fa-edit text-sm mr-2"></i> Image
                            </a>
                            <a href="{{ route('size.index', ['product_id' => $data->id]) }}" class="border-2 border-purple-500 text-purple-700 hover:bg-purple-500 hover:text-white font-bold py-2 px-4 rounded">
                                <i class="fas fa-edit text-sm mr-2"></i> Size
                            </a>
                        </div>
                    </div>
                    <h1 class="text-2xl font-bold mb-4">{{ $data->name }}</h1>
                    <!-- FOTO -->
                    <div class="mb-4">
                        <div class="flex overflow-x-auto gap-4 pb-2 scroll-smooth snap-x snap-mandatory">
                            @forelse($data->images ?? [] as $img)
                            <div class="snap-start shrink-0 w-full relative">
                                {{-- Badge is_primary --}}
                                @if($img->is_primary)
                                <span class="absolute top-2 left-2 z-10 bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded-full">
                                    ⭐ Primary
                                </span>
                                @endif
                                <img src="{{ $img->image_url }}" class="w-full h-96 object-contain rounded-lg shadow bg-gray-100 dark:bg-gray-700">
                            </div>
                            @empty
                            <p>No image available</p>
                            @endforelse
                        </div>
                    </div>
                    <p class="mb-2"><strong>Price:</strong> Rp. {{ number_format($data->base_price, 0, ',', '.') }}</p>
                    <div class="flex items-start gap-3 mt-2">
                        @if($data->brand->logo)
                        <div class="w-12 h-12 rounded-full overflow-hidden flex-shrink-0">
                            <img src="{{ asset('logo/' . $data->brand->logo) }}" class="w-full h-full object-cover">
                        </div>
                        @endif
                        <div class="flex flex-col">
                            <p class="mb-2">{{ $data->brand->name ?? '-' }}</p>
                            <p class="mb-2">{{ $data->brand->description ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="font-semibold">Variants</p>
                        <ul class="list-disc pl-5">
                            @forelse($data->variants as $variant)
                            <li>
                                Color: {{ $variant->color_name ?? '-' }} |
                                {{ $variant->color_code ?? '-' }}
                            </li>
                            @empty
                            <li>-</li>
                            @endforelse
                        </ul>

                        <!-- SIZE -->
                        <p class="mt-3 font-semibold">Sizes</p>
                        <ul class="list-disc pl-5">
                            @forelse($sizes as $vs)
                            <li>{{ $vs->size_name ?? '-' }}</li>
                            @empty
                            <li>-</li>
                            @endforelse
                        </ul>
                    </div>
                    <p class="mb-2"><strong>Category:</strong> {{ $data->category->name }}</p>
                    <p class="mb-2"><strong>Description:</strong> {{ $data->description }}</p>
                    <p class="mb-2"><strong>Status:</strong> {{ $data->is_active == 1 ? 'Aktif' : 'Tidak Aktif' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>