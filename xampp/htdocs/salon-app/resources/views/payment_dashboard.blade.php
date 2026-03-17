<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý doanh thu Salon</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen p-4 md:p-8">

    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-black text-gray-800">Doanh thu Salon ✂️</h1>
            <a href="/pay" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-xl font-bold transition shadow-lg">
                + Tạo đơn mới
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <p class="text-gray-400 font-bold text-sm uppercase">Tổng doanh thu</p>
                <p class="text-4xl font-black text-green-600">{{ number_format($totalRevenue) }}đ</p>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <p class="text-gray-400 font-bold text-sm uppercase">Tổng số lượt khách</p>
                <p class="text-4xl font-black text-blue-600">{{ $totalOrders }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50">
                <h3 class="font-bold text-gray-700">Lịch sử thanh toán gần đây</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 text-gray-400 text-xs uppercase font-bold">
                            <th class="px-6 py-4">Mã đơn</th>
                            <th class="px-6 py-4">Số tiền</th>
                            <th class="px-6 py-4">Nội dung</th>
                            <th class="px-6 py-4">Thời gian</th>
                            <th class="px-6 py-4">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($payments as $payment)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-mono font-bold text-gray-700">#{{ $payment->order_id }}</td>
                            <td class="px-6 py-4 text-blue-600 font-bold">{{ number_format($payment->amount) }}đ</td>
                            <td class="px-6 py-4 text-gray-500">{{ $payment->description }}</td>
                            <td class="px-6 py-4 text-gray-400 text-sm">{{ $payment->created_at->format('H:i d/m/Y') }}</td>
                            <td class="px-6 py-4">
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold uppercase">
                                    {{ $payment->status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
