@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('auth')
    <a class="header__nav--link" href="/login">login</a>
@endsection

@section('title')
    <h2 class="page__title--text">Register</h2>
@endsection

@section('content')
<div id="register__page">

    <form class="register__form" action="/register" method="POST" novalidate>
        @csrf
        <div class="register__form--item">
            <label>お名前</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="例:山田  太郎">
        </div>
        
        @error('name')
            <div class="form__error">{{ $message }}</div>
        @enderror
        

        <div class="register__form--item">
            <label>メールアドレス</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="例:test@example.com">
        </div>
        
        @error('email')
            <div class="form__error">{{ $message }}</div>
        @enderror
        

        <div class="register__form--item">
            <label>パスワード</label>
            <input type="password" name="password" placeholder="例:coachtechno6">
        </div>
        
        @error('password')
            <div class="form__error">{{ $message }}</div>
        @enderror
        

        <button class="register__form--button" type="submit">登録</button>
    </form>

@endsection