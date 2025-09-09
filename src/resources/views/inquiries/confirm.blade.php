<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/confirm.css">
    <link rel="stylesheet" href="/css/sanitize.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Enriqueta:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Contact Form</title>
</head>

<body>
    <header class="header">
        <div class="header__inner">
            <p class="header__logo">
                FashionablyLate
            </p>
        </div>
    </header>

    <main>
        <div class="confirm__content">
            <div class="confirm__heading">
                <h2>Confirm</h2>
            </div>
            <form class="form" action="{{ route('contacts.store') }}" method="POST">
                @csrf
                <div class="confirm-table">
                    <table class="confirm-table__inner">
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">お名前</th>
                            <td class="confirm-table__text">
                                <input type="text" name="name" value="{{ ($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? '') }}" readonly />
                                <input type="hidden" name="first_name" value="{{ $data['first_name'] }}">
                                <input type="hidden" name="last_name" value="{{ $data['last_name'] }}">
                            </td>
                        </tr>
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">性別</th>
                            <td class="confirm-table__text">
                                @php
                                $genderLabels = [1 => '男性', 2 => '女性', 3 => 'その他'];
                                @endphp
                                <input type="text" name="gender" value="{{ $genderLabels[$data['gender']] ?? '' }}" readonly />
                                <input type="hidden" name="gender" value="{{ $data['gender'] }}">
                            </td>
                        </tr>
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">メールアドレス</th>
                            <td class="confirm-table__text">
                                <input type="email" name="email" value="{{ $data['email'] }}" readonly />
                                <input type="hidden" name="email" value="{{ $data['email'] }}">
                            </td>
                        </tr>
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">電話番号</th>
                            <td class="confirm-table__text">
                                <input type="tel" name="tel1"
                                    value="{{ $data['tel1'] }}{{ $data['tel2'] }}{{ $data['tel3'] }}" readonly />
                                <input type="hidden" name="tel1" value="{{ $data['tel1'] }}">
                                <input type="hidden" name="tel2" value="{{ $data['tel2'] }}">
                                <input type="hidden" name="tel3" value="{{ $data['tel3'] }}">
                            </td>
                        </tr>
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">住所</th>
                            <td class="confirm-table__text">
                                <input type="text" name="address" value="{{ $data['address'] }}" readonly />
                                <input type="hidden" name="address" value="{{ $data['address'] }}">
                            </td>
                        </tr>
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">建物名</th>
                            <td class="confirm-table__text">
                                <input type="text" name="building" value="{{ $data['building'] ?? '' }}" readonly>
                                <input type="hidden" name="building" value="{{ $data['building'] ?? '' }}">
                            </td>
                        </tr>
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">お問い合わせの種類</th>
                            <td class="confirm-table__text">
                                @php
                                $selectedCategory = $categories->firstWhere('id', $data['category_id']);
                                @endphp
                                <input type="text" name="category_id" value="{{ $selectedCategory->content ?? '' }}" readonly />
                                <input type="hidden" name="category_id" value="{{ $data['category_id'] }}">
                            </td>
                        </tr>
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">お問い合わせ内容</th>
                            <td class="confirm-table__text">
                                <input type="text" name="content" value="{{ $data['content'] }}" readonly />
                                <input type="hidden" name="content" value="{{ $data['content'] }}">
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="form__button">
                    <button class="form__button-submit" type="submit">送信</button>
                    <a class="form__button-edit" href="{{ route('contacts.create', $data) }}">修正</a>
                </div>
            </form>
        </div>
    </main>
</body>

</html>