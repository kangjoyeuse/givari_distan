@extends('app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-green-100 via-green-200 to-green-300">
    <div class="flex flex-col items-center justify-center w-full">
        <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md flex flex-col items-center">
        <div class="flex justify-center mb-6">
            <img src="https://cdn-icons-png.flaticon.com/512/616/616408.png" alt="Logo Dinas Pertanian" class="w-16 h-16">
        </div>
        <h2 class="text-2xl font-bold text-green-700 text-center mb-2">Portal Dinas Pertanian</h2>
        <p class="text-center text-green-600 mb-6">Silakan login untuk mengakses sistem</p>
    <form method="POST" action="{{ route('login') }}" class="space-y-4 w-full">
            @csrf
            <div>
                <label for="email" class="block text-green-700 font-semibold">Email</label>
                <input id="email" type="email" name="email" required autofocus class="mt-1 block w-full rounded-lg border border-green-300 focus:border-green-500 focus:ring-green-500 shadow-sm">
            </div>
            <div>
                <label for="password" class="block text-green-700 font-semibold">Password</label>
                <input id="password" type="password" name="password" required class="mt-1 block w-full rounded-lg border border-green-300 focus:border-green-500 focus:ring-green-500 shadow-sm">
            </div>
            <div class="flex items-center justify-between">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="rounded text-green-600 focus:ring-green-500">
                    <span class="ml-2 text-green-700">Remember me</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-green-600 hover:underline text-sm">Forgot your password?</a>
            </div>
            <button type="submit" class="w-full py-2 px-4 bg-green-700 text-white font-bold rounded-lg hover:bg-green-800 transition">LOG IN</button>
        </form>
        </div>
    </div>
</div>
@endsection
