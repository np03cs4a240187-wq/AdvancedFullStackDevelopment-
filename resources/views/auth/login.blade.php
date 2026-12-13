@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <section class="mx-auto w-full max-w-md rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Login</h1>
        <p class="mt-2 text-sm text-gray-600">Sign in to manage your students and courses.</p>

        <form action="{{ route('login.submit') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition focus:ring-2 @error('email') border-red-500 focus:border-red-500 focus:ring-red-100 @else border-gray-300 focus:border-blue-500 focus:ring-blue-100 @enderror">
                @error('email')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" id="password" name="password"
                        class="block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition focus:ring-2 @error('password') border-red-500 focus:border-red-500 focus:ring-red-100 @else border-gray-300 focus:border-blue-500 focus:ring-blue-100 @enderror">
                @error('password')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <label for="remember" class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" id="remember" name="remember"
                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500">
                Remember me
            </label>
            <div class="flex flex-col gap-3">
                <button type="submit"
                    class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Login
                </button>
                <a href="{{ route('register') }}"
                    class="text-center text-sm font-medium text-blue-700 hover:text-blue-800 hover:underline">
                    Create an account
                </a>
            </div>
        </form>
    </section>
@endsection
