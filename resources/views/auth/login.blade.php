@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
    <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                class="w-full px-4 py-3 border @error('email') border-red-500 @else border-gray-300 @enderror rounded-xl focus:ring-2 focus:ring-[#071e44] focus:border-transparent outline-none transition">
            @error('email')
                <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
            <div class="relative">
                <input type="password" name="password" id="password" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#071e44] focus:border-transparent outline-none transition pr-10">
                <button type="button" onclick="toggleVisibility('password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-[#071e44] transition-colors">
                    <svg id="icon-password" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="flex items-center">
            <input type="checkbox" name="remember" id="remember" class="rounded-md border-gray-300 text-[#071e44] focus:ring-[#071e44]">
            <label for="remember" class="ml-3 text-sm text-gray-600 font-medium">Remember me</label>
        </div>

        <button type="submit" class="w-full bg-[#071e44] hover:bg-[#0a2d52] text-white font-bold py-3 px-4 rounded-xl transition duration-200 transform active:scale-[0.98] shadow-lg">
            Sign In to NUBB
        </button>
    </form>

    <div class="mt-6 text-center border-t border-gray-100 pt-6">
        <p class="text-sm text-gray-600">
            Don't have an account? <a href="{{ route('register') }}" class="font-bold text-[#071e44] hover:text-[#0a2d52] transition">Create one</a>
        </p>
    </div>
@endsection
