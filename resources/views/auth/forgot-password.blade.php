@extends('layouts.auth')

@section('title', 'Forgot password')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Reset your password</h1>
        <p class="mt-2 text-sm text-gray-600">Enter your email and we’ll send a reset link.</p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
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

        <flux:button type="submit" variant="primary" class="w-full">Email password reset link</flux:button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        <a href="{{ route('login') }}" class="font-semibold text-gray-900 underline">Return to login</a>
    </p>
@endsection
