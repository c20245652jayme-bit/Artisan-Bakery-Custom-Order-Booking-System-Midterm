@extends('layouts.auth')

@section('title', 'Reset password')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Choose a new password</h1>
        <p class="mt-2 text-sm text-gray-600">Enter and confirm your new password below.</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ request()->route('token') }}">

        <flux:input
            name="email"
            label="Email address"
            :value="old('email', request('email'))"
            type="email"
            required
            autocomplete="email"
        />

        <flux:input
            name="password"
            label="New password"
            type="password"
            required
            autocomplete="new-password"
            viewable
        />

        <flux:input
            name="password_confirmation"
            label="Confirm new password"
            type="password"
            required
            autocomplete="new-password"
            viewable
        />

        <flux:button type="submit" variant="primary" class="w-full">Reset password</flux:button>
    </form>
@endsection
