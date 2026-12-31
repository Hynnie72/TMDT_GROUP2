<?php
/**
 * TV4 – Thanh toán: tích hợp cổng VNPay (môi trường SANDBOX).
 *
 * Mọi khóa bí mật đọc từ file .env, KHÔNG ghi cứng trong code:
 *   VNPAY_TMN_CODE     – Mã website (Terminal ID) VNPay gửi qua email khi đăng ký sandbox
 *   VNPAY_HASH_SECRET  – Chuỗi bí mật tạo chữ ký HMAC-SHA512
 *   VNPAY_URL          – https://sandbox.vnpayment.vn/paymentv2/vpcpay.html
 *   VNPAY_RETURN_URL   – URL VNPay chuyển trình duyệt khách về sau khi thanh toán
 *
 * Tài liệu: https://sandbox.vnpayment.vn/apis/docs/thanh-toan-pay/pay.html (API v2.1.0)
 */
class VNPayService
{
    public const VERSION = '2.1.0';
    public const EXPIRE_MINUTES = 30; // Khớp payment_expires_at của orders (30 phút tự hủy)

    // ---------------------------------------------------------------
    // Cấu hình
    // ---------------------------------------------------------------

    public static function config(): array
    {
        $returnUrl = env('VNPAY_RETURN_URL');
        if ($returnUrl === '') {
            $returnUrl = self::absoluteUrl('/thanh-toan/vnpay-return');
        }

        return [
            'tmn_code'    => env('VNPAY_TMN_CODE'),
            'hash_secret' => env('VNPAY_HASH_SECRET'),
            'url'         => env('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'),
            'return_url'  => $returnUrl,
        ];
    }

    public static function isConfigured(): bool
    {
        $c = self::config();
        return $c['tmn_code'] !== '' && $c['hash_secret'] !== '';
    }

    public static function isSandbox(): bool
    {
        return str_contains(self::config()['url'], 'sandbox.vnpayment.vn');
    }

    // Che bớt khóa khi hiển thị ra màn hình kiểm tra: ABCD****WXYZ
    public static function mask(string $value): string
    {
        $len = strlen($value);
        if ($len === 0) return '(chưa cấu hình)';
        if ($len <= 6) return str_repeat('*', $len);
        return substr($value, 0, 3) . str_repeat('*', $len - 6) . substr($value, -3);
    }

    // ---------------------------------------------------------------
    // Tạo URL thanh toán
    // ---------------------------------------------------------------

    /**
     * @param string $txnRef    Mã giao dịch duy nhất (vnp_TxnRef), chỉ chữ + số
     * @param int    $amount    Số tiền VND (VNPay yêu cầu nhân 100 khi gửi)
     * @param string $orderInfo Nội dung thanh toán (tiếng Việt KHÔNG dấu, không ký tự đặc biệt)
     * @param string $bankCode  Tùy chọn: VNPAYQR, VNBANK, INTCARD, NCB... (rỗng = để khách chọn)
     */
    public static function createPaymentUrl(string $txnRef, int $amount, string $orderInfo, string $bankCode = ''): string
    {
        if (!self::isConfigured()) {
            throw new RuntimeException('Chưa cấu hình VNPAY_TMN_CODE / VNPAY_HASH_SECRET trong file .env.');
        }
        if ($amount < 5000 || $amount >= 1000000000) {
            throw new InvalidArgumentException('Số tiền thanh toán VNPay phải từ 5.000₫ đến dưới 1 tỷ ₫.');
        }

        $c = self::config();
        $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh'));

        $params = [
            'vnp_Version'    => self::VERSION,
            'vnp_Command'    => 'pay',
            'vnp_TmnCode'    => $c['tmn_code'],
            'vnp_Amount'     => (string) ($amount * 100),
            'vnp_CurrCode'   => 'VND',
            'vnp_TxnRef'     => $txnRef,
            'vnp_OrderInfo'  => self::cleanOrderInfo($orderInfo),
            'vnp_OrderType'  => 'other',
            'vnp_Locale'     => 'vn',
            'vnp_ReturnUrl'  => $c['return_url'],
            'vnp_IpAddr'     => self::clientIp(),
            'vnp_CreateDate' => $now->format('YmdHis'),
            'vnp_ExpireDate' => $now->modify('+' . self::EXPIRE_MINUTES . ' minutes')->format('YmdHis'),
        ];
        if ($bankCode !== '') {
            $params['vnp_BankCode'] = $bankCode;
        }

        $hashData = self::buildHashData($params);
        $secureHash = hash_hmac('sha512', $hashData, $c['hash_secret']);

        return $c['url'] . '?' . $hashData . '&vnp_SecureHash=' . $secureHash;
    }

    // ---------------------------------------------------------------
    // Kiểm tra chữ ký dữ liệu VNPay trả về (Return URL & IPN)
    // ---------------------------------------------------------------

    public static function verify(array $query): bool
    {
        $secret = self::config()['hash_secret'];
        $received = (string) ($query['vnp_SecureHash'] ?? '');
        if ($secret === '' || $received === '') {
            return false;
        }

        $data = [];
        foreach ($query as $key => $value) {
            if (str_starts_with((string) $key, 'vnp_') && is_scalar($value)) {
                $data[$key] = (string) $value;
            }
        }
        unset($data['vnp_SecureHash'], $data['vnp_SecureHashType']);

        $expected = hash_hmac('sha512', self::buildHashData($data), $secret);
        return hash_equals(strtolower($expected), strtolower($received));
    }

    public static function isSuccess(array $query): bool
    {
        return ($query['vnp_ResponseCode'] ?? '') === '00'
            && ($query['vnp_TransactionStatus'] ?? '00') === '00';
    }

    // ---------------------------------------------------------------
    // Ghi nhận giao dịch vào CSDL (bảng payment_transactions & orders)
    // ---------------------------------------------------------------

    /**
     * Tạo bản ghi giao dịch "pending" cho 1 đơn hàng, trả về vnp_TxnRef.
     * (CheckoutController gọi trước khi chuyển khách sang VNPay.)
     */
    public static function createTransaction(int $orderId, int $amount): string
    {
        $txnRef = self::generateTxnRef('PH' . $orderId);
        Database::get()->prepare(
            "INSERT INTO payment_transactions (order_id, provider, txn_ref, amount, status)
             VALUES (:oid, 'vnpay', :ref, :amount, 'pending')"
        )->execute([':oid' => $orderId, ':ref' => $txnRef, ':amount' => $amount]);
        return $txnRef;
    }

    /**
     * Cập nhật kết quả thanh toán (đã verify chữ ký trước khi gọi).
     * Trả về mã RspCode theo chuẩn IPN VNPay:
     *   00 = xử lý thành công, 01 = không tìm thấy giao dịch,
     *   02 = giao dịch đã được xác nhận trước đó, 04 = sai số tiền, 99 = lỗi khác
     */
    public static function applyResult(array $query): string
    {
        $txnRef = (string) ($query['vnp_TxnRef'] ?? '');
        $amount = (int) ($query['vnp_Amount'] ?? 0) / 100;
        $pdo = Database::get();

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("SELECT * FROM payment_transactions WHERE txn_ref = :ref LIMIT 1 FOR UPDATE");
            $stmt->execute([':ref' => $txnRef]);
            $txn = $stmt->fetch();

            if (!$txn) {
                $pdo->rollBack();
                return '01';
            }
            if ((int) $txn['amount'] !== (int) $amount) {
                $pdo->rollBack();
                return '04';
            }
            if ($txn['status'] !== 'pending') {
                $pdo->rollBack();
                return '02';
            }

            $success = self::isSuccess($query);
            $pdo->prepare(
                "UPDATE payment_transactions
                 SET status = :status, provider_txn_no = :no, bank_code = :bank,
                     response_code = :code, raw_response = :raw,
                     paid_at = IF(:paid = 1, NOW(), NULL)
                 WHERE id = :id"
            )->execute([
                ':status' => $success ? 'success' : 'failed',
                ':no'     => $query['vnp_TransactionNo'] ?? null,
                ':bank'   => $query['vnp_BankCode'] ?? null,
                ':code'   => $query['vnp_ResponseCode'] ?? null,
                ':raw'    => json_encode($query, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                ':paid'   => $success ? 1 : 0,
                ':id'     => (int) $txn['id'],
            ]);

            $pdo->prepare(
                "UPDATE orders SET payment_status = :ps
                 WHERE id = :oid AND payment_status = 'unpaid'"
            )->execute([
                ':ps'  => $success ? 'paid' : 'failed',
                ':oid' => (int) $txn['order_id'],
            ]);

            $pdo->commit();
            return '00';
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('[VNPay] ' . $e->getMessage());
            return '99';
        }
    }

    // ---------------------------------------------------------------
    // Tiện ích
    // ---------------------------------------------------------------

    // Mã giao dịch duy nhất: <tiền tố><YmdHis><4 số ngẫu nhiên>
    public static function generateTxnRef(string $prefix = 'PH'): string
    {
        $prefix = preg_replace('/[^A-Za-z0-9]/', '', $prefix) ?? 'PH';
        return $prefix . date('YmdHis') . random_int(1000, 9999);
    }

    // Ý nghĩa mã vnp_ResponseCode (bảng mã lỗi VNPay)
    public static function responseMessage(string $code): string
    {
        return [
            '00' => 'Giao dịch thành công.',
            '07' => 'Trừ tiền thành công nhưng giao dịch bị nghi ngờ (liên quan tới lừa đảo, giao dịch bất thường).',
            '09' => 'Thẻ/Tài khoản chưa đăng ký dịch vụ InternetBanking.',
            '10' => 'Xác thực thông tin thẻ/tài khoản không đúng quá 3 lần.',
            '11' => 'Đã hết hạn chờ thanh toán. Vui lòng thực hiện lại giao dịch.',
            '12' => 'Thẻ/Tài khoản bị khóa.',
            '13' => 'Nhập sai mật khẩu xác thực giao dịch (OTP).',
            '24' => 'Khách hàng đã hủy giao dịch.',
            '51' => 'Tài khoản không đủ số dư để thực hiện giao dịch.',
            '65' => 'Tài khoản đã vượt quá hạn mức giao dịch trong ngày.',
            '75' => 'Ngân hàng thanh toán đang bảo trì.',
            '79' => 'Nhập sai mật khẩu thanh toán quá số lần quy định.',
            '97' => 'Chữ ký không hợp lệ.',
            '99' => 'Lỗi không xác định.',
        ][$code] ?? 'Giao dịch không thành công (mã ' . $code . ').';
    }

    // Chuỗi dữ liệu ký: sắp xếp key tăng dần, urlencode từng cặp key=value, nối bằng &
    private static function buildHashData(array $params): string
    {
        ksort($params);
        $pairs = [];
        foreach ($params as $key => $value) {
            $pairs[] = urlencode((string) $key) . '=' . urlencode((string) $value);
        }
        return implode('&', $pairs);
    }

    // VNPay khuyến nghị nội dung không dấu, không ký tự đặc biệt
    private static function cleanOrderInfo(string $text): string
    {
        $map = [
            'a' => 'àáạảãâầấậẩẫăằắặẳẵ', 'e' => 'èéẹẻẽêềếệểễ', 'i' => 'ìíịỉĩ',
            'o' => 'òóọỏõôồốộổỗơờớợởỡ', 'u' => 'ùúụủũưừứựửữ', 'y' => 'ỳýỵỷỹ', 'd' => 'đ',
            'A' => 'ÀÁẠẢÃÂẦẤẬẨẪĂẰẮẶẲẴ', 'E' => 'ÈÉẸẺẼÊỀẾỆỂỄ', 'I' => 'ÌÍỊỈĨ',
            'O' => 'ÒÓỌỎÕÔỒỐỘỔỖƠỜỚỢỞỠ', 'U' => 'ÙÚỤỦŨƯỪỨỰỬỮ', 'Y' => 'ỲÝỴỶỸ', 'D' => 'Đ',
        ];
        foreach ($map as $ascii => $chars) {
            $text = preg_replace('/[' . $chars . ']/u', $ascii, $text) ?? $text;
        }
        $text = preg_replace('/[^A-Za-z0-9 ]/', ' ', $text) ?? $text;
        $text = trim(preg_replace('/\s+/', ' ', $text) ?? $text);
        return mb_substr($text !== '' ? $text : 'Thanh toan don hang PawHome', 0, 255);
    }

    private static function clientIp(): string
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        return ($ip === '::1' || $ip === '') ? '127.0.0.1' : $ip;
    }

    private static function absoluteUrl(string $path): string
    {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return ($isHttps ? 'https' : 'http') . '://' . $host . url($path);
    }
}
