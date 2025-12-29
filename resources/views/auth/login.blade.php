@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-3xl font-bold mb-4 text-center">Login</h1>
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif   

    @if(session('error'))
        <div class="text-red-500 mb-4">
            {{ session('error') }}
        </div>
    @endif
    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf
            <input type="email" name="email" placeholder="Email" class="w-full p-2 border rounded" required>
        <input type="password" name="password" placeholder="Password" class="w-full p-2 border rounded" required>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 w-full">Login</button>
    </form>
</div>
@endsection
