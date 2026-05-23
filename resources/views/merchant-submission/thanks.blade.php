<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>提交成功 - {{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }</style>
</head>
<body class="min-h-screen bg-[#f6f5f4] antialiased flex items-center justify-center px-4 py-16">
    <div class="max-w-md w-full text-center">
        <div class="mb-6 inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-[rgba(0,0,0,0.95)] mb-3">感謝您的提交！</h1>
        <p class="text-sm text-[#615d59] mb-8">我們已收到您的資料，團隊會盡快跟進並與您聯絡。</p>
        <a href="{{ route('merchant-submission.create') }}"
           class="inline-flex items-center px-6 py-3 bg-[#0075de] text-white text-sm font-semibold rounded-xl hover:bg-[#005bab] transition-colors">
            再次提交
        </a>
    </div>
</body>
</html>
