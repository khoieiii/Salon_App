<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo mã thanh toán</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl p-8 border border-gray-100">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Tạo Mã VietQR</h2>

        <form action="/pay" method="GET" class="mb-8">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-400 mb-2">NHẬP SỐ TIỀN THANH TOÁN</label>
                <div class="relative">
                    <input type="number" name="amount" required min="1000"
                           class="w-full px-5 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl focus:border-blue-500 focus:outline-none text-2xl font-bold text-gray-800 transition"
                           placeholder="Ví dụ: 200000" value="{{ $amount > 0 ? $amount : '' }}">
                    <span class="absolute right-5 top-4 text-gray-400 font-bold text-xl">đ</span>
                </div>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl transition shadow-lg">
                Tạo mã QR quét ngay
            </button>
        </form>

        <hr class="border-dashed border-gray-200 mb-8">

        @if($qrUrl)
            <div class="text-center animate-fadeIn">
                <p class="text-sm text-gray-400 uppercase font-bold mb-2">Quét mã để trả: <span class="text-blue-600">{{ number_format($amount) }}đ</span></p>
                <div class="bg-white p-3 border-2 border-blue-100 rounded-3xl inline-block shadow-inner mb-4">
                    <img src="{{ $qrUrl }}" alt="VietQR" class="w-64 h-auto rounded-xl">
                </div>
                <p class="text-xs text-gray-400 italic">Mã đơn: #{{ $orderId }}</p>
            </div>
        @else
            <div class="text-center py-10">
                <div class="text-5xl mb-4">💳</div>
                <p class="text-gray-400">Vui lòng nhập số tiền để hiện mã QR</p>
            </div>
        @endif
    </div>

    <style>
        .animate-fadeIn { animation: fadeIn 0.5s ease-in; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</body>
</html>
