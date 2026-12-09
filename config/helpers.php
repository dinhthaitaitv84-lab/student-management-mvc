<?php
// Các hàm dùng chung cho Controller và View (PHP thuần, không dùng framework).
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}
function require_post(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        http_response_code(405);
        exit('Phương thức không được hỗ trợ.');
    }
}
function verify_csrf(): void {
    $submitted = $_POST['csrf_token'] ?? '';
    if (!is_string($submitted) || !hash_equals(csrf_token(), $submitted)) {
        http_response_code(403);
        exit('Yêu cầu không hợp lệ (CSRF). Vui lòng tải lại trang và thử lại.');
    }
}
function require_admin(): void {
    if (($_SESSION['user']['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('403 - Bạn không có quyền thực hiện thao tác này.');
    }
}
function flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function take_flash(): ?array {
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}
function redirect_to(string $action, array $params = []): void {
    $query = http_build_query(array_merge(['action' => $action], $params));
    header('Location: index.php?' . $query, true, 303);
    exit;
}

function text_length(string $value): int {
    return preg_match_all('/./us', $value) ?: 0;
}
