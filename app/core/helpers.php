<?php
function load_env(string $file): void
{
    if (!is_file($file)) return;
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        $line = preg_replace('/^\xEF\xBB\xBF/', '', $line) ?? $line; // Notepad BOM
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $trimmed, 2);
        $key = trim($key);
        $value = trim($value);
        // Bỏ dấu ngoặc kép / ngoặc đơn bao ngoài giá trị nếu có
        if (
            strlen($value) >= 2
            && (
                ($value[0] === '"' && $value[strlen($value) - 1] === '"')
                || ($value[0] === "'" && $value[strlen($value) - 1] === "'")
            )
        ) {
            $value = substr($value, 1, -1);
        }
        $_ENV[$key] = $value;
    }
}

function env(string $key, string $default = ''): string
{
    return $_ENV[$key] ?? $default;
}

function config(string $key, mixed $default = null): mixed
{
    $data = $GLOBALS['app_config'] ?? [];
    foreach (explode('.', $key) as $segment) {
        if (!is_array($data) || !array_key_exists($segment, $data)) {
            return $default;
        }
        $data = $data[$segment];
    }
    return $data;
}

function is_cli(): bool
{
    return PHP_SAPI === 'cli';
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function is_ajax(): bool
{
    $requestedWith = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '');
    $accept = strtolower($_SERVER['HTTP_ACCEPT'] ?? '');
    return $requestedWith === 'xmlhttprequest' || str_contains($accept, 'application/json');
}

// Works both at http://localhost/pawhome and at a domain root; safe on CLI
function base_url(): string
{
    if (is_cli()) return '';
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    $base = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    if (str_ends_with($base, '/database')) {
        $base = substr($base, 0, -9);
    } elseif (str_ends_with($base, '/public') && !str_starts_with($requestUri, $base)) {
        $base = substr($base, 0, -7);
    }
    return $base === '/' ? '' : $base;
}

function url(string $path = '/'): string
{
    if (preg_match('#^https?://#i', $path)) return $path;
    $base = base_url();
    $clean = ltrim($path, '/');
    if ($clean === '') {
        return $base === '' ? '/' : $base . '/';
    }
    return $base . '/' . $clean;
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function current_path(): string
{
    if (is_cli()) return '/';
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = rawurldecode(parse_url($uri, PHP_URL_PATH) ?: '/');
    $base = base_url();
    if ($base !== '' && str_starts_with($path, $base)) {
        $path = substr($path, strlen($base));
    }
    $trimmed = trim($path, '/');
    return $trimmed === '' ? '/' : '/' . $trimmed;
}

function is_active(string $path, bool $exact = false): bool
{
    $current = current_path();
    $target = '/' . trim($path, '/');
    if ($target === '/') {
        return $current === '/';
    }
    return $exact ? $current === $target : ($current === $target || str_starts_with($current, $target . '/'));
}

// Escape every value printed in a view
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function format_money(int|float|string $amount): string
{
    return number_format((float) $amount, 0, ',', '.') . '₫';
}

// Lọc HTML an toàn cho nội dung soạn thảo (cẩm nang, hỏi đáp, mô tả sản phẩm...)
function sanitize_html(?string $html): string
{
    if ($html === null || trim($html) === '') return '';

    $allowedTags = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's',
        'ul', 'ol', 'li', 'h2', 'h3', 'h4', 'blockquote',
        'a', 'img', 'table', 'thead', 'tbody', 'tr', 'th', 'td',
        'span', 'code', 'pre',
    ];
    $allowedAttrs = [
        'a'   => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        'th'  => ['colspan', 'rowspan'],
        'td'  => ['colspan', 'rowspan'],
    ];
    $dropTags = ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math'];

    $prev = libxml_use_internal_errors(true);
    $doc = new DOMDocument('1.0', 'UTF-8');
    $doc->loadHTML(
        '<?xml encoding="utf-8" ?><div id="__sanitize_root">' . $html . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NOERROR | LIBXML_NOWARNING
    );
    libxml_clear_errors();
    libxml_use_internal_errors($prev);

    $root = $doc->getElementById('__sanitize_root');
    if (!$root) return e(strip_tags($html));

    $cleanNode = function (DOMNode $node) use (&$cleanNode, $allowedTags, $allowedAttrs, $dropTags): void {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }
        foreach ($children as $child) {
            if ($child->nodeType === XML_COMMENT_NODE) {
                $node->removeChild($child);
                continue;
            }
            if ($child->nodeType !== XML_ELEMENT_NODE) {
                continue;
            }
            $tag = strtolower($child->nodeName);
            if (in_array($tag, $dropTags, true)) {
                $node->removeChild($child);
                continue;
            }
            $cleanNode($child);
            if (!in_array($tag, $allowedTags, true)) {
                // Giữ lại text/node con an toàn, bỏ thẻ không được phép
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }
            /** @var DOMElement $child */
            $allowed = $allowedAttrs[$tag] ?? [];
            $toRemove = [];
            foreach ($child->attributes as $attr) {
                $attrName = strtolower($attr->name);
                if (!in_array($attrName, $allowed, true)) {
                    $toRemove[] = $attr->name;
                    continue;
                }
                if ($attrName === 'href' || $attrName === 'src') {
                    $val = trim($attr->value);
                    $isSafeRelative = str_starts_with($val, '/') && !str_starts_with($val, '//');
                    $isSafeScheme = (bool) preg_match('#^(https?|mailto|tel):#i', $val);
                    if (!$isSafeRelative && !$isSafeScheme) {
                        $toRemove[] = $attr->name;
                    }
                }
            }
            foreach ($toRemove as $name) {
                $child->removeAttribute($name);
            }
            if ($tag === 'a' && $child->getAttribute('target') === '_blank') {
                $child->setAttribute('rel', 'noopener noreferrer');
            }
        }
    };

    $cleanNode($root);
    $output = '';
    foreach ($root->childNodes as $child) {
        $output .= $doc->saveHTML($child);
    }
    return $output;
}

// Chống giả mạo yêu cầu (CSRF)
function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token = null): bool
{
    $sessionToken = $_SESSION['_csrf_token'] ?? '';
    $inputToken = $token ?? ($_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''));
    if ($sessionToken === '' || !is_string($inputToken) || $inputToken === '') {
        return false;
    }
    return hash_equals($sessionToken, $inputToken);
}

// Flash message (kết hợp SweetAlert2 ở layout)
function flash(string $type, string $message): void
{
    $_SESSION['_flashes'][] = [
        'type'    => in_array($type, ['success', 'error', 'warning', 'info'], true) ? $type : 'info',
        'message' => $message,
    ];
}

function get_flashes(): array
{
    $flashes = $_SESSION['_flashes'] ?? [];
    unset($_SESSION['_flashes']);
    return is_array($flashes) ? $flashes : [];
}

// Giữ lại dữ liệu form cũ khi validate lỗi
function set_old(array $data): void
{
    unset($data['_csrf'], $data['password'], $data['password_confirm']);
    $_SESSION['_old'] = $data;
}

function old(string $key, string $default = ''): string
{
    $val = $_SESSION['_old'][$key] ?? $default;
    return is_scalar($val) ? (string) $val : $default;
}

function clear_old(): void
{
    unset($_SESSION['_old']);
}
