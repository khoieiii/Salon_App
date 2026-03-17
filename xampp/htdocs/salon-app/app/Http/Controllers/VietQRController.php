<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;

class VietQRController extends Controller
{
    public function showPayment(Request $request)
    {
        // 1. Lấy số tiền từ form gửi lên, nếu không có thì mặc định là 0
        $amount = $request->input('amount', 0);
        $qrUrl = null;
        $orderId = null;

        // 2. Chỉ tạo mã QR khi số tiền lớn hơn 0
        if ($amount > 0) {
            $bankId = 'mbbank';
            $accountNo = '0937989681';
            $accountName = 'Hoang Minh Khoi';

            $orderId = 'SALON' . strtoupper(bin2hex(random_bytes(3)));
            $description = "Thanh toan don hang " . $orderId;

            // Lưu vào Database
            Payment::create([
                'order_id' => $orderId,
                'amount' => $amount,
                'description' => $description,
                'status' => 'pending'
            ]);

            // Tạo link QR
            $qrUrl = "https://img.vietqr.io/image/{$bankId}-{$accountNo}-compact.png?" . http_build_query([
                'amount' => $amount,
                'addInfo' => $description,
                'accountName' => $accountName
            ]);
        }

        return view('vietqr_payment', compact('qrUrl', 'amount', 'orderId'));
    }
    public function dashboard()
    {
        // 1. Lấy tất cả giao dịch, sắp xếp mới nhất lên đầu
        $payments = Payment::orderBy('created_at', 'desc')->get();

        // 2. Tính tổng doanh thu (chỉ tính những đơn đã lưu)
        $totalRevenue = Payment::sum('amount');

        // 3. Đếm tổng số đơn hàng
        $totalOrders = Payment::count();

        return view('payment_dashboard', compact('payments', 'totalRevenue', 'totalOrders'));
    }
}
