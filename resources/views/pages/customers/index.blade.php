@extends('layouts.admin')

@section('title', 'Customers')
@section('page_title', 'Customers')
@section('page_description', 'Manage your customer records and contact information')

@section('content')

<div
    class="min-h-screen min-w-0 bg-[#f8f9fa] px-5 py-8 sm:px-8 lg:px-10"
    x-data="customerPage()"
    x-init="
        @if ($errors->any())
            openModal = true;
        @endif

        @if (session('success'))
            $nextTick(() => window.toast.success(@js(session('success'))));
        @endif
    "
>
    {{-- Page Header --}}
    <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-[#3c4043]">
                Customer Directory
            </h2>
            <p class="mt-1 text-sm text-[#80868b]">
                Keep track of your customers and their contact information.
            </p>
        </div>

        <button
            type="button"
            @click="openAddModal()"
            class="inline-flex h-10 items-center justify-center gap-2 rounded-full bg-[#6686b8] px-5 text-sm font-medium text-white shadow-sm transition hover:bg-[#5879ad]"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
            </svg>
            Add Customer
        </button>
    </div>

    {{-- Summary Card --}}
    <div class="mb-6 rounded-2xl border border-[#edf0f2] bg-white p-5 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#edf3fc] text-[#7898cc]">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7-7.5a4 4 0 0 1 0 7.5m3 10v-2a4 4 0 0 0-3-3.87"/>
                </svg>
            </div>

            <div>
                <p class="text-xs font-medium text-[#80868b]">Total Customers</p>
                <p class="mt-0.5 text-2xl font-semibold tracking-tight text-[#3c4043]">
                    {{ number_format($totalCustomers) }}
                </p>
            </div>
        </div>
    </div>

    {{-- Customer Table --}}
    <div class="overflow-hidden rounded-2xl border border-[#edf0f2] bg-white shadow-sm">

        {{-- Search --}}
        <div class="flex flex-col gap-3 border-b border-[#f0f2f4] p-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-sm font-semibold text-[#3c4043]">All Customers</h3>
                <p class="mt-1 text-xs text-[#9aa0a6]">
                    Customer information and contact details
                </p>
            </div>

            <form method="GET" action="{{ route('customers.index') }}" class="flex w-full gap-2 sm:w-auto">
                <div class="relative flex-1 sm:w-[280px]">
                    <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9aa0a6]"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" d="m16 16 4 4"/>
                    </svg>

                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search customers..."
                        class="h-10 w-full rounded-full border border-[#e8eaed] bg-[#fff] pl-9 pr-4 text-sm text-[#3c4043] outline-none transition placeholder:text-[#aab0b6] focus:border-[#9bb5dc] focus:ring-2 focus:ring-[#edf3fc]"
                    >
                </div>

                <button
                    type="submit"
                    class="h-10 rounded-full border border-[#e8eaed] px-4 text-sm font-medium text-[#5f6368] transition hover:bg-[#f8f9fa]"
                >
                    Search
                </button>
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left">
                <thead>
                    <tr class="bg-[#fafbfc] text-[11px] font-semibold uppercase tracking-wider text-[#9aa0a6]">
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Contact Number</th>
                        <th class="px-6 py-4">Email Address</th>
                        <th class="px-6 py-4">Address</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#f1f3f4]">
                    @forelse ($customers as $customer)
                        <tr class="transition hover:bg-[#fafbfc]">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#edf3fc] text-sm font-semibold text-[#7898cc]">
                                        {{ strtoupper(substr($customer->customer_name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="text-sm font-medium text-[#3c4043]">
                                            {{ $customer->customer_name }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-[#a0a6ad]">
                                            Customer #{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-sm text-[#5f6368]">
                                {{ $customer->contact_number ?: '—' }}
                            </td>

                            <td class="px-6 py-4 text-sm text-[#5f6368]">
                                {{ $customer->email ?: '—' }}
                            </td>

                            <td class="max-w-[220px] truncate px-6 py-4 text-sm text-[#5f6368]">
                                {{ $customer->address ?: '—' }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-1">
                                    <button
                                        type="button"
                                        @click='openEditModal(@js($customer))'
                                        title="Edit customer"
                                        class="flex h-8 w-8 items-center justify-center rounded-full text-[#8296b5] transition hover:bg-[#edf3fc]"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16 4 4 4M4 20l4-.8L19 8a2.12 2.12 0 0 0-3-3L5 16l-1 4Z"/>
                                        </svg>
                                    </button>

                                    <form
                                        method="POST"
                                        action="{{ route('customers.destroy', $customer) }}"
                                        onsubmit="return confirm('Are you sure you want to delete this customer?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            title="Delete customer"
                                            class="flex h-8 w-8 items-center justify-center rounded-full text-[#d98b86] transition hover:bg-[#fff1f0]"
                                        >
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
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
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#f1f3f4] text-[#9aa0a6]">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/>
                                    </svg>
                                </div>

                                <p class="mt-3 text-sm font-medium text-[#5f6368]">
                                    {{ $search ? 'No customers found' : 'No customers yet' }}
                                </p>

                                <p class="mt-1 text-xs text-[#9aa0a6]">
                                    {{ $search ? 'Try another search term.' : 'Add your first customer to get started.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($customers->hasPages() || $customers->total() > 0)
            <div class="flex flex-col gap-3 border-t border-[#f0f2f4] px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-[#9aa0a6]">
                    Showing
                    <span class="font-medium text-[#5f6368]">{{ $customers->firstItem() ?? 0 }}</span>
                    to
                    <span class="font-medium text-[#5f6368]">{{ $customers->lastItem() ?? 0 }}</span>
                    of
                    <span class="font-medium text-[#5f6368]">{{ $customers->total() }}</span>
                    customers
                </p>

                <div class="text-sm">
                    {{ $customers->links() }}
                </div>
            </div>
        @endif
    </div>

    {{-- Add / Edit Customer Modal --}}
    <div
        x-cloak
        x-show="openModal"
        x-transition.opacity
        class="fixed inset-0 z-[60] flex items-center justify-center overflow-y-auto bg-[#202124]/30 p-4 backdrop-blur-[2px]"
        @keydown.escape.window="openModal = false"
    >
        <div
            x-show="openModal"
            x-transition
            @click.outside="openModal = false"
            class="my-auto w-full max-w-[560px] overflow-hidden rounded-2xl bg-white shadow-xl"
        >
            {{-- Modal Header --}}
            <div class="flex items-center justify-between border-b border-[#f0f2f4] px-6 py-5">
                <div>
                    <h3
                        class="text-base font-semibold text-[#3c4043]"
                        x-text="isEditing ? 'Edit Customer' : 'Add Customer'"
                    ></h3>
                    <p class="mt-1 text-xs text-[#9aa0a6]">
                        Enter the customer's information below.
                    </p>
                </div>

                <button
                    type="button"
                    @click="openModal = false"
                    class="flex h-8 w-8 items-center justify-center rounded-full text-[#80868b] transition hover:bg-[#f1f3f4]"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>
                    </svg>
                </button>
            </div>

            <form method="POST" :action="formAction">
                @csrf
                <template x-if="isEditing">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="max-h-[65vh] space-y-4 overflow-y-auto px-6 py-5">

                    {{-- Customer Name --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-medium text-[#5f6368]">
                            Customer Name <span class="text-[#d98b86]">*</span>
                        </label>
                        <input
                            type="text"
                            name="customer_name"
                            x-model="form.customer_name"
                            required
                            placeholder="Enter customer name"
                            class="h-10 w-full rounded-lg border border-[#e8eaed] px-3 text-sm text-[#3c4043] outline-none transition placeholder:text-[#aab0b6] focus:border-[#9bb5dc] focus:ring-2 focus:ring-[#edf3fc]"
                        >
                        @error('customer_name')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Contact and Email --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-[#5f6368]">
                                Contact Number
                            </label>
                            <input
                                type="text"
                                name="contact_number"
                                x-model="form.contact_number"
                                placeholder="e.g. 09XX XXX XXXX"
                                class="h-10 w-full rounded-lg border border-[#e8eaed] px-3 text-sm text-[#3c4043] outline-none transition placeholder:text-[#aab0b6] focus:border-[#9bb5dc] focus:ring-2 focus:ring-[#edf3fc]"
                            >
                            @error('contact_number')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-[#5f6368]">
                                Email Address
                            </label>
                            <input
                                type="email"
                                name="email"
                                x-model="form.email"
                                placeholder="customer@email.com"
                                class="h-10 w-full rounded-lg border border-[#e8eaed] px-3 text-sm text-[#3c4043] outline-none transition placeholder:text-[#aab0b6] focus:border-[#9bb5dc] focus:ring-2 focus:ring-[#edf3fc]"
                            >
                            @error('email')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Address --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-medium text-[#5f6368]">
                            Address
                        </label>
                        <textarea
                            name="address"
                            x-model="form.address"
                            rows="2"
                            placeholder="Enter customer address"
                            class="w-full rounded-lg border border-[#e8eaed] px-3 py-2.5 text-sm text-[#3c4043] outline-none transition placeholder:text-[#aab0b6] focus:border-[#9bb5dc] focus:ring-2 focus:ring-[#edf3fc]"
                        ></textarea>
                        @error('address')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Notes --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-medium text-[#5f6368]">
                            Notes
                        </label>
                        <textarea
                            name="notes"
                            x-model="form.notes"
                            rows="3"
                            placeholder="Additional customer information (optional)"
                            class="w-full rounded-lg border border-[#e8eaed] px-3 py-2.5 text-sm text-[#3c4043] outline-none transition placeholder:text-[#aab0b6] focus:border-[#9bb5dc] focus:ring-2 focus:ring-[#edf3fc]"
                        ></textarea>
                        @error('notes')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="flex justify-end gap-2 border-t border-[#f0f2f4] bg-[#fafbfc] px-6 py-4">
                    <button
                        type="button"
                        @click="openModal = false"
                        class="h-10 rounded-full px-5 text-sm font-medium text-[#5f6368] transition hover:bg-[#f1f3f4]"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="h-10 rounded-full bg-[#6686b8] px-6 text-sm font-medium text-white transition hover:bg-[#5879ad]"
                        x-text="isEditing ? 'Save Changes' : 'Add Customer'"
                    ></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function customerPage() {
        return {
            openModal: false,
            isEditing: false,
            formAction: @js(route('customers.store')),

            form: {
                customer_name: '',
                contact_number: '',
                email: '',
                address: '',
                notes: '',
            },

            resetForm() {
                this.form = {
                    customer_name: '',
                    contact_number: '',
                    email: '',
                    address: '',
                    notes: '',
                };

                this.isEditing = false;
                this.formAction = @js(route('customers.store'));
            },

            openAddModal() {
                this.resetForm();
                this.openModal = true;
            },

            openEditModal(customer) {
                this.resetForm();

                this.isEditing = true;
                this.formAction = @js(url('/customers')) + '/' + customer.id;

                this.form = {
                    customer_name: customer.customer_name ?? '',
                    contact_number: customer.contact_number ?? '',
                    email: customer.email ?? '',
                    address: customer.address ?? '',
                    notes: customer.notes ?? '',
                };

                this.openModal = true;
            },
        };
    }
</script>

@endsection