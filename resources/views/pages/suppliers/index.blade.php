
@extends('layouts.admin')

@section('title', 'Suppliers')
@section('page_title', 'Suppliers')
@section('page_description', 'Manage supplier information and contact details')

@section('content')

<div
    class="min-w-0 w-full px-5 py-8 sm:px-8 lg:px-10"
    x-data="{
        showModal: @json($errors->any()),
        modalMode: 'add',
        editingSupplier: {},

        openAddModal() {
            this.modalMode = 'add';
            this.editingSupplier = {
                supplier_name: '',
                address: '',
                contact_number: '',
                contact_person: ''
            };
            this.showModal = true;
        },

        openEditModal(supplier) {
            this.modalMode = 'edit';
            this.editingSupplier = { ...supplier };
            this.showModal = true;
        }
    }"
    x-init="
        @if(session('success'))
            $nextTick(() => window.toast.success(@js(session('success'))))
        @endif

        @if(session('error'))
            $nextTick(() => window.toast.error(@js(session('error'))))
        @endif
    "
>

    {{-- Page Header --}}
    <div class="mb-8">
        <h1 class="text-2xl font-semibold tracking-tight text-[#202124]">
            Suppliers
        </h1>
        <p class="mt-1 text-sm text-[#5f6368]">
            Manage your supplier information and contact details.
        </p>
    </div>

    {{-- Supplier Table Card --}}
    <div class="overflow-hidden rounded-xl border border-[#dadce0] bg-white">

        {{-- Table Toolbar --}}
        <div class="flex flex-col gap-4 border-b border-[#e8eaed] p-5 sm:flex-row sm:items-center sm:justify-between">

            {{-- Search --}}
            <form action="{{ route('suppliers.index') }}" method="GET"
                class="flex w-full max-w-md items-center gap-2">

                <div class="relative min-w-0 flex-1">
                    <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#80868b]"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"
                            d="m21 21-4.35-4.35M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/>
                    </svg>

                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search supplier name..."
                        class="h-10 w-full rounded-lg border border-[#dadce0] bg-white pl-10 pr-3 text-sm text-[#202124] outline-none transition placeholder:text-[#80868b] focus:border-[#1a73e8] focus:ring-1 focus:ring-[#1a73e8]"
                    >
                </div>

                <button type="submit"
                    class="h-10 rounded-lg border border-[#dadce0] px-4 text-sm font-medium text-[#3c4043] transition hover:bg-[#f8f9fa]">
                    Search
                </button>

                @if($search)
                    <a href="{{ route('suppliers.index') }}"
                        class="flex h-10 items-center text-sm font-medium text-[#1a73e8] hover:underline">
                        Clear
                    </a>
                @endif
            </form>

            {{-- Add Supplier --}}
            <button
                type="button"
                @click="openAddModal()"
                class="inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-lg bg-[#1a73e8] px-4 text-sm font-medium text-white transition hover:bg-[#1765cc]"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Supplier
            </button>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left">
                <thead>
                    <tr class="bg-[#f8f9fa] text-xs font-semibold uppercase tracking-wide text-[#5f6368]">
                        <th class="px-6 py-4">Supplier Name</th>
                        <th class="px-6 py-4">Address</th>
                        <th class="px-6 py-4">Contact Number</th>
                        <th class="px-6 py-4">Contact Person</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e8eaed]">

                    @forelse($suppliers as $supplier)
                        <tr class="transition hover:bg-[#f8f9fa]">

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#e8f0fe] text-sm font-semibold text-[#1967d2]">
                                        {{ strtoupper(substr($supplier->supplier_name, 0, 1)) }}
                                    </div>

                                    <span class="text-sm font-medium text-[#202124]">
                                        {{ $supplier->supplier_name }}
                                    </span>
                                </div>
                            </td>

                            <td class="max-w-[250px] px-6 py-4">
                                <span class="block truncate text-sm text-[#5f6368]"
                                    title="{{ $supplier->address }}">
                                    {{ $supplier->address ?: '—' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-sm text-[#5f6368]">
                                {{ $supplier->contact_number ?: '—' }}
                            </td>

                            <td class="px-6 py-4 text-sm text-[#5f6368]">
                                {{ $supplier->contact_person ?: '—' }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    {{-- Edit --}}
                                    <button
                                        type="button"
                                        @click="openEditModal({
                                            id: {{ $supplier->id }},
                                            supplier_name: @js($supplier->supplier_name),
                                            address: @js($supplier->address),
                                            contact_number: @js($supplier->contact_number),
                                            contact_person: @js($supplier->contact_person)
                                        })"
                                        class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-[#dadce0] px-3 text-xs font-medium text-[#3c4043] transition hover:bg-[#f1f3f4]"
                                    >
                                        <svg class="h-3.5 w-3.5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2"
                                                d="m16.862 4.487 2.651 2.651M8 16l-1 4 4-1L20 10a2.121 2.121 0 0 0-3-3L8 16Z"/>
                                        </svg>
                                        Edit
                                    </button>

                                    {{-- Delete --}}
                                    <form
                                        action="{{ route('suppliers.destroy', $supplier) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this supplier?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-[#f1c6c6] px-3 text-xs font-medium text-[#d93025] transition hover:bg-[#fce8e6]">
                                            <svg class="h-3.5 w-3.5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="M6 7h12m-10 0V5h8v2m-9 0 1 13h8l1-13M10 11v5m4-5v5"/>
                                            </svg>
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#f1f3f4]">
                                    <svg class="h-6 w-6 text-[#80868b]" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="1.7"
                                            d="M3 7h18M5 7l1 13h12l1-13M9 7V4h6v3"/>
                                    </svg>
                                </div>

                                <h3 class="mt-3 text-sm font-semibold text-[#202124]">
                                    No suppliers found
                                </h3>

                                <p class="mt-1 text-sm text-[#80868b]">
                                    @if($search)
                                        Try searching with a different supplier name.
                                    @else
                                        Add your first supplier to get started.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($suppliers->hasPages() || $suppliers->total() > 0)
            <div class="flex flex-col gap-3 border-t border-[#e8eaed] px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-[#5f6368]">
                    Showing
                    <span class="font-medium text-[#202124]">{{ $suppliers->firstItem() ?? 0 }}</span>
                    to
                    <span class="font-medium text-[#202124]">{{ $suppliers->lastItem() ?? 0 }}</span>
                    of
                    <span class="font-medium text-[#202124]">{{ $suppliers->total() }}</span>
                    suppliers
                </p>

                <div>
                    {{ $suppliers->links() }}
                </div>
            </div>
        @endif

    </div>

    {{-- Add / Edit Supplier Modal --}}
    <div
        x-cloak
        x-show="showModal"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 px-4 py-6"
        @keydown.escape.window="showModal = false"
        @click.self="showModal = false"
    >
        <div
            x-show="showModal"
            x-transition
            class="flex max-h-[90vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl bg-white shadow-xl"
        >

            {{-- Modal Header --}}
            <div class="flex items-center justify-between border-b border-[#e8eaed] px-6 py-5">
                <div>
                    <h2 class="text-lg font-semibold text-[#202124]"
                        x-text="modalMode === 'add' ? 'Add Supplier' : 'Edit Supplier'">
                    </h2>

                    <p class="mt-1 text-xs text-[#5f6368]">
                        Enter the supplier's information below.
                    </p>
                </div>

                <button type="button" @click="showModal = false"
                    class="flex h-8 w-8 items-center justify-center rounded-full text-[#5f6368] transition hover:bg-[#f1f3f4]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Modal Form --}}
            <form
                :action="modalMode === 'add'
                    ? '{{ route('suppliers.store') }}'
                    : '{{ url('/suppliers') }}/' + editingSupplier.id"
                method="POST"
                class="flex min-h-0 flex-1 flex-col"
            >
                @csrf
                <template x-if="modalMode === 'edit'">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="flex-1 space-y-5 overflow-y-auto px-6 py-6">

                    {{-- Supplier Name --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#3c4043]">
                            Supplier Name <span class="text-[#d93025]">*</span>
                        </label>

                        <input
                            type="text"
                            name="supplier_name"
                            x-model="editingSupplier.supplier_name"
                            value="{{ old('supplier_name') }}"
                            required
                            placeholder="Enter supplier name"
                            class="h-11 w-full rounded-lg border border-[#dadce0] px-3 text-sm text-[#202124] outline-none transition placeholder:text-[#80868b] focus:border-[#1a73e8] focus:ring-1 focus:ring-[#1a73e8]"
                        >

                        @error('supplier_name')
                            <p class="mt-1 text-xs text-[#d93025]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#3c4043]">
                            Address
                        </label>

                        <textarea
                            name="address"
                            x-model="editingSupplier.address"
                            rows="3"
                            placeholder="Enter supplier address"
                            class="w-full resize-none rounded-lg border border-[#dadce0] px-3 py-3 text-sm text-[#202124] outline-none transition placeholder:text-[#80868b] focus:border-[#1a73e8] focus:ring-1 focus:ring-[#1a73e8]"
                        >{{ old('address') }}</textarea>

                        @error('address')
                            <p class="mt-1 text-xs text-[#d93025]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Contact Number --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#3c4043]">
                            Contact Number
                        </label>

                        <input
                            type="text"
                            name="contact_number"
                            x-model="editingSupplier.contact_number"
                            placeholder="Enter contact number"
                            class="h-11 w-full rounded-lg border border-[#dadce0] px-3 text-sm text-[#202124] outline-none transition placeholder:text-[#80868b] focus:border-[#1a73e8] focus:ring-1 focus:ring-[#1a73e8]"
                        >

                        @error('contact_number')
                            <p class="mt-1 text-xs text-[#d93025]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Contact Person --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#3c4043]">
                            Contact Person
                        </label>

                        <input
                            type="text"
                            name="contact_person"
                            x-model="editingSupplier.contact_person"
                            placeholder="Enter contact person's name"
                            class="h-11 w-full rounded-lg border border-[#dadce0] px-3 text-sm text-[#202124] outline-none transition placeholder:text-[#80868b] focus:border-[#1a73e8] focus:ring-1 focus:ring-[#1a73e8]"
                        >

                        @error('contact_person')
                            <p class="mt-1 text-xs text-[#d93025]">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Modal Footer --}}
                <div class="flex items-center justify-end gap-3 border-t border-[#e8eaed] bg-white px-6 py-4">
                    <button
                        type="button"
                        @click="showModal = false"
                        class="h-10 rounded-lg border border-[#dadce0] px-4 text-sm font-medium text-[#3c4043] transition hover:bg-[#f8f9fa]"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="h-10 rounded-lg bg-[#1a73e8] px-5 text-sm font-medium text-white transition hover:bg-[#1765cc]"
                        x-text="modalMode === 'add' ? 'Save Supplier' : 'Save Changes'"
                    >
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
