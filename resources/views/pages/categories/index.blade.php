
@extends('layouts.admin')

@section('title', 'Categories')
@section('page_title', 'Categories')
@section('page_description', 'Organize and manage your product categories')

@section('content')

<div
    class="min-h-screen min-w-0 w-full bg-[#f8f9fa] px-5 py-8 sm:px-8 lg:px-10"
    x-data="{ showModal: @json($errors->any()) }"
>

    {{-- Page Header --}}
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-[#202124]">
                Categories
            </h1>
            <p class="mt-1 text-sm text-[#5f6368]">
                Organize and manage your product categories.
            </p>
        </div>

        <button
            type="button"
            @click="showModal = true"
            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#1a73e8] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1765cc]"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
            </svg>
            ADD CATEGORY
        </button>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-[#ceead6] bg-[#e6f4ea] px-4 py-3 text-sm text-[#137333]">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Category Table --}}
    <div class="min-w-0 overflow-hidden rounded-2xl border border-[#dadce0] bg-white shadow-sm">

        {{-- Table Header --}}
        <div class="border-b border-[#e8eaed] px-5 py-4">
            <h2 class="text-base font-semibold text-[#202124]">
                Category List
            </h2>
            <p class="mt-1 text-xs text-[#80868b]">
                {{ $categories->total() }} categories registered
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[500px] text-left">
                <thead class="bg-[#f8f9fa]">
                    <tr class="text-[11px] font-semibold uppercase tracking-wider text-[#5f6368]">
                        <th class="px-6 py-4 w-20">#</th>
                        <th class="px-6 py-4">Category Name</th>
                        <th class="px-6 py-4">Date Created</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#f1f3f4]">
                    @forelse ($categories as $category)
                        <tr class="transition hover:bg-[#f8fafd]">
                            <td class="px-6 py-4 text-sm text-[#80868b]">
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#e8f0fe] text-[#1a73e8]">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5A1.5 1.5 0 0 1 4.5 6H10l2 2h7.5A1.5 1.5 0 0 1 21 9.5v9a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18.5v-11Z"/>
                                        </svg>
                                    </div>

                                    <span class="text-sm font-semibold text-[#202124]">
                                        {{ $category->name }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-sm text-[#5f6368]">
                                {{ $category->created_at?->format('M d, Y') ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#f1f3f4] text-[#80868b]">
                                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5A1.5 1.5 0 0 1 4.5 6H10l2 2h7.5A1.5 1.5 0 0 1 21 9.5v9a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18.5v-11Z"/>
                                    </svg>
                                </div>

                                <h3 class="mt-4 text-sm font-semibold text-[#202124]">
                                    No categories yet
                                </h3>

                                <p class="mt-1 text-sm text-[#80868b]">
                                    Add your first category to get started.
                                </p>

                                <button
                                    type="button"
                                    @click="showModal = true"
                                    class="mt-4 text-sm font-semibold text-[#1a73e8] hover:underline"
                                >
                                    Add your first category
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($categories->hasPages())
            <div class="border-t border-[#e8eaed] px-5 py-4">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

    {{-- Add Category Modal --}}
    <div
        x-cloak
        x-show="showModal"
        x-transition.opacity
        @keydown.escape.window="showModal = false"
        class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-[#202124]/40 p-4"
    >
        <div
            @click.outside="showModal = false"
            x-transition
            class="my-auto w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl"
        >

            {{-- Modal Header --}}
            <div class="flex items-center justify-between border-b border-[#e8eaed] px-6 py-5">
                <div>
                    <h2 class="text-lg font-semibold text-[#202124]">
                        Add Category
                    </h2>
                    <p class="mt-1 text-xs text-[#80868b]">
                        Enter a name for your new category.
                    </p>
                </div>

                <button
                    type="button"
                    @click="showModal = false"
                    class="rounded-full p-2 text-[#5f6368] transition hover:bg-[#f1f3f4]"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>
                    </svg>
                </button>
            </div>

            {{-- Modal Form --}}
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="px-6 py-6">
                    <label class="mb-2 block text-sm font-medium text-[#3c4043]">
                        Category Name <span class="text-[#d93025]">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        placeholder="e.g. Beverages, Snacks, Grocery"
                        class="w-full rounded-xl border border-[#dadce0] px-4 py-3 text-sm text-[#202124] outline-none transition placeholder:text-[#9aa0a6] focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10"
                    >

                    @error('name')
                        <p class="mt-2 text-xs text-[#d93025]">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Modal Footer --}}
                <div class="flex items-center justify-end gap-3 border-t border-[#e8eaed] bg-[#f8f9fa] px-6 py-4">
                    <button
                        type="button"
                        @click="showModal = false"
                        class="rounded-xl px-5 py-2.5 text-sm font-semibold text-[#5f6368] transition hover:bg-[#e8eaed]"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="rounded-xl bg-[#1a73e8] px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1765cc]"
                    >
                        Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
