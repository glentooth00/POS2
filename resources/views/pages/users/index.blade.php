
@extends('layouts.admin')

@section('title', 'System Users')
@section('page_title', 'System Users')
@section('page_description', 'Manage system accounts and page access permissions')

@section('content')

<div
    class="min-h-screen w-full bg-[#f8f9fa] px-5 py-8 sm:px-8 lg:px-10"
    x-data="{
        showModal: @json($errors->any()),
        permissions: [
            { label: 'Home', value: 'dashboard' },
            { label: 'Products', value: 'products' },
            { label: 'Stock Inventory', value: 'inventory' },
            { label: 'New Stock Entries', value: 'stock-entries' },
            { label: 'Purchase Returns', value: 'purchase-returns' },
            { label: 'QA Stocks', value: 'qa-stocks' },
            { label: 'Daily Sales', value: 'daily-sales' },
            { label: 'Sales Summary', value: 'sales-summary' },
            { label: 'Supplier', value: 'suppliers' },
            { label: 'Category', value: 'categories' },
            { label: 'System User', value: 'users' }
        ],
        selectAll: false,
        toggleAll() {
            const boxes = this.$refs.permissionForm.querySelectorAll('input[name=\'page_permissions[]\']');
            boxes.forEach(box => box.checked = this.selectAll);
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
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-[#202124]">
                System Users
            </h1>

            <p class="mt-1 text-sm text-[#80868b]">
                Manage user accounts and control their system access.
            </p>
        </div>

        <button
            type="button"
            @click="showModal = true"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#1a73e8] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1765cc]"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 5v14m7-7H5"/>
            </svg>
            Add User
        </button>
    </div>

    {{-- User Summary --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-[#e8eaed] bg-white p-5 shadow-sm">
            <p class="text-sm text-[#80868b]">Total User Accounts</p>
            <h2 class="mt-2 text-3xl font-semibold text-[#202124]">
                {{ $users->total() }}
            </h2>
        </div>

        <div class="rounded-2xl border border-[#e8eaed] bg-white p-5 shadow-sm">
            <p class="text-sm text-[#80868b]">Accounts on This Page</p>
            <h2 class="mt-2 text-3xl font-semibold text-[#202124]">
                {{ $users->count() }}
            </h2>
        </div>
    </div>

    {{-- User Table --}}
    <div class="overflow-hidden rounded-2xl border border-[#e8eaed] bg-white shadow-sm">

        <div class="border-b border-[#e8eaed] px-6 py-5">
            <h2 class="text-base font-semibold text-[#202124]">
                User Accounts
            </h2>
            <p class="mt-1 text-sm text-[#80868b]">
                List of registered system users and their assigned access.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left">
                <thead class="bg-[#f8f9fa]">
                    <tr class="text-xs font-semibold uppercase tracking-wide text-[#80868b]">
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Email Address</th>
                        <th class="px-6 py-4">Page Access</th>
                        <th class="px-6 py-4">Date Created</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#f1f3f4]">
                    @forelse($users as $user)
                        <tr class="transition hover:bg-[#fafbfc]">

                            {{-- User --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#e8f0fe] text-sm font-semibold text-[#1a73e8]">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="text-sm font-semibold text-[#202124]">
                                            {{ $user->name }}
                                        </p>

                                        @if($user->id === auth()->id())
                                            <span class="text-xs text-[#1a73e8]">Current account</span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Email --}}
                            <td class="px-6 py-4 text-sm text-[#5f6368]">
                                {{ $user->email }}
                            </td>

                            {{-- Permissions --}}
                            <td class="px-6 py-4">
                                @php
                                    $accessCount = count($user->page_permissions ?? []);
                                @endphp

                                <span class="inline-flex items-center rounded-full bg-[#e8f0fe] px-3 py-1 text-xs font-semibold text-[#1967d2]">
                                    {{ $accessCount }} {{ Str::plural('Page', $accessCount) }}
                                </span>
                            </td>

                            {{-- Date --}}
                            <td class="px-6 py-4 text-sm text-[#5f6368]">
                                {{ $user->created_at?->format('M d, Y') }}
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4 text-right">
                                @if($user->id !== auth()->id())
                                    <form
                                        action="{{ route('users.destroy', $user) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this user account?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            title="Delete User"
                                            class="rounded-lg p-2 text-[#d93025] transition hover:bg-[#fce8e6]"
                                        >
                                            <svg class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="1.8">
                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M6 7h12m-10 0V5h8v2m-9 0 1 13h8l1-13M10 11v5m4-5v5"/>
                                            </svg>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-[#9aa0a6]">Protected</span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#f1f3f4]">
                                    <svg class="h-6 w-6 text-[#80868b]" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.7">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m12-13a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm3 3a4 4 0 0 1 0 8m1 2v-2a4 4 0 0 0-3-3.87"/>
                                    </svg>
                                </div>

                                <p class="text-sm font-semibold text-[#202124]">
                                    No user accounts found
                                </p>
                                <p class="mt-1 text-xs text-[#80868b]">
                                    Click Add User to create your first account.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($users->hasPages())
            <div class="border-t border-[#e8eaed] px-6 py-4">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    {{-- Add User Modal --}}
    <div
        x-cloak
        x-show="showModal"
        x-transition.opacity
        @keydown.escape.window="showModal = false"
        class="fixed inset-0 z-[110] flex items-center justify-center bg-black/40 px-4 py-4"
    >
        <div
            @click.outside="showModal = false"
            x-show="showModal"
            x-transition
            class="flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl"
        >

            {{-- Modal Header --}}
            <div class="flex shrink-0 items-center justify-between border-b border-[#e8eaed] px-6 py-4">
                <div>
                    <h2 class="text-lg font-semibold text-[#202124]">
                        Add New User
                    </h2>
                    <p class="mt-1 text-xs text-[#80868b]">
                        Create an account and assign its page permissions.
                    </p>
                </div>

                <button
                    type="button"
                    @click="showModal = false"
                    class="rounded-lg p-2 text-[#80868b] transition hover:bg-[#f1f3f4]"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m6 6 12 12M18 6 6 18"/>
                    </svg>
                </button>
            </div>

            {{-- Modal Form --}}
            <form
                action="{{ route('users.store') }}"
                method="POST"
                class="flex min-h-0 flex-1 flex-col"
            >
                @csrf

                <div class="min-h-0 flex-1 space-y-5 overflow-y-auto px-6 py-5">

                    {{-- Name --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#3c4043]">
                            Full Name <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter full name"
                            required
                            class="w-full rounded-xl border border-[#dadce0] px-4 py-3 text-sm text-[#202124] outline-none transition placeholder:text-[#9aa0a6] focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10"
                        >

                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#3c4043]">
                            Email Address <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter email address"
                            required
                            class="w-full rounded-xl border border-[#dadce0] px-4 py-3 text-sm text-[#202124] outline-none transition placeholder:text-[#9aa0a6] focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10"
                        >

                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Passwords --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>
                            <label class="mb-2 block text-sm font-medium text-[#3c4043]">
                                Password <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="password"
                                name="password"
                                placeholder="Enter password"
                                required
                                class="w-full rounded-xl border border-[#dadce0] px-4 py-3 text-sm text-[#202124] outline-none transition placeholder:text-[#9aa0a6] focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10"
                            >

                            @error('password')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-[#3c4043]">
                                Confirm Password <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                placeholder="Confirm password"
                                required
                                class="w-full rounded-xl border border-[#dadce0] px-4 py-3 text-sm text-[#202124] outline-none transition placeholder:text-[#9aa0a6] focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10"
                            >
                        </div>

                    </div>

                    <div class="border-t border-[#e8eaed] pt-5">

                        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h3 class="text-sm font-semibold text-[#202124]">
                                    Assign Page Access
                                </h3>
                                <p class="mt-1 text-xs text-[#80868b]">
                                    Select the pages this user is allowed to access.
                                </p>
                            </div>

                            <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-[#1a73e8]">
                                <input
                                    type="checkbox"
                                    x-model="selectAll"
                                    @change="toggleAll()"
                                    class="h-4 w-4 rounded border-[#dadce0] text-[#1a73e8] focus:ring-[#1a73e8]"
                                >
                                Select All
                            </label>
                        </div>

                        <div
                            x-ref="permissionForm"
                            class="grid grid-cols-1 gap-3 rounded-xl border border-[#e8eaed] p-4 sm:grid-cols-2"
                        >
                            <template x-for="permission in permissions" :key="permission.value">
                                <label class="flex cursor-pointer items-center gap-3 rounded-lg p-2.5 transition hover:bg-[#f8f9fa]">
                                    <input
                                        type="checkbox"
                                        name="page_permissions[]"
                                        :value="permission.value"
                                        @change="
                                            selectAll = [...$refs.permissionForm.querySelectorAll('input[name=\'page_permissions[]\']')]
                                                .every(box => box.checked)
                                        "
                                        class="h-4 w-4 rounded border-[#dadce0] text-[#1a73e8] focus:ring-[#1a73e8]"
                                    >

                                    <span
                                        class="text-sm font-medium text-[#3c4043]"
                                        x-text="permission.label"
                                    ></span>
                                </label>
                            </template>
                        </div>

                        @error('page_permissions')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        @error('page_permissions.*')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Modal Footer --}}
                <div class="flex shrink-0 items-center justify-end gap-3 border-t border-[#e8eaed] bg-white px-6 py-4">
                    <button
                        type="button"
                        @click="showModal = false"
                        class="rounded-xl border border-[#dadce0] bg-white px-5 py-2.5 text-sm font-semibold text-[#5f6368] transition hover:bg-[#f8f9fa]"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="rounded-xl bg-[#1a73e8] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1765cc]"
                    >
                        Create User
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection
