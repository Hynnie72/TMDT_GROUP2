<?php
/**
 * TV6 — gửi email giao dịch qua Brevo (TV3: xác minh email, quên mật khẩu;
 * TV5/TV6: thông báo nghiệp vụ). Giữ nguyên chữ ký và bool contract.
 * true = Brevo đã chấp nhận request (HTTP 201 + messageId), không phải xác nhận
 * thư đã vào Inbox. false = cấu hình, dữ liệu, mạng hoặc API không thành công.
 * Không tự thử lại sau khi request đã được gửi: có thể gửi trùng thư.
 */
function send_mail(string $to, string $subject, string $html): bool
{
    return pawhome_brevo_deliver($to, $subject, $html);
}

/**
 * Helper nội bộ; tham số transport chỉ dùng để kiểm thử offline.
 * Không cho phép URL do request/khách hàng cung cấp.
 */
function pawhome_brevo_deliver(
    string $to,
    string $subject,
    string $html,
    ?callable $transport = null
): bool {
    $apiKey = trim(env('BREVO_API_KEY'));
    $from = trim(env('MAIL_FROM'));
    $fromName = trim(env('MAIL_FROM_NAME', 'PawHome'));
    $to = trim($to);
    $subject = trim($subject);

    if ($apiKey === '' || $from === '' || preg_match('/[\x00-\x1f\x7f]/', $apiKey)) {
        error_log('[TV6 Brevo] missing_or_invalid_config');
        return false;
    }
    if (!filter_var($from, FILTER_VALIDATE_EMAIL)
        || !filter_var($to, FILTER_VALIDATE_EMAIL)
        || $subject === '' || preg_match('/[\r\n]/', $subject)
        || trim($html) === '') {
        error_log('[TV6 Brevo] invalid_email_input');
        return false;
    }

    try {
        $payload = json_encode([
            'sender' => ['name' => $fromName !== '' ? $fromName : 'PawHome', 'email' => $from],
            'to' => [['email' => $to]],
            'subject' => $subject,
            'htmlContent' => $html,
        ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'api-key: ' . $apiKey,
        ];
        $transport ??= 'pawhome_brevo_transport';
        [$code, $body] = $transport($headers, $payload);
        if (pawhome_brevo_accepted((int) $code, $body)) {
            return true;
        }
        // Không log payload, HTML, email, token, API key, raw response.
        error_log('[TV6 Brevo] not_accepted http=' . (int) $code);
    } catch (Throwable $e) {
        error_log('[TV6 Brevo] request_failed');
    }
    return false;
}

function pawhome_brevo_accepted(int $httpCode, mixed $body): bool
{
    if ($httpCode !== 201 || !is_string($body)) {
        return false;
    }
    $data = json_decode($body, true);
    return is_array($data)
        && isset($data['messageId'])
        && is_string($data['messageId'])
        && trim($data['messageId']) !== '';
}

function pawhome_brevo_transport_name(): string
{
    return function_exists('curl_init') && function_exists('curl_exec')
        && function_exists('curl_setopt_array') && function_exists('curl_getinfo')
        ? 'curl' : 'stream';
}

/** @return array{0:int,1:string|false} */
function pawhome_brevo_transport(array $headers, string $payload): array
{
    $url = 'https://api.brevo.com/v3/smtp/email';
    if (pawhome_brevo_transport_name() === 'curl') {
        $ch = curl_init($url);
        if ($ch !== false) {
            try {
                $configured = curl_setopt_array($ch, [
                    CURLOPT_POST => true,
                    CURLOPT_HTTPHEADER => $headers,
                    CURLOPT_POSTFIELDS => $payload,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_CONNECTTIMEOUT => 8,
                    CURLOPT_TIMEOUT => 20,
                    CURLOPT_FOLLOWLOCATION => false,
                    CURLOPT_SSL_VERIFYPEER => true,
                    CURLOPT_SSL_VERIFYHOST => 2,
                ]);
                if (!$configured) {
                    return [0, false];
                }
                $body = curl_exec($ch);
                $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                // Nếu curl_exec lỗi/timeout, không POST lại qua stream.
                return [$code, is_string($body) ? $body : false];
            } finally {
                curl_close($ch);
            }
        }
        // curl_init thất bại: chưa gửi request. Có thể dùng stream.
    }
    if (!ini_get('allow_url_fopen') || !in_array('https', stream_get_wrappers(), true)) {
        error_log('[TV6 Brevo] https_transport_unavailable');
        return [0, false];
    }
    $ctx = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => implode("\r\n", $headers) . "\r\n",
            'content' => $payload,
            'timeout' => 20,
            'ignore_errors' => true,
            'follow_location' => 0,
            'max_redirects' => 0,
        ],
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
            'allow_self_signed' => false,
        ],
    ]);
    // Cảnh báo PHP có thể chứa thông tin nhạy cảm; chỉ ghi mã HTTP tổng quát.
    $body = @file_get_contents($url, false, $ctx);
    $code = 0;
    foreach ($http_response_header ?? [] as $header) {
        if (preg_match('/^HTTP\/\S+\s+(\d{3})\b/i', $header, $matches)) {
            $code = (int) $matches[1];
        }
    }
    return [$code, $body];
}

// TV5 gọi ở Tuần 3; chưa triển khai nội dung/thời điểm gửi thông báo đơn hàng.
function notify_order_status(int $orderId, string $status): bool
{
    error_log("[notify_order_status] order=$orderId | status=$status");
    return true;
}
