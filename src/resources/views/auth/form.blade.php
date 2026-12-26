<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $register ? 'ユーザー登録' : 'ログイン' }} | POSSE大学</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <main class="mx-auto mt-12 max-w-md rounded-xl bg-white p-8 shadow">
        <p class="text-sm text-blue-800">POSSE大学 学務ポータル</p>
        <h1 class="my-5 text-2xl font-bold">{{ $register ? 'ユーザー登録' : 'ログイン' }}</h1>
        @if ($errors->any())
            <ul role="alert" class="mb-4 text-red-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <form method="POST" action="{{ $register ? route('register') : route('login') }}" class="space-y-4" novalidate>
            @csrf
            @if ($register)
                <label class="block">名前
                    <input class="block w-full rounded border p-2" name="name" value="{{ old('name') }}" autocomplete="name">
                </label>
            @endif
            <label class="block">メールアドレス
                <input class="block w-full rounded border p-2" type="email" name="email" value="{{ old('email') }}" autocomplete="username">
            </label>
            <label class="block">パスワード{{ $register ? '（8文字以上）' : '' }}
                <input class="block w-full rounded border p-2" type="password" name="password" autocomplete="{{ $register ? 'new-password' : 'current-password' }}">
            </label>
            @if ($register)
                <label class="block">パスワード（確認用）
                    <input class="block w-full rounded border p-2" type="password" name="password_confirmation" autocomplete="new-password">
                </label>
            @endif
            <button class="w-full rounded bg-[#1f3a5f] p-3 text-white">{{ $register ? '登録する' : 'ログイン' }}</button>
        </form>
        <a class="mt-5 block text-blue-800 underline" href="{{ $register ? route('login') : route('register') }}">
            {{ $register ? 'ログイン画面へ' : '新規ユーザー登録' }}
        </a>
    </main>
</body>
</html>
