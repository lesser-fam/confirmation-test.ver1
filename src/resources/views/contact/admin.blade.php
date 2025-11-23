@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('detail__modal');
    const closeBtn = document.getElementById('modal__close');

    document.querySelectorAll('.detail__btn').forEach(btn => {
        btn.addEventListener('click', function() {

            document.getElementById('modal__name').textContent = this.dataset.first_name + ' ' + this.dataset.last_name;
            document.getElementById('modal__gender').textContent = this.dataset.gender == 1 ? '男性' : (this.dataset.gender == 2 ? '女性' : 'その他');
            document.getElementById('modal__email').textContent = this.dataset.email;
            document.getElementById('modal__tel').textContent = this.dataset.tel;
            document.getElementById('modal__address').textContent = this.dataset.address;
            document.getElementById('modal__building').textContent = this.dataset.building;
            document.getElementById('modal__category').textContent = this.dataset.category;
            document.getElementById('modal__detail').textContent = this.dataset.detail;

            document.getElementById('delete__id').value = this.dataset.id;

            modal.style.display = 'flex';
        });
    });

    closeBtn.addEventListener('click', () => modal.style.display = 'none');
    window.addEventListener('click', e => {
        if (e.target === modal) modal.style.display = 'none';
    });
});
</script>
@endsection

@section('auth')
    @if(Auth::check())
    <form class="logout__form" action="/logout" method="POST">
    @csrf
        <button class="header__nav--link">logout</button>
    </form>
    @endif
@endsection

@section('title')
    <h2 class="page__title--text">Admin</h2>
@endsection

@section('content')
<div id="admin__page">

        <form class="action__row first" action="/search" method="GET">
            @csrf
            <input class="input__keyword" name="keyword" type="text" value="{{ request('keyword') }}" placeholder="名前やメールアドレスを入力してください">

            <div class="select__area gender">
            <select class="select__gender" name="gender" >
                <option value="">性別</option>
                <option value="1" {{ request('gender') == 1 ? 'selected' : '' }}>男性</option>
                <option value="2" {{ request('gender') == 2 ? 'selected' : '' }}>女性</option>
                <option value="3" {{ request('gender') == 3 ? 'selected' : '' }}>その他</option>
            </select>
            <span class="arrow">▼</span>
            </div>

            <div class="select__area category">
            <select class="select__category" name="category_id">
                <option value="">お問い合わせの種類</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->content }}</option>
                @endforeach
            </select>
            <span class="arrow">▼</span>
            </div>

            <div class="select__area date">
            <input class="select__date" type="date" name="date" value="{{ request('date') }}">
            <span class="arrow">▼</span>
            </div>

            <button class="filter__button" type="submit">検索</button>

            <a href="{{ route('admin.reset') }}" class="filter__button reset">リセット</a>

        </form>

    <div class="action__row second">

            <a href="{{ route('contacts.export', request()->all()) }}" class="export__btn">エクスポート</a>
        
        <div class="pagination">
            {{-- 前ページ --}}
            @if($contacts->onFirstPage())
                <span class="disabled">＜</span>
            @else
                <a href="{{ $contacts->appends(request()->all())->previousPageUrl() }}">＜</a>
            @endif

            {{-- ページ番号 --}}
            @for($i=1; $i<=$contacts->lastPage(); $i++)
                @if($i==$contacts->currentPage())
                    <span class="current">{{ $i }}</span>
                @else
                    <a href="{{ $contacts->appends(request()->all())->url($i) }}">{{ $i }}</a>
                @endif
            @endfor

            {{-- 次ページ --}}
            @if($contacts->hasMorePages())
                <a href="{{ $contacts->appends(request()->all())->nextPageUrl() }}">＞</a>
            @else
                <span class="disabled">＞</span>
            @endif
        </div>
    </div>

    <table  class="action__row third">
        <tr>
            <th>お名前</th>
            <th>性別</th>
            <th>メールアドレス</th>
            <th>お問い合わせの種類</th>
            <th></th>
        </tr>

        @foreach($contacts as $contact)
        <tr>
            <td>{{ $contact->first_name }}　{{ $contact->last_name }}</td>
            <td>{{ $contact->gender == 1 ? '男性' : ($contact->gender == 2 ? '女性' : 'その他') }}</td>
            <td>{{ $contact->email }}</td>
            <td>{{ $contact->category->content ?? '' }}</td>
            <td>
                <button class="detail__btn"
                    data-id="{{ $contact->id }}"
                    data-first_name="{{ $contact->first_name }}"
                    data-last_name="{{ $contact->last_name }}"
                    data-gender="{{ $contact->gender }}"
                    data-email="{{ $contact->email }}"
                    data-tel="{{ $contact->tel }}"
                    data-address="{{ $contact->address }}"
                    data-building="{{ $contact->building }}"
                    data-category="{{ $contact->category->content ?? '' }}"
                    data-detail="{{ $contact->detail }}"
                >詳細</button>
            </td>
        </tr>
        @endforeach
    </table>

    <!-- モーダル -->
    <div id="detail__modal" class="modal">
        <div class="modal__content">
            <span id="modal__close" class="modal__close">&times;</span>
            <table>
                <tr><th>お名前</th><td id="modal__name"></td></tr>
                <tr><th>性別</th><td id="modal__gender"></td></tr>
                <tr><th>メールアドレス</th><td id="modal__email"></td></tr>
                <tr><th>電話番号</th><td id="modal__tel"></td></tr>
                <tr><th>住所</th><td id="modal__address"></td></tr>
                <tr><th>建物名</th><td id="modal__building"></td></tr>
                <tr><th>お問い合わせの種類</th><td id="modal__category"></td></tr>
                <tr><th>お問い合わせ内容</th><td id="modal__detail"></td></tr>
            </table>

            <form id="delete__form" action="/delete" method="POST">
                @csrf
                @method('DELETE')
                <input type="hidden" name="id" id="delete__id">
                <button class="modal__delete--button" type="submit">削除</button>
            </form>
        </div>
    </div>
@endsection