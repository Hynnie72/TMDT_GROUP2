<?php
// Thư viện dùng chung cho CLI (import.php) và Web (install.php)

const PAWHOME_SQL_MODULE_ORDER = [
    'taikhoan',  // TV3: users, addresses, pets
    'sanpham',   // TV2: categories, products, variants, promotions...
    'thanhtoan', // TV4: carts, orders, order_items, coupons, payments...
    'donhang',   // TV5: inventory, stock_receipts, order_logs, shipments...
    'sauban',    // TV6: returns, reviews, articles, faqs, restock_alerts...
    'dinhky',    // TV7: subscriptions, points, referrals, contacts...
    'nentang',   // TV1: settings, banners, policy pages...
];

function pawhome_sql_split(string $sql): array
{
    $sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql) ?? $sql;
    $statements = [];
    $buffer = '';
    $len = strlen($sql);
    $inSingle = false;
    $inDouble = false;
    $inBacktick = false;
    $inLineComment = false;
    $inBlockComment = false;

    for ($i = 0; $i < $len; $i++) {
        $ch = $sql[$i];
        $next = $i + 1 < $len ? $sql[$i + 1] : '';

        if ($inLineComment) {
            if ($ch === "\n") {
                $inLineComment = false;
                $buffer .= $ch;
            }
            continue;
        }
        if ($inBlockComment) {
            if ($ch === '*' && $next === '/') {
                $inBlockComment = false;
                $i++;
            }
            continue;
        }
        if (!$inSingle && !$inDouble && !$inBacktick) {
            if ($ch === '-' && $next === '-' && ($i + 2 >= $len || ctype_space($sql[$i + 2]))) {
                $inLineComment = true;
                $i++;
                continue;
            }
            if ($ch === '#') {
                $inLineComment = true;
                continue;
            }
            if ($ch === '/' && $next === '*') {
                $inBlockComment = true;
                $i++;
                continue;
            }
        }

        if ($ch === "'" && !$inDouble && !$inBacktick) {
            $bs = 0;
            for ($k = $i - 1; $k >= 0 && $sql[$k] === '\\'; $k--) $bs++;
            if ($bs % 2 === 0) $inSingle = !$inSingle;
        } elseif ($ch === '"' && !$inSingle && !$inBacktick) {
            $bs = 0;
            for ($k = $i - 1; $k >= 0 && $sql[$k] === '\\'; $k--) $bs++;
            if ($bs % 2 === 0) $inDouble = !$inDouble;
        } elseif ($ch === '`' && !$inSingle && !$inDouble) {
            $inBacktick = !$inBacktick;
        }

        if ($ch === ';' && !$inSingle && !$inDouble && !$inBacktick) {
            $stmt = trim($buffer);
            if ($stmt !== '') {
                $statements[] = $stmt;
            }
            $buffer = '';
            continue;
        }
        $buffer .= $ch;
    }

    $tail = trim($buffer);
    if ($tail !== '') {
        $statements[] = $tail;
    }
    return $statements;
}

function pawhome_sql_exec(PDO $pdo, string $stmt): void
{
    if (preg_match('/^\s*(SELECT|SHOW|DESCRIBE|DESC|EXPLAIN)\b/i', $stmt) === 1) {
        $q = $pdo->query($stmt);
        if ($q !== false) {
            $q->fetchAll();
            $q->closeCursor();
        }
        return;
    }
    $pdo->exec($stmt);
}

function pawhome_run_sql_import(bool $fresh = false, bool $withSeed = true): array
{
    $logs = [];
    $errors = [];
    $tablesAfter = [];

    try {
        // Đảm bảo database tồn tại trước khi kết nối vào DB_NAME
        $host = env('DB_HOST', '127.0.0.1');
        $port = env('DB_PORT', '3306');
        $dbName = env('DB_NAME', 'pawhome');
        $user = env('DB_USER', 'root');
        $pass = env('DB_PASS');

        $serverPdo = new PDO(
            sprintf('mysql:host=%s;port=%s;charset=utf8mb4', $host, $port),
            $user,
            $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $safeDb = '`' . str_replace('`', '``', $dbName) . '`';
        $serverPdo->exec("CREATE DATABASE IF NOT EXISTS {$safeDb} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $logs[] = ['level' => 'info', 'text' => "Đã sẵn sàng cơ sở dữ liệu {$dbName} (utf8mb4_unicode_ci)."];

        $pdo = Database::get();
        $pdo->exec('SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci');

        if ($fresh) {
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
            $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
            foreach ($tables as $table) {
                $safeTable = '`' . str_replace('`', '``', (string) $table) . '`';
                $pdo->exec("DROP TABLE IF EXISTS {$safeTable}");
            }
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
            $logs[] = ['level' => 'warn', 'text' => 'Đã xóa toàn bộ bảng cũ (' . count($tables) . ' bảng) do bật chế độ --fresh.'];
        }

        // Thu thập thêm module lạ (nếu nhóm tạo thêm) để không bị bỏ sót
        $orderedModules = PAWHOME_SQL_MODULE_ORDER;
        foreach (glob(ROOT . '/app/modules/*', GLOB_ONLYDIR) ?: [] as $dir) {
            $mod = basename($dir);
            if (!in_array($mod, $orderedModules, true)) {
                $orderedModules[] = $mod;
            }
        }

        $schemaCount = 0;
        $seedCount = 0;

        // Lượt 1: Tạo bảng (database.sql) với kiểm tra khóa ngoại BẬT để phát hiện ngay nếu thiếu bảng cha
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
        foreach ($orderedModules as $mod) {
            $file = ROOT . "/app/modules/{$mod}/database.sql";
            if (!is_file($file)) {
                $logs[] = ['level' => 'skip', 'text' => "[{$mod}] Chưa có database.sql (bỏ qua)."];
                continue;
            }
            $content = file_get_contents($file);
            if ($content === false || trim($content) === '') {
                $logs[] = ['level' => 'skip', 'text' => "[{$mod}] File database.sql đang trống (bỏ qua)."];
                continue;
            }
            $statements = pawhome_sql_split($content);
            if (!$statements) {
                $logs[] = ['level' => 'skip', 'text' => "[{$mod}] File database.sql không có lệnh SQL thực thi (bỏ qua)."];
                continue;
            }
            $fileErrors = 0;
            foreach ($statements as $idx => $stmt) {
                try {
                    pawhome_sql_exec($pdo, $stmt);
                } catch (PDOException $ex) {
                    $fileErrors++;
                    $errors[] = "[{$mod}/database.sql – lệnh #" . ($idx + 1) . '] ' . $ex->getMessage();
                    $logs[] = ['level' => 'error', 'text' => "[{$mod}/database.sql] Lỗi ở lệnh #" . ($idx + 1) . ': ' . $ex->getMessage()];
                }
            }
            $schemaCount++;
            if ($fileErrors === 0) {
                $logs[] = ['level' => 'ok', 'text' => "[{$mod}] Đã chạy database.sql (" . count($statements) . ' lệnh).'];
            } else {
                $logs[] = ['level' => 'error', 'text' => "[{$mod}] database.sql có {$fileErrors}/" . count($statements) . ' lệnh bị lỗi.'];
            }
        }

        // Lượt 2: Dữ liệu mẫu (seed.sql)
        if ($withSeed) {
            foreach ($orderedModules as $mod) {
                $file = ROOT . "/app/modules/{$mod}/seed.sql";
                if (!is_file($file)) continue;
                $content = file_get_contents($file);
                if ($content === false || trim($content) === '') continue;
                $statements = pawhome_sql_split($content);
                if (!$statements) continue;

                $fileErrors = 0;
                foreach ($statements as $idx => $stmt) {
                    try {
                        pawhome_sql_exec($pdo, $stmt);
                    } catch (PDOException $ex) {
                        $fileErrors++;
                        $errors[] = "[{$mod}/seed.sql – lệnh #" . ($idx + 1) . '] ' . $ex->getMessage();
                        $logs[] = ['level' => 'error', 'text' => "[{$mod}/seed.sql] Lỗi ở lệnh #" . ($idx + 1) . ': ' . $ex->getMessage()];
                    }
                }
                $seedCount++;
                if ($fileErrors === 0) {
                    $logs[] = ['level' => 'ok', 'text' => "[{$mod}] Đã chạy seed.sql (" . count($statements) . ' lệnh).'];
                } else {
                    $logs[] = ['level' => 'error', 'text' => "[{$mod}] seed.sql có {$fileErrors}/" . count($statements) . ' lệnh bị lỗi.'];
                }
            }
        }

        $tablesAfter = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        $logs[] = ['level' => 'info', 'text' => "Tổng số bảng hiện có trong {$dbName}: " . count($tablesAfter) . ' bảng' . ($tablesAfter ? ' (' . implode(', ', $tablesAfter) . ').' : '.')];

        if ($schemaCount === 0 && $seedCount === 0) {
            $logs[] = ['level' => 'info', 'text' => 'Chưa có file database.sql hoặc seed.sql nào có nội dung trong app/modules/*/ (chờ cả nhóm nộp thiết kế bảng).'];
        }
    } catch (Throwable $ex) {
        $errors[] = $ex->getMessage();
        $logs[] = ['level' => 'error', 'text' => 'Lỗi kết nối hoặc thực thi: ' . $ex->getMessage()];
    }

    return [
        'ok'     => empty($errors),
        'logs'   => $logs,
        'errors' => $errors,
        'tables' => $tablesAfter,
    ];
}
