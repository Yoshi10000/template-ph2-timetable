<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>授業を登録 | POSSE大学</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <header class="bg-[#1f3a5f] text-white">
        <div class="mx-auto max-w-5xl px-4 py-4">
            <p class="text-xs tracking-widest text-blue-100">POSSE大学 学務ポータル</p>
            <h1 class="mt-1 text-xl font-bold">わたしの時間割</h1>
        </div>
    </header>

    <main class="mx-auto max-w-2xl px-4 py-8">
        <a href="{{ route('entries.index') }}" class="text-sm font-medium text-blue-700 hover:underline">← 登録した授業に戻る</a>
        <section class="mt-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <p class="text-sm font-medium text-blue-700">NEW CLASS</p>
            <h2 class="mt-1 text-2xl font-bold">授業を登録する</h2>
            <p class="mt-2 text-sm text-slate-600">履修する授業を一覧から選択してください。</p>

            @if ($errors->any())
                <div class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    <p class="font-bold">入力内容を確認してください。</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('entries.store') }}" method="POST" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label for="course_id" class="mb-2 block text-sm font-semibold">授業 <span class="text-red-600">必須</span></label>
                    <select id="course_id" name="course_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        <option value="">授業を選択</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>
                                {{ ['月', '火', '水', '木', '金'][$course->day - 1] }}{{ $course->period }} {{ $course->name }}（{{ $course->teacher ?: '担当教員未登録' }}）
                            </option>
                        @endforeach
                    </select>
                    @error('course_id')
                        <p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full rounded-lg bg-blue-700 px-5 py-3 font-bold text-white shadow-sm transition hover:bg-blue-800">
                    授業を登録する
                </button>
            </form>
        </section>
    </main>
</body>
</html>