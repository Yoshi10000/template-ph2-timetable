<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>授業一覧 | POSSE大学</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <header class="bg-[#1f3a5f] text-white">
        <div class="mx-auto max-w-5xl px-4 py-4">
            <p class="text-xs tracking-widest text-blue-100">POSSE大学 学務ポータル</p>
            <h1 class="mt-1 text-xl font-bold">授業一覧</h1>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-blue-700">COURSES</p>
                <h2 class="mt-1 text-2xl font-bold">開講中の授業</h2>
                <p class="mt-2 text-sm text-slate-600">曜日・時限の順に表示しています。</p>
            </div>
            <a href="{{ route('entries.index') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 shadow-sm hover:bg-slate-50">
                わたしの時間割
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                <p class="font-bold">入力内容を確認してください。</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="whitespace-nowrap px-6 py-4 font-semibold">曜日</th>
                            <th class="whitespace-nowrap px-6 py-4 font-semibold">時限</th>
                            <th class="px-6 py-4 font-semibold">授業名</th>
                            <th class="whitespace-nowrap px-6 py-4 font-semibold">担当教員</th>
                            <th class="whitespace-nowrap px-6 py-4 font-semibold">教室</th>
                            <th class="whitespace-nowrap px-6 py-4 font-semibold">履修登録</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courses as $course)
                            <tr class="border-t border-slate-100 hover:bg-slate-50">
                                <td class="whitespace-nowrap px-6 py-4">{{ ['月', '火', '水', '木', '金'][$course->day - 1] }}曜日</td>
                                <td class="whitespace-nowrap px-6 py-4">{{ $course->period }}限</td>
                                <td class="px-6 py-4 font-medium">{{ $course->name }}（{{ $course->code }}）</td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $course->teacher ?: '未登録' }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $course->room ?: '未登録' }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    @if ($course->entries->isNotEmpty())
                                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">登録済み</span>
                                    @else
                                        <form action="{{ route('entries.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="course_id" value="{{ $course->id }}">
                                            <button type="submit" class="rounded-lg bg-blue-700 px-4 py-2 text-xs font-bold text-white transition hover:bg-blue-800">登録</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
