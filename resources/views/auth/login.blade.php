@extends('layouts.main')

@section('title', 'Sign-In')

@section('content')
    <div class="container">
        <h2>Login Form</h2>

        <form action="/login" method="post">
            @csrf
            <input type="email" name="email" id="email" placeholder="Email" value="{{old('email')}}" required>
            <input type="password" name="password" id="password" placeholder="password" required>
            <button type="submit">Login</button>
        </form>

        <a href="/signup">Create an Account</a>
    </div>
@endsection
