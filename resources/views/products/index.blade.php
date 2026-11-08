
@extends('layouts.admin')


@section('title', 'Products')
@section('page_title', 'Products')
@section('page_description', 'Manage your products and product information')

@section('content')

    <div
        class="min-h-screen min-w-0 w-full bg-[#f8f9fa] px-5 py-8 sm:px-8 lg:px-10"
        x-data="{
            showModal: @json($errors->any()),
            showEditModal: false,
            editProduct: {
                id: '',
                name: '',
                description: '',
                price: '',
                unit: 'pcs',
                category_id: '',
                photoUrl: null
            }
        }"
        x-init="
            @if(session('success'))
                $nextTick(() => window.toast.success(@js(session('success'))))
            @endif
        "
    >

    {{-- Page Header --}}
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-[#202124]">
                Products
            </h1>
            <p class="mt-1 text-sm text-[#5f6368]">
                Manage your product list, prices, units, and categories.
            </p>
        </div>

        <button
            type="button"
            @click="showModal = true"
            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#1a73e8] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1765cc]">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
            </svg>
            NEW
        </button>
    </div>

    {{-- Success Message --}}
    {{-- @if (session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-[#ceead6] bg-[#e6f4ea] px-4 py-3 text-sm text-[#137333]">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif --}}

    {{-- Product Table --}}
    <div class="min-w-0 overflow-hidden rounded-2xl border border-[#dadce0] bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-[#e8eaed] px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-semibold text-[#202124]">Product List</h2>
                <p class="mt-1 text-xs text-[#80868b]">
                    {{ $products->total() }} products registered
                </p>
            </div>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[850px] text-left">
                <thead class="bg-[#f8f9fa]">
                    <tr class="text-[11px] font-semibold uppercase tracking-wider text-[#5f6368]">
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Price</th>
                        <th class="px-6 py-4">Unit</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#f1f3f4]">
                    @forelse ($products as $product)
                        <tr class="transition hover:bg-[#f8fafd]">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($product->photo)
                                        <img
                                            src="{{ asset('storage/' . $product->photo) }}"
                                            alt="{{ $product->name }}"
                                            class="h-11 w-11 rounded-xl border border-[#e8eaed] object-cover">
                                    @else
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#f1f3f4] text-[#80868b]">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                                <rect x="3" y="3" width="18" height="18" rx="3"/>
                                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5L5 21"/>
                                            </svg>
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-[#202124]">
                                            {{ $product->name }}
                                        </p>
                                        <p class="mt-0.5 max-w-[280px] truncate text-xs text-[#80868b]">
                                            {{ $product->description ?: 'No description' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="rounded-lg bg-[#f1f3f4] px-3 py-1.5 text-xs font-medium text-[#5f6368]">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-sm font-semibold tabular-nums text-[#202124]">
                                ₱{{ number_format($product->price, 2) }}
                            </td>

                            <td class="px-6 py-4 text-sm text-[#5f6368]">
                                {{ $product->unit }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    {{-- Edit Button --}}
                                    <button
                                        type="button"
                                        @click="
                                            editProduct = @js([
                                                'id' => $product->id,
                                                'name' => $product->name,
                                                'description' => $product->description,
                                                'price' => $product->price,
                                                'unit' => $product->unit,
                                                'category_id' => $product->category_id,
                                                'photoUrl' => $product->photo ? asset('storage/' . $product->photo) : null,
                                            ]);
                                            showEditModal = true;
                                        "
                                        class="rounded-lg p-2 text-[#80868b] transition hover:bg-[#e8f0fe] hover:text-[#1a73e8]"
                                        title="Edit product">

                                        <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16.862 4.487 2.651 2.651M8 16l8.862-8.862a1.875 1.875 0 0 1 2.652 2.652L10.65 18.65 7 19l1-3Z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6"/>
                                        </svg>
                                    </button>

                                    {{-- Delete Button --}}
                                    <form
                                        action="{{ route('products.destroy', $product) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this product?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="rounded-lg p-2 text-[#80868b] transition hover:bg-[#fce8e6] hover:text-[#d93025]"
                                            title="Delete product">

                                            <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/>
                                            </svg>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#f1f3f4] text-[#80868b]">
                                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 9 5-9 5-9-5 9-5Zm-9 5v9l9 5 9-5V8M12 13v9"/>
                                    </svg>
                                </div>

                                <h3 class="mt-4 text-sm font-semibold text-[#202124]">
                                    No products yet
                                </h3>
                                <p class="mt-1 text-sm text-[#80868b]">
                                    Add your first product to get started.
                                </p>

                                <button
                                    type="button"
                                    @click="showModal = true"
                                    class="mt-4 text-sm font-semibold text-[#1a73e8] hover:underline">
                                    Add your first product
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($products->hasPages())
            <div class="border-t border-[#e8eaed] px-5 py-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    {{-- Add Product Modal --}}
    <div
        x-cloak
        x-show="showModal"
        x-transition.opacity
        @keydown.escape.window="showModal = false"
        class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-[#202124]/40 p-4">

        <div
            @click.outside="showModal = false"
            x-transition
            class="my-auto w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl">

            {{-- Modal Header --}}
            <div class="flex items-center justify-between border-b border-[#e8eaed] px-6 py-5">
                <div>
                    <h2 class="text-lg font-semibold text-[#202124]">Add New Product</h2>
                    <p class="mt-1 text-xs text-[#80868b]">
                        Enter the product information below.
                    </p>
                </div>

                <button
                    type="button"
                    @click="showModal = false"
                    class="rounded-full p-2 text-[#5f6368] transition hover:bg-[#f1f3f4]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>
                    </svg>
                </button>
            </div>

            {{-- Modal Form --}}
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="max-h-[70vh] space-y-5 overflow-y-auto px-6 py-6">

                    {{-- Product Photo --}}
                    <div x-data="{
                        preview: null,
                        fileChanged(event) {
                            const file = event.target.files[0];
                            this.preview = file ? URL.createObjectURL(file) : null;
                        }
                    }">
                        <label class="mb-2 block text-sm font-medium text-[#3c4043]">
                            Product Photo
                        </label>

                        <label class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-[#dadce0] bg-[#f8f9fa] px-5 py-6 transition hover:border-[#1a73e8] hover:bg-[#f8fafd]">
                            <template x-if="!preview">
                                <div class="text-center">
                                    <svg class="mx-auto h-8 w-8 text-[#80868b]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7 9m5-5 5 5M4 16v4h16v-4"/>
                                    </svg>
                                    <p class="mt-2 text-sm font-medium text-[#3c4043]">
                                        Click to upload product photo
                                    </p>
                                    <p class="mt-1 text-xs text-[#80868b]">
                                        JPG, PNG, or WEBP (maximum 2MB)
                                    </p>
                                </div>
                            </template>

                            <template x-if="preview">
                                <img :src="preview" class="h-36 rounded-xl object-contain">
                            </template>

                            <input
                                type="file"
                                name="photo"
                                accept="image/jpeg,image/png,image/webp"
                                class="hidden"
                                @change="fileChanged($event)">
                        </label>

                        @error('photo')
                            <p class="mt-1 text-xs text-[#d93025]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Product Name --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#3c4043]">
                            Product Name <span class="text-[#d93025]">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            placeholder="Enter product name"
                            class="w-full rounded-xl border border-[#dadce0] px-4 py-3 text-sm text-[#202124] outline-none transition placeholder:text-[#9aa0a6] focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10">
                        @error('name')
                            <p class="mt-1 text-xs text-[#d93025]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#3c4043]">Description</label>
                        <textarea
                            name="description"
                            rows="3"
                            placeholder="Enter product description"
                            class="w-full resize-none rounded-xl border border-[#dadce0] px-4 py-3 text-sm text-[#202124] outline-none transition placeholder:text-[#9aa0a6] focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-xs text-[#d93025]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Price and Unit --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-[#3c4043]">
                                Price (₱) <span class="text-[#d93025]">*</span>
                            </label>
                            <input
                                type="number"
                                name="price"
                                value="{{ old('price') }}"
                                min="0"
                                step="0.01"
                                required
                                placeholder="0.00"
                                class="w-full rounded-xl border border-[#dadce0] px-4 py-3 text-sm text-[#202124] outline-none transition placeholder:text-[#9aa0a6] focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10">
                            @error('price')
                                <p class="mt-1 text-xs text-[#d93025]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-[#3c4043]">
                                Unit <span class="text-[#d93025]">*</span>
                            </label>
                            <select
                                name="unit"
                                required
                                class="w-full rounded-xl border border-[#dadce0] bg-white px-4 py-3 text-sm text-[#202124] outline-none transition focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10">
                                <option value="">Select unit</option>
                                @foreach (['pcs', 'box', 'set', 'meter', 'feet', 'kilo', 'pairs'] as $unit)
                                    <option value="{{ $unit }}" @selected(old('unit') === $unit)>
                                        {{ $unit }}
                                    </option>
                                @endforeach
                            </select>
                            @error('unit')
                                <p class="mt-1 text-xs text-[#d93025]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Category --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#3c4043]">
                            Category <span class="text-[#d93025]">*</span>
                        </label>
                        <select
                            name="category_id"
                            required
                            class="w-full rounded-xl border border-[#dadce0] bg-white px-4 py-3 text-sm text-[#202124] outline-none transition focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10">
                            <option value="">Select category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-xs text-[#d93025]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="flex items-center justify-end gap-3 border-t border-[#e8eaed] bg-[#f8f9fa] px-6 py-4">
                    <button
                        type="button"
                        @click="showModal = false"
                        class="rounded-xl px-5 py-2.5 text-sm font-semibold text-[#5f6368] transition hover:bg-[#e8eaed]">
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="rounded-xl bg-[#1a73e8] px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1765cc]">
                        Save Product
                    </button>
                </div>
            </form>
        </div>

    </div>

    
{{-- Edit Product Modal --}}
<div
    x-show="showEditModal"
    x-cloak
    class="fixed inset-0 z-[110] flex items-center justify-center bg-black/40 px-4 py-4"
    @keydown.escape.window="showEditModal = false"
    @click.self="showEditModal = false"
    style="display: none;"
>
    <div
        x-show="showEditModal"
        x-transition
        class="flex max-h-[80vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl bg-white shadow-2xl"
    >

        {{-- Modal Header --}}
        <div class="flex shrink-0 items-center justify-between border-b border-[#e8eaed] px-5 py-3.5">
            <div>
                <h2 class="text-base font-semibold text-[#202124]">
                    Edit Product
                </h2>
                <p class="mt-0.5 text-xs text-[#80868b]">
                    Update the product information below.
                </p>
            </div>

            <button
                type="button"
                @click="showEditModal = false"
                class="rounded-full p-2 text-[#80868b] transition hover:bg-[#f1f3f4] hover:text-[#202124]"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>

        {{-- Edit Form --}}
        <form
            :action="'{{ url('/products') }}/' + editProduct.id"
            method="POST"
            enctype="multipart/form-data"
            class="flex min-h-0 flex-1 flex-col"
        >
            @csrf
            @method('PUT')

            {{-- Scrollable Form Content --}}
            <div class="min-h-0 flex-1 space-y-3.5 overflow-y-auto px-5 py-4">

                {{-- Product Photo --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#3c4043]">
                        Product Photo
                    </label>

                    <div class="flex items-center gap-3">
                        <template x-if="editProduct.photoUrl">
                            <img
                                :src="editProduct.photoUrl"
                                alt="Product photo"
                                class="h-14 w-14 shrink-0 rounded-xl border border-[#e8eaed] object-cover"
                            >
                        </template>

                        <template x-if="!editProduct.photoUrl">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#f1f3f4] text-[#80868b]">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.5">
                                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m21 15-5-5L5 21"/>
                                </svg>
                            </div>
                        </template>

                        <div class="min-w-0">
                            <input
                                type="file"
                                name="photo"
                                accept="image/png,image/jpeg,image/webp"
                                class="block w-full text-xs text-[#5f6368] file:mr-2 file:rounded-lg file:border-0 file:bg-[#e8f0fe] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#1967d2] hover:file:bg-[#d2e3fc]"
                            >
                            <p class="mt-1 text-[11px] text-[#80868b]">
                                Optional. Leave empty to keep the current photo. Max 2MB.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Product Name --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#3c4043]">
                        Product Name <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        x-model="editProduct.name"
                        required
                        class="w-full rounded-lg border border-[#dadce0] px-3 py-2.5 text-sm text-[#202124] outline-none transition focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10"
                    >
                </div>

                {{-- Description --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#3c4043]">
                        Description
                    </label>

                    <textarea
                        name="description"
                        x-model="editProduct.description"
                        rows="2"
                        class="w-full resize-none rounded-lg border border-[#dadce0] px-3 py-2.5 text-sm text-[#202124] outline-none transition focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10"
                    ></textarea>
                </div>

                {{-- Price and Unit --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-[#3c4043]">
                            Price (₱) <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            name="price"
                            x-model="editProduct.price"
                            min="0"
                            step="0.01"
                            required
                            class="w-full rounded-lg border border-[#dadce0] px-3 py-2.5 text-sm text-[#202124] outline-none transition focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10"
                        >
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-[#3c4043]">
                            Unit <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="unit"
                            x-model="editProduct.unit"
                            required
                            class="w-full rounded-lg border border-[#dadce0] bg-white px-3 py-2.5 text-sm text-[#202124] outline-none transition focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10"
                        >
                            <option value="pcs">Pieces (pcs)</option>
                            <option value="box">Box</option>
                            <option value="set">Set</option>
                            <option value="meter">Meter</option>
                            <option value="feet">Feet</option>
                            <option value="kilo">Kilo</option>
                            <option value="pairs">Pairs</option>
                        </select>
                    </div>
                </div>

                {{-- Category --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#3c4043]">
                        Category <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="category_id"
                        x-model="editProduct.category_id"
                        required
                        class="w-full rounded-lg border border-[#dadce0] bg-white px-3 py-2.5 text-sm text-[#202124] outline-none transition focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10"
                    >
                        <option value="">Select a category</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            {{-- Fixed Modal Footer --}}
            <div class="flex shrink-0 items-center justify-end gap-2 border-t border-[#e8eaed] bg-[#f8f9fa] px-5 py-3">

                <button
                    type="button"
                    @click="showEditModal = false"
                    class="rounded-lg border border-[#dadce0] bg-white px-4 py-2 text-xs font-semibold text-[#5f6368] transition hover:bg-[#f1f3f4]"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="rounded-lg bg-[#1a73e8] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#1765cc]"
                >
                    Update Product
                </button>

            </div>
        </form>
    </div>
</div>


</div>

@endsection
