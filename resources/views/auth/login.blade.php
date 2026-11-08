
@extends('layouts.guest')

@section('title', 'Sign in')

@section('content')
<div class="min-h-screen flex bg-white">

    {{-- LEFT BRANDING PANEL --}}
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden
                bg-[#f8fafd] items-center justify-center p-16">

        {{-- Decorative Background --}}
        <div class="absolute -top-40 -left-40 h-[500px] w-[500px]
                    rounded-full bg-[#d3e3fd]/40 blur-3xl"></div>

        <div class="absolute -bottom-40 -right-32 h-[450px] w-[450px]
                    rounded-full bg-[#e8def8]/50 blur-3xl"></div>

        <div class="relative z-10 w-full max-w-lg">

            {{-- Brand --}}
            <div class="flex items-center gap-3 mb-20">

                <div class="grid h-12 w-12 grid-cols-2 gap-1 rounded-xl bg-white p-2 shadow-sm">
                    <span class="rounded-sm bg-[#4285F4]"></span>
                    <span class="rounded-sm bg-[#EA4335]"></span>
                    <span class="rounded-sm bg-[#34A853]"></span>
                    <span class="rounded-sm bg-[#FBBC05]"></span>
                </div>

                <div>
                    <h1 class="text-2xl font-semibold tracking-tight text-[#202124]">
                        POS<span class="text-[#4285F4]">2</span>
                    </h1>
                    <p class="text-xs tracking-wide text-[#5f6368]">
                        POINT OF SALE MANAGEMENT
                    </p>
                </div>

            </div>

            {{-- Main Heading --}}
            <h2 class="text-[48px] font-normal leading-[1.2]
                       tracking-tight text-[#202124]">
                Everything your
                business needs,
                <span class="text-[#4285F4]">in one place.</span>
            </h2>

            <p class="mt-7 max-w-md text-[16px] leading-8 text-[#5f6368]">
                A smarter way to manage your sales, inventory,
                transactions, and business operations.
                Simple tools designed to keep your business moving.
            </p>

            {{-- Feature Highlights --}}
            <div class="mt-12 space-y-5">

                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 items-center justify-center
                                rounded-full bg-[#d3e3fd] text-[#1967d2]">
                        <svg width="20" height="20" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M3 3v18h18"/>
                            <path d="m19 9-5 5-4-4-4 4"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-[#3c4043]">
                        Monitor sales and business performance
                    </span>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 items-center justify-center
                                rounded-full bg-[#e6f4ea] text-[#188038]">
                        <svg width="20" height="20" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M3 7h18v14H3z"/>
                            <path d="M16 3H8L3 7h18z"/>
                            <path d="M12 11v6m-3-3h6"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-[#3c4043]">
                        Keep inventory organized and updated
                    </span>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 items-center justify-center
                                rounded-full bg-[#fef7e0] text-[#b06000]">
                        <svg width="20" height="20" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="M3 10h18m-14 5h4"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-[#3c4043]">
                        Manage transactions with confidence
                    </span>
                </div>

            </div>

            <div class="mt-20 border-t border-[#dadce0] pt-6">
                <p class="text-xs text-[#80868b]">
                    A smarter way to manage your business.
                </p>
            </div>

        </div>
    </div>


    {{-- RIGHT LOGIN PANEL --}}
    <div class="flex w-full lg:w-1/2 items-center justify-center
                bg-white px-6 py-12 sm:px-12 lg:px-16">

        <div class="w-full max-w-[420px]">

            {{-- Mobile Logo --}}
            <div class="mb-14 flex items-center gap-3 lg:hidden">

                <div class="grid h-11 w-11 grid-cols-2 gap-1 rounded-xl bg-white p-1.5 shadow-sm">
                    <span class="rounded-sm bg-[#4285F4]"></span>
                    <span class="rounded-sm bg-[#EA4335]"></span>
                    <span class="rounded-sm bg-[#34A853]"></span>
                    <span class="rounded-sm bg-[#FBBC05]"></span>
                </div>

                <span class="text-2xl font-semibold text-[#202124]">
                    POS<span class="text-[#4285F4]">2</span>
                </span>

            </div>


            {{-- Login Heading --}}
            <div class="mb-10">

                <div class="mb-4 inline-flex h-12 w-12 items-center justify-center
                            rounded-full bg-[#e8f0fe] text-[#1967d2]">

                    <svg width="24" height="24" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.7" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>

                </div>

                <h2 class="text-[32px] font-normal tracking-tight text-[#202124]">
                    Welcome back
                </h2>

                <p class="mt-3 text-sm leading-6 text-[#5f6368]">
                    Sign in to your POS2 account to continue
                    managing your business.
                </p>

            </div>


            {{-- Login Form --}}
            <form method="POST"
                  action="{{ route('login.store') }}"
                  class="space-y-7">

                @csrf

                {{-- Email --}}
                <div>
                    <label for="email"
                           class="mb-2 block text-sm font-medium text-[#3c4043]">
                        Email address
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email address"
                        autocomplete="username"
                        required
                        autofocus
                        class="w-full rounded-lg border border-[#dadce0]
                               bg-white px-4 py-3.5 text-sm text-[#202124]
                               outline-none transition-all duration-200
                               placeholder:text-[#9aa0a6]
                               hover:border-[#80868b]
                               focus:border-[#1a73e8]
                               focus:ring-1 focus:ring-[#1a73e8]"
                    >

                    @error('email')
                        <p class="mt-2 text-xs text-[#d93025]">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- Password --}}
                <div>
                    <label for="password"
                           class="mb-2 block text-sm font-medium text-[#3c4043]">
                        Password
                    </label>

                    <div class="relative">

                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                            class="w-full rounded-lg border border-[#dadce0]
                                   bg-white px-4 py-3.5 pr-14 text-sm
                                   text-[#202124] outline-none transition-all
                                   placeholder:text-[#9aa0a6]
                                   hover:border-[#80868b]
                                   focus:border-[#1a73e8]
                                   focus:ring-1 focus:ring-[#1a73e8]"
                        >

                        <button
                            type="button"
                            id="togglePassword"
                            class="absolute inset-y-0 right-0 flex items-center
                                   px-4 text-[#5f6368] hover:text-[#1a73e8]"
                            aria-label="Show password"
                        >
                            <svg id="eyeIcon" width="20" height="20"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>

                    </div>
                </div>


                {{-- Remember Me --}}
                <div class="flex items-center">

                    <label class="flex cursor-pointer items-center gap-3">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            @checked(old('remember'))
                            class="h-4 w-4 rounded border-[#dadce0]
                                   accent-[#1a73e8] focus:ring-[#1a73e8]"
                        >

                        <span class="text-sm text-[#5f6368]">
                            Remember me
                        </span>

                    </label>

                </div>


                {{-- Sign In --}}
                <button
                    type="submit"
                    class="flex w-full items-center justify-center gap-2
                           rounded-full bg-[#1a73e8] px-6 py-3.5
                           text-sm font-semibold text-white
                           shadow-sm transition-all duration-200
                           hover:bg-[#1765cc] hover:shadow-md
                           active:scale-[0.99]"
                >
                    Sign in

                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M5 12h14m-7-7 7 7-7 7"/>
                    </svg>
                </button>

            </form>


            {{-- Security Information --}}
            <div class="mt-10 flex items-start gap-3 rounded-xl
                        bg-[#f8fafd] p-4">

                <svg class="mt-0.5 shrink-0" width="19" height="19"
                     viewBox="0 0 24 24" fill="none"
                     stroke="#5f6368" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>

                <p class="text-xs leading-5 text-[#5f6368]">
                    Your account is protected with secure authentication.
                    Access is restricted to authorized POS2 users.
                </p>

            </div>

        </div>
    </div>

</div>


{{-- Password Visibility --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const toggle = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');

        toggle.addEventListener('click', function () {

            const visible = password.type === 'password';

            password.type = visible ? 'text' : 'password';

            toggle.setAttribute(
                'aria-label',
                visible ? 'Hide password' : 'Show password'
            );

            icon.innerHTML = visible
                ? `
                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6 0 9.5 7 9.5 7a15 15 0 0 1-3 3.8"/>
                    <path d="M6.6 6.6A16.2 16.2 0 0 0 2.5 12s3.5 7 9.5 7a10.4 10.4 0 0 0 3.4-.6"/>
                `
                : `
                    <path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;

        });

    });
</script>

@endsection
