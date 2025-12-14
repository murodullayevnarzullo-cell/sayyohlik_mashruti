<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yangi Mashrut Qo‘shish</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

    <div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Yangi Mashrut Qo‘shish</h1>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('mashrutlar.store') }}">
            @csrf
            <div class="mb-4">
                <label>Viloyat</label>
                <input type="text" name="viloyat" required class="w-full px-3 py-2 border rounded">
            </div>
            <div class="mb-4">
                <label>Tuman</label>
                <input type="text" name="tuman" required class="w-full px-3 py-2 border rounded">
            </div>
            <div class="mb-4">
                <label>Manzil Nomi</label>
                <input type="text" name="manzil_nomi" required class="w-full px-3 py-2 border rounded">
            </div>
            <div class="mb-4">
                <label>Rasm (URL)</label>
                <input type="text" name="rasm" class="w-full px-3 py-2 border rounded">
            </div>
            <div class="mb-4">
                <label>Manzil Linki</label>
                <input type="text" name="manzil_linki" class="w-full px-3 py-2 border rounded">
            </div>
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Qo‘shish</button>
        </form>

        <p class="mt-4">
            <a href="{{ route('admin.dashboard') }}" class="text-blue-500 hover:underline">Orqaga Dashboardga</a>
        </p>
    </div>

</body>
</html>
