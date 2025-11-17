<?php
header('Content-Type: application/json');

session_start();

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../lib/GeminiClient.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !isset($input['message'])) {
    echo json_encode(['error' => 'رسالة غير صالحة']);
    exit;
}

$userMessage = trim($input['message']);
$conversationId = $input['conversation_id'] ?? session_id();

$pdo = get_db_connection();

$ticketId = $input['ticket_id'] ?? null;
if ($ticketId === null) {
    $ticketId = create_ticket($pdo, $conversationId, $userMessage);
}

log_message($pdo, $ticketId, 'client', $userMessage);

$history = fetch_recent_messages($pdo, $ticketId);
$promptMessages = build_prompt($history, $userMessage);

$gemini = new GeminiClient(GEMINI_API_KEY, GEMINI_MODEL);
try {
    $botReply = $gemini->generateResponse($promptMessages);
} catch (Throwable $e) {
    $botReply = 'أواجه صعوبة تقنية في الوصول لنظام الذكاء الاصطناعي الآن، سأعيد المحاولة لاحقًا أو أحيل محادثتك لوكيل بشري.';
}

log_message($pdo, $ticketId, 'bot', $botReply);

$classification = classify_department($userMessage);

$response = [
    'conversation_id' => $conversationId,
    'ticket_id' => $ticketId,
    'reply' => $botReply,
    'department' => $classification,
];

echo json_encode($response);

function create_ticket(PDO $pdo, string $conversationId, string $message): int
{
    $stmt = $pdo->prepare('INSERT INTO tickets (conversation_ref, subject, status, priority, created_at, updated_at) VALUES (:ref, :subject, :status, :priority, NOW(), NOW())');
    $stmt->execute([
        ':ref' => $conversationId,
        ':subject' => mb_substr($message, 0, 120),
        ':status' => 'open',
        ':priority' => 'medium',
    ]);

    return (int) $pdo->lastInsertId();
}

function log_message(PDO $pdo, int $ticketId, string $senderType, string $message): void
{
    $stmt = $pdo->prepare('INSERT INTO messages (ticket_id, sender_type, message_text, created_at) VALUES (:ticket_id, :sender_type, :message_text, NOW())');
    $stmt->execute([
        ':ticket_id' => $ticketId,
        ':sender_type' => $senderType,
        ':message_text' => $message,
    ]);
}

function fetch_recent_messages(PDO $pdo, int $ticketId): array
{
    $stmt = $pdo->prepare('SELECT sender_type, message_text FROM messages WHERE ticket_id = :ticket_id ORDER BY id DESC LIMIT 10');
    $stmt->execute([':ticket_id' => $ticketId]);
    return array_reverse($stmt->fetchAll());
}

function build_prompt(array $history, string $latestMessage): array
{
    $messages = [[
        'role' => 'user',
        'content' => 'أنت مساعد دعم فني لشركة استضافة عربية. تحدث بود، اطلب الاسم إن لم يكن معلومًا، وقدم خطوات واضحة دون إطالة. إذا احتجت لوكيل بشري فأخبر العميل بلطف.'
    ]];

    foreach ($history as $item) {
        $role = $item['sender_type'] === 'client' ? 'user' : 'model';
        $messages[] = [
            'role' => $role,
            'content' => $item['message_text'],
        ];
    }

    $messages[] = [
        'role' => 'user',
        'content' => $latestMessage,
    ];

    return $messages;
}

function classify_department(string $message): string
{
    $keywords = [
        'tech_support' => ['سيرفر', 'DNS', 'ssl', 'hosting', 'تعطّل', 'موقع'],
        'sales' => ['سعر', 'باقة', 'عرض', 'خصم'],
        'billing' => ['فاتورة', 'invoice', 'رصيد'],
        'payments' => ['دفع', 'بطاقة', 'تحويل', 'paypal'],
    ];

    foreach ($keywords as $department => $terms) {
        foreach ($terms as $term) {
            if (stripos($message, $term) !== false) {
                return $department;
            }
        }
    }

    return 'general';
}
