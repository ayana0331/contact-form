<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/index.css">
    <link rel="stylesheet" href="/css/sanitize.css">
    <link rel="stylesheet" href="/css/pagination.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Enriqueta:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Contact Form</title>
</head>

<body>
    <header class="header">
        <div class="header__inner">
            <p class="header__logo">FashionablyLate</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="header__button-logout">Logout</button>
            </form>
        </div>
    </header>

    <main>
        <div class="admin-content">
            <div class="admin__heading">
                <h2>Admin</h2>
            </div>

            <form class="search-form" action="{{ route('admin.index') }}" method="GET">
                <div class="search-form__group search-form__keyword">
                    <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="名前やメールアドレスを入力してください">
                </div>
                <div class="search-form__group search-form__gender">
                    <select name="gender">
                        <option value="" disabled selected>性別</option>
                        <option value="all" {{ request('gender') == 'all' ? 'selected' : '' }}>全て</option>
                        <option value="1" {{ request('gender') == '1' ? 'selected' : '' }}>男性</option>
                        <option value="2" {{ request('gender') == '2' ? 'selected' : '' }}>女性</option>
                        <option value="3" {{ request('gender') == '3' ? 'selected' : '' }}>その他</option>
                    </select>
                </div>
                <div class="search-form__group search-form__category">
                    <select name="category">
                        <option value="">お問い合わせの種類</option>
                        <option value="商品のお届けについて">商品のお届けについて</option>
                        <option value="商品の交換について">商品の交換について</option>
                        <option value="商品トラブル">商品トラブル</option>
                        <option value="ショップへのお問い合わせ">ショップへのお問い合わせ</option>
                        <option value="その他">その他</option>
                    </select>
                </div>
                <div class="search-form__group search-form__date">
                    <input type="date" name="date" class="date-picker">
                </div>
                <div class="search-form__group">
                    <button type="submit" class="search-form__button search-form__button--search">検索</button>
                    <a href="{{ route('admin.index') }}" class="search-form__button search-form__button--reset">リセット</a>
                </div>
            </form>

            <div class="table-actions">
                <form action="{{ route('admin.export') }}" method="GET">
                    <input type="hidden" name="keyword" value="{{ request('keyword') }}">
                    <input type="hidden" name="gender" value="{{ request('gender') }}">
                    <input type="hidden" name="category" value="{{ request('category') }}">
                    <input type="hidden" name="date" value="{{ request('date') }}">
                    <button type="submit" class="export-button">エクスポート</button>
                </form>
                <div class="pagination">
                    {{ $contacts->withQueryString()->links('vendor.pagination.custom') }}
                </div>
            </div>

            <table class="contact-table">
                <thead>
                    <tr>
                        <th class="col-name">お名前</th>
                        <th class="col-gender">性別</th>
                        <th class="col-email">メールアドレス</th>
                        <th class="col-category">お問い合わせの種類</th>
                        <th class="col-detail"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contacts as $contact)
                    <tr>
                        <td>{{ $contact->name }}</td>
                        <td>{{ $contact->gender_text }}</td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->category->content }}</td>
                        <td>

                            <input type="checkbox" id="modal-{{ $contact->id }}" hidden>

                            <label for="modal-{{ $contact->id }}" class="detail-button">詳細</label>

                            <div class="modal">
                                <div class="modal__content">
                                    <label for="modal-{{ $contact->id }}" class="modal__close">&times;</label>
                                    <table class="modal-table">
                                        <tr>
                                            <th>お名前</th>
                                            <td>{{ $contact->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>性別</th>
                                            <td>{{ $contact->gender_text }}</td>
                                        </tr>
                                        <tr>
                                            <th>メール</th>
                                            <td>{{ $contact->email }}</td>
                                        </tr>
                                        <tr>
                                            <th>電話番号</th>
                                            <td>{{ $contact->tel }}</td>
                                        </tr>
                                        <tr>
                                            <th>住所</th>
                                            <td>{{ $contact->address }}</td>
                                        </tr>
                                        <tr>
                                            <th>建物名</th>
                                            <td>{{ $contact->building }}</td>
                                        </tr>
                                        <tr>
                                            <th>お問い合わせの種類</th>
                                            <td>{{ $contact->category?->content }}</td>
                                        </tr>
                                        <tr>
                                            <th>お問い合わせ内容</th>
                                            <td>{{ $contact->detail }}</td>
                                        </tr>
                                    </table>

                                    <form action="{{ route('admin.delete') }}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="id" value="{{ $contact->id }}">
                                        <button type="submit" class="modal__delete-button">削除</button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </main>
</body>

</html>