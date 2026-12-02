@extends('layouts.auth')

@section('title', 'Log in')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Admin login</h1>
        <p class="mt-2 text-sm text-gray-600">Sign in to manage bakery bookings.</p>
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
        @csrf

        <flux:input
            name="email"
            label="Email address"
            :value="old('email')"
            type="email"
            required
            autofocus
            autocomplete="email"
            placeholder="email@example.com"
        />

        <flux:input
            name="password"
            label="Password"
            type="password"
            required
            autocomplete="current-password"
            viewable
        />

        <div class="flex items-center justify-between gap-4">
            <flux:checkbox name="remember" label="Remember me" :checked="old('remember')" />
            <a href="{{ route('password.request') }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                Forgot password?
            </a>
        </div>

        <flux:button type="submit" variant="primary" class="w-full">Log in</flux:button>
    </form>

@endsection
