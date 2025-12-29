@extends('layouts.app')
@section('title', 'Contact Us')

@section('content')
<div style="width: 100%;margin-top: 40px;">
    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d29380.692470662107!2d72.626515!3d23.002226!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e8760d4471251%3A0xb9763f81325ae0ec!2sTalent%20Computer%20(TCIT)%20-%20Training%20Institute%20in%20Vastral!5e0!3m2!1sen!2sin!4v1746540052669!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" ></iframe>
</div>
<div class="bg-white">
    <div class="max-w-md mt-5 mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-3xl font-bold mb-4 text-center">Contact Us</h1>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif


    {{-- Contact Form --}}
    <form action="{{ route('contact.post') }}" method="POST" class="space-y-4">
        @csrf

        <input type="text" name="name" placeholder="Your Name"
            class="w-full p-2 border rounded" required>

        <input type="email" name="email" placeholder="Your Email"
            class="w-full p-2 border rounded" required>

        <textarea name="message" placeholder="Your Message"
            class="w-full p-2 border rounded" required></textarea>

        <button type="submit"
            class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 w-full">
            Send Message
        </button>
    </form>
    </div>
</div>
@endsection
