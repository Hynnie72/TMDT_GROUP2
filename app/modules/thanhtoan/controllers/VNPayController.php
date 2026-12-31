<?php
/**
 * TV4 – Thanh toán: điều khiển luồng VNPay.
 *  - /thanh-toan/vnpay-test   : trang chạy thử kết nối sandbox (chỉ mở khi APP_DEBUG=true)
 *  - /thanh-toan/vnpay-return : VNPay chuyển trình duyệt khách về sau khi thanh toán
 *  - /thanh-toan/vnpay-ipn    : VNPay gọi server-to-server báo kết quả (cần URL public)
 */
class VNPayController extends Controller
{
    private const TEST_PREFIX = 'TEST';

    // GET /thanh-toan/vnpay-test
    public function test(): void
    {
        $this->guardDebug();

        $c = VNPayService::config();
        $this->view('thanhtoan/vnpay-test', [
            'title'       => 'Chạy thử VNPay Sandbox',
            'configured'  => VNPayService::isConfigured(),
            'is_sandbox'  => VNPayService::isSandbox(),
            'tmn_code'    => VNPayService::mask($c['tmn_code']),
            'hash_secret' => VNPayService::mask($c['hash_secret']),
            'pay_url'     => $c['url'],
            'return_url'  => $c['return_url'],
        ]);
    }

    // POST /thanh-toan/vnpay-test  → chuyển sang cổng VNPay sandbox
    public function createTest(): void
    {
        $this->guardDebug();
        $this->requireCsrf();

        if (!VNPayService::isConfigured()) {
            flash('error', 'Chưa có VNPAY_TMN_CODE / VNPAY_HASH_SECRET trong file .env.');
            $this->redirect('/thanh-toan/vnpay-test');
        }

        $amount = (int) ($_POST['amount'] ?? 10000);
        if ($amount < 10000 || $amount > 50000000) {
            flash('error', 'Số tiền chạy thử phải từ 10.000₫ đến 50.000.000₫.');
            $this->redirect('/thanh-toan/vnpay-test');
        }
        $bankCode = in_array($_POST['bank_code'] ?? '', ['', 'NCB', 'VNBANK', 'VNPAYQR', 'INTCARD'], true)
            ? (string) ($_POST['bank_code'] ?? '')
            : '';

        $txnRef = VNPayService::generateTxnRef(self::TEST_PREFIX);
        $url = VNPayService::createPaymentUrl($txnRef, $amount, 'Thanh toan thu PawHome ' . $txnRef, $bankCode);

        header('Location: ' . $url);
        exit;
    }

    // GET /thanh-toan/vnpay-return
    public function handleReturn(): void
    {
        $query = $_GET;
        $txnRef = (string) ($query['vnp_TxnRef'] ?? '');
        $code = (string) ($query['vnp_ResponseCode'] ?? '99');
        $validSignature = VNPayService::verify($query);
        $isTest = str_starts_with($txnRef, self::TEST_PREFIX);

        // Môi trường localhost không nhận được IPN → cập nhật luôn tại Return URL (idempotent, an toàn khi IPN gọi lại)
        if ($validSignature && !$isTest) {
            VNPayService::applyResult($query);
        }

        $this->view('thanhtoan/vnpay-ket-qua', [
            'title'      => 'Kết quả thanh toán VNPay',
            'valid'      => $validSignature,
            'success'    => $validSignature && VNPayService::isSuccess($query),
            'message'    => $validSignature ? VNPayService::responseMessage($code) : VNPayService::responseMessage('97'),
            'is_test'    => $isTest,
            'txn_ref'    => $txnRef,
            'amount'     => (int) ($query['vnp_Amount'] ?? 0) / 100,
            'bank_code'  => (string) ($query['vnp_BankCode'] ?? ''),
            'txn_no'     => (string) ($query['vnp_TransactionNo'] ?? ''),
            'pay_date'   => (string) ($query['vnp_PayDate'] ?? ''),
            'resp_code'  => $code,
        ]);
    }

    // GET /thanh-toan/vnpay-ipn  (VNPay gọi, phải trả JSON đúng định dạng)
    public function handleIpn(): void
    {
        $query = $_GET;
        if (!VNPayService::verify($query)) {
            $this->json(['RspCode' => '97', 'Message' => 'Invalid signature']);
        }

        $rsp = VNPayService::applyResult($query);
        $messages = [
            '00' => 'Confirm Success',
            '01' => 'Order not found',
            '02' => 'Order already confirmed',
            '04' => 'Invalid amount',
            '99' => 'Unknown error',
        ];
        $this->json(['RspCode' => $rsp, 'Message' => $messages[$rsp] ?? 'Unknown error']);
    }

    // Trang chạy thử chỉ dùng khi phát triển, tránh lộ trên môi trường thật
    private function guardDebug(): void
    {
        if (!config('app.debug', false)) {
            http_response_code(404);
            $this->view('404', ['title' => 'Không tìm thấy trang']);
            exit;
        }
    }
}
