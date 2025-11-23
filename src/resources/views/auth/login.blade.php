@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection

@section('auth')
    <a class="header__nav--link" href="/register">register</a>
@endsection

@section('title')
    <h2 class="page__title--text">Login</h2>
@endsection

@section('content')
<div id="login__page">

     <form class="login__form" action="/login" method="POST" novalidate>
        @csrf
        <div class="login__form--item">
            <label>メールアドレス</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="例:test@example.com">
        </div>
        
        @error('email')
            <div class="form__error">{{ $message }}</div>
        @enderror
        

        <div class="login__form--item">
            <label>パスワード</label>
            <input type="password" name="password" placeholder="例:coachtechno6">
        </div>
        
        @error('password')
            <div class="form__error">{{ $message }}</div>
        @enderror
        
        @if(session('login_error'))
            <div class="form__error">{{ session('login_error') }}</div>
        @endif
        
    
        <button class="login__form--button" type="submit">ログイン</button>
    </form>


@endsection