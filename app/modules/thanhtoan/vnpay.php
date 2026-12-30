<?php

/**
 * Đọc biến môi trường từ .env (hỗ trợ cả $_ENV, $_SERVER và getenv).
 */
function vnpay_env(string $key, string $default = ''): string
{
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

    if ($value === false || $value === null || $value === '') {
        return $default;
    }

    return trim((string) $value);
}

/**
 * Lấy toàn bộ cấu hình VNPay từ file .env và kiểm tra thiếu khóa.
 */
function vnpay_config(): array
{
    return [
        'tmn_code'    => vnpay_env('VNPAY_TMN_CODE'),
        'hash_secret' => vnpay_env('VNPAY_HASH_SECRET'),
        'url'         => vnpay_env('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'),
        'return_url'  => vnpay_env('VNPAY_RETURN_URL', 'http://localhost/pawhome/thanh-toan/vnpay-return'),
    ];
}

/**
 * Lấy địa chỉ IP khách hàng (hỗ trợ chạy trên localhost XAMPP).
 */
function vnpay_client_ip(): string
{
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    $ip = trim(explode(',', $ip)[0]);

    return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) ? $ip : '127.0.0.1';
}

/**
 * Tạo đường dẫn thanh toán VNPay Sandbox (chuẩn API 2.1.0, ký HMAC-SHA512).
 *
 * @param string      $txnRef    Mã tham chiếu giao dịch duy nhất (vd: order_code hoặc order_code . '_' . time())
 * @param float|int   $amountVnd Số tiền thanh toán (đơn vị VND, vd: 250000)
 * @param string      $orderInfo Nội dung thanh toán (nên viết không dấu)
 * @param string|null $bankCode  Mã ngân hàng nếu muốn chọn sẵn (vd: 'NCB', 'VNBANK', để null để khách tự chọn)
 * @return string URL chuyển hướng sang cổng VNPay
 */
function vnpay_create_payment_url(
    string $txnRef,
    float|int $amountVnd,
    string $orderInfo,
    ?string $bankCode = null
): string {
    $cfg = vnpay_config();

    if ($cfg['tmn_code'] === '' || $cfg['hash_secret'] === '') {
        throw new RuntimeException('Thiếu VNPAY_TMN_CODE hoặc VNPAY_HASH_SECRET trong file .env');
    }

    if ($amountVnd <= 0) {
        throw new InvalidArgumentException('Số tiền thanh toán phải lớn hơn 0.');
    }

    // Bắt buộc dùng múi giờ Việt Nam để không bị lỗi hết hạn giao dịch trên cổng VNPay
    $tz = new DateTimeZone('Asia/Ho_Chi_Minh');
    $now = new DateTimeImmutable('now', $tz);
    $expire = $now->modify('+30 minutes');

    $inputData = [
        'vnp_Version'    => '2.1.0',
        'vnp_TmnCode'    => $cfg['tmn_code'],
        'vnp_Amount'     => (int) round($amountVnd * 100), // VNPay nhân 100 theo quy định
        'vnp_Command'    => 'pay',
        'vnp_CreateDate' => $now->format('YmdHis'),
        'vnp_CurrCode'   => 'VND',
        'vnp_IpAddr'     => vnpay_client_ip(),
        'vnp_Locale'     => 'vn',
        'vnp_OrderInfo'  => $orderInfo,
        'vnp_OrderType'  => 'other',
        'vnp_ReturnUrl'  => $cfg['return_url'],
        'vnp_TxnRef'     => $txnRef,
        'vnp_ExpireDate' => $expire->format('YmdHis'),
    ];

    if (!empty($bankCode)) {
        $inputData['vnp_BankCode'] = trim($bankCode);
    }

    // Sắp xếp tham số theo thứ tự A-Z trước khi ký
    ksort($inputData);

    $queryParts = [];
    $hashParts = [];
    foreach ($inputData as $key => $value) {
        $encoded = urlencode((string) $key) . '=' . urlencode((string) $value);
        $queryParts[] = $encoded;
        $hashParts[] = $encoded;
    }

    $queryString = implode('&', $queryParts);
    $hashData = implode('&', $hashParts);
    $secureHash = hash_hmac('sha512', $hashData, $cfg['hash_secret']);

    return $cfg['url'] . '?' . $queryString . '&vnp_SecureHash=' . $secureHash;
}

/**
 * Kiểm tra chữ ký bảo mật từ tham số VNPay trả về (dùng cho cả Return URL và IPN).
 *
 * @param array $params Truyền $_GET vào hàm này
 * @return array{valid: bool, success: bool, txn_ref: string, transaction_no: string, amount: float, bank_code: string, response_code: string, message: string}
 */
function vnpay_verify_return(array $params): array
{
    $cfg = vnpay_config();
    $vnpSecureHash = (string) ($params['vnp_SecureHash'] ?? '');

    $inputData = [];
    foreach ($params as $key => $value) {
        if (str_starts_with((string) $key, 'vnp_') && $key !== 'vnp_SecureHash' && $key !== 'vnp_SecureHashType') {
            $inputData[$key] = (string) $value;
        }
    }

    ksort($inputData);

    $hashParts = [];
    foreach ($inputData as $key => $value) {
        $hashParts[] = urlencode((string) $key) . '=' . urlencode($value);
    }

    $expectedHash = hash_hmac('sha512', implode('&', $hashParts), $cfg['hash_secret']);
    $isValidSignature = $vnpSecureHash !== '' && hash_equals($expectedHash, $vnpSecureHash);
    $responseCode = (string) ($params['vnp_ResponseCode'] ?? '');

    return [
        'valid'          => $isValidSignature,
        'success'        => $isValidSignature && $responseCode === '00',
        'txn_ref'        => (string) ($params['vnp_TxnRef'] ?? ''),
        'transaction_no' => (string) ($params['vnp_TransactionNo'] ?? ''),
        'amount'         => isset($params['vnp_Amount']) ? ((float) $params['vnp_Amount'] / 100) : 0.0,
        'bank_code'      => (string) ($params['vnp_BankCode'] ?? ''),
        'response_code'  => $responseCode,
        'message'        => !$isValidSignature
            ? 'Chữ ký VNPay không hợp lệ.'
            : vnpay_response_message($responseCode),
    ];
}

/**
 * Đổi mã phản hồi VNPay sang thông báo tiếng Việt dễ hiểu.
 */
function vnpay_response_message(string $code): string
{
    $messages = [
        '00' => 'Giao dịch thanh toán thành công.',
        '07' => 'Trừ tiền thành công nhưng giao dịch bị nghi ngờ.',
        '09' => 'Thẻ/Tài khoản chưa đăng ký dịch vụ InternetBanking.',
        '10' => 'Xác thực thông tin thẻ/tài khoản không đúng quá 3 lần.',
        '11' => 'Đã hết hạn chờ thanh toán (quá 30 phút).',
        '12' => 'Thẻ/Tài khoản bị khóa.',
        '13' => 'Nhập sai mật khẩu xác thực OTP.',
        '24' => 'Khách hàng đã hủy giao dịch.',
        '51' => 'Tài khoản không đủ số dư để thanh toán.',
        '65' => 'Tài khoản vượt quá hạn mức giao dịch trong ngày.',
        '75' => 'Ngân hàng thanh toán đang bảo trì.',
        '79' => 'Nhập sai mật khẩu thanh toán quá số lần quy định.',
    ];

    return $messages[$code] ?? ('Thanh toán không thành công (mã lỗi: ' . $code . ').');
}
