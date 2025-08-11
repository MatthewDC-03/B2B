@extends('layouts.main')

@section('title', 'SignUp')

@section('content')
        <div class="container">
        <h2>Login Form</h2>

   <form action="/signup" method="POST">
        @csrf
        <input type="text" name="name" id="name" placeholder="Name" value="{{old('name')}}" required>
        <input type="email" name="email" id="email" placeholder="Email" value="{{old('email')}}" required>
        <input type="password" name="password" id="password" placeholder="Password" required>
        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm Password" required>
        <button type="submit">Register</button>
    </form>

    <a href="/login">Already have an account? Login</a>
    </div>

@endsection
