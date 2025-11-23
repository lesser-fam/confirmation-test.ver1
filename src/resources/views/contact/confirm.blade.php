@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
@endsection

@section('title')
    <h2 class="page__title--text">Confirm</h2>
@endsection

@section('content')
<div id="confirm__page">

    <form id="submit" class="submit__form" action="/thanks" method="POST">
        @csrf
        <table>

            <tr>
                <th>お名前</th>
                <td>{{ $contact['first_name'] }}　{{ $contact['last_name'] }}</td>
            </tr>

            <tr>
                <th>性別</th>
                <td>
                    {{ $contact['gender'] == 1 ? '男性' : ($contact['gender'] == 2 ? '女性' : 'その他') }}
                </td>
            </tr>
            
            <tr>
                <th>メールアドレス</th>
                <td>{{ $contact['email'] }}</td>
            </tr>
            
            <tr>
                <th>電話番号</th>
                <td>{{ $contact['tel1'] }}{{ $contact['tel2'] }}{{ $contact['tel3'] }}</td>
            </tr>

            <tr>
                <th>住所</th>
                <td>{{ $contact['address'] }}</td>
            </tr>
            
            <tr>
                <th>建物名</th>
                <td>{{ $contact['building'] ?? '' }}</td>
            </tr>
            
            <tr>
                <th>お問い合わせの種類</th>
                <td>
                    {{ $categories[$contact['category_id']] ?? '' }}
                </td>
            </tr>
            
            <tr>
                <th>お問い合わせ内容</th>
                <td>{{ $contact['detail'] }}</td>
            </tr>

            <input type="hidden" name="first_name" value="{{ $contact['first_name'] }}">
            <input type="hidden" name="last_name" value="{{ $contact['last_name'] }}">
            <input type="hidden" name="gender" value="{{ $contact['gender'] }}">
            <input type="hidden" name="email" value="{{ $contact['email'] }}">
            <input type="hidden" name="tel1" value="{{ $contact['tel1'] }}">
            <input type="hidden" name="tel2" value="{{ $contact['tel2'] }}">
            <input type="hidden" name="tel3" value="{{ $contact['tel3'] }}">
            <input type="hidden" name="address" value="{{ $contact['address'] }}">
            <input type="hidden" name="building" value="{{ $contact['building'] ?? '' }}">
            <input type="hidden" name="category_id" value="{{ $contact['category_id'] }}">
            <input type="hidden" name="detail" value="{{ $contact['detail'] }}">
            
        </table>

    </form>

    <form id="modify" class="modify__form" action="/" method="GET"></form>

    <div class="button__area">
        <button form="submit" class="submit__button" type="submit">送信</button>
        <button form="modify" class="modify__button" type="submit">修正</button>
    </div>

</div>
@endsection