@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
@endsection

@section('title')
    <h2 class="page__title--text">Contact</h2>
@endsection

@section('content')
<div id="create__page">

    <form class="create__form" action="/confirm" method="POST" novalidate>
        @csrf
        <table>
            <tr>
                <th>お名前<span class="required">※</span></th>
                <td>
                    <div class="input__area double">
                        <input class="input__text name" type="text" name="first_name" maxlength="8" value="{{ old('first_name', $contact['first_name'] ?? '') }}" placeholder="例:山田">
                        <input class="input__text name" type="text" name="last_name" maxlength="8" value="{{ old('last_name', $contact['last_name'] ?? '') }}" placeholder="例:太郎">
                    </div>
                </td>
            </tr>

            @if($errors->has('first_name'))
            <tr>
                <td colspan="2" class="form__error">
                    @error('first_name')
                        {{ $message }}
                    @enderror
                </td>
            </tr>
            @endif

            @if($errors->has('last_name'))
            <tr>
                <td colspan="2" class="form__error">
                    @error('last_name')
                        {{ $message }}
                    @enderror
                </td>
            </tr>
            @endif

            <tr>
                <th>性別<span class="required">※</span></th>
                <td>
                    <label class="input__radio"><input type="radio" name="gender" value="1" {{ old('gender', $contact['gender'] ?? '' ) == '1' ? 'checked' : '' }}>男性</label>
                    <label class="input__radio"><input type="radio" name="gender" value="2" {{ old('gender', $contact['gender'] ?? '' ) == '2' ? 'checked' : '' }}>女性</label>
                    <label class="input__radio"><input type="radio" name="gender" value="3" {{ old('gender', $contact['gender'] ?? '' ) == '3' ? 'checked' : '' }}>その他</label>
                </td>
            </tr>

            @if($errors->has('gender'))
            <tr>
                <td colspan="2" class="form__error">
                    @error('gender')
                        {{ $message }}
                    @enderror
                </td>
            </tr>
            @endif

            <tr>
                <th>メールアドレス<span class="required">※</span></th>
                <td>
                    <input class="input__text" type="email" name="email" value="{{ old('email', $contact['email'] ?? '') }}" placeholder="例:test@example.com">
                </td>
            </tr>

            @if($errors->has('email'))
            <tr>
                <td colspan="2" class="form__error">
                    @error('email')
                        {{ $message }}
                    @enderror
                </td>
            </tr>
            @endif

            <tr>
                <th>電話番号<span class="required">※</span></th>
                <td>
                    <div class="input__area triple">
                        <input class="input__text tel" type="text" name="tel1" value="{{ old('tel1', $contact['tel1'] ?? '') }}" placeholder="080">-
                        <input class="input__text tel" type="text" name="tel2" value="{{ old('tel2', $contact['tel2'] ?? '') }}" placeholder="1234">-
                        <input class="input__text tel" type="text" name="tel3" value="{{ old('tel3', $contact['tel3'] ?? '') }}" placeholder="5678">
                    </div>
                </td>
            </tr>

            @if($errors->has('tel1'))
            <tr>
                <td colspan="2" class="form__error">
                    @error('tel1')
                        {{ $message }}
                    @enderror
                </td>
            </tr>
            @endif

            @if($errors->has('tel2'))
            <tr>
                <td colspan="2" class="form__error">
                    @error('tel2')
                        {{ $message }}
                    @enderror
                </td>
            </tr>
            @endif

            @if($errors->has('tel3'))
            <tr>
                <td colspan="2" class="form__error">
                    @error('tel3')
                        {{ $message }}
                    @enderror
                </td>
            </tr>
            @endif

            <tr>
                <th>住所<span class="required">※</span></th>
                <td>
                    <input class="input__text" type="text" name="address" value="{{ old('address', $contact['address'] ?? '') }}" placeholder="例:東京都渋谷区千駄ヶ谷1-2-3">
                </td>
            </tr>

            @if($errors->has('address'))
            <tr>
                <td colspan="2" class="form__error">
                    @error('address')
                        {{ $message }}
                    @enderror
                </td>
            </tr>
            @endif

            <tr>
                <th>建物名</th>
                <td>
                    <input class="input__text" type="text" name="building" value="{{ old('building', $contact['building'] ?? '') }}" placeholder="例:千駄ヶ谷マンション101">
                </td>
            </tr>

            <tr>
                <th>お問い合わせの種類<span class="required">※</span></th>
                <td>
                    <div class="select__area">
                    <select class="input__text category" name="category_id">
                        <option value="">選択してください</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (old('category_id', $contact['category_id'] ?? '') == $category->id) ? 'selected' : '' }}>{{ $category->content }}</option>
                        @endforeach
                    </select>
                    <span class="arrow">▼</span>
                    </div>
                </td>
            </tr>

            @if($errors->has('category_id'))
            <tr>
                <td colspan="2" class="form__error">
                    @error('category_id')
                        {{ $message }}
                    @enderror
                </td>
            </tr>
            @endif

            <tr>
                <th>お問い合わせ内容<span class="required">※</span></th>
                <td>
                    <textarea class="input__text textarea" name="detail" placeholder="お問い合わせ内容をご記載ください">{{ old('detail', $contact['detail'] ?? '') }}</textarea>
                </td>
            </tr>

            @if($errors->has('detail'))
            <tr>
                <td colspan="2" class="form__error">
                    @foreach($errors->get('detail') as $msg)
                        {{ $msg }}<br>
                    @endforeach
                </td>
            </tr>
            @endif

        </table>

        <button class="contact__button" type="submit">確認画面</button>

    </form>

</div>
@endsection