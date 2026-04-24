<?php
/**
 * api/messages.php
 * Shared AJAX endpoint — used by both customer and mechanic views.
 *
 * Actions (POST):
 *   action=send             → send a message
 *   action=fetch            → poll for messages in a conversation
 *   action=mark_read        → mark messages read
 *   action=conversations    → list all conversations for current user
 *   action=search_mechanics → search mechanics by name (customer only)
 */

if (session_status() === PHP_SESSION_NONE) session_start();

// Auth check — must be customer or mechanic
if (!isset($_SESSION['user_id'], $_SESSION['role']) ||
    !in_array($_SESSION['role'], ['customer', 'mechanic'], true)) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// ── FIXED: VSMS/api/messages.php → VSMS/config/db.php ────────
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

$user_id = (int) $_SESSION['user_id'];
$role    = $_SESSION['role'];

// Resolve profile id
if ($role === 'customer') {
    $s = $conn->prepare("SELECT id FROM customers WHERE user_id = ?");
    $s->execute([$user_id]);
    $profile_id = (int) $s->fetchColumn();
} else {
    $s = $conn->prepare("SELECT id FROM mechanics WHERE user_id = ?");
    $s->execute([$user_id]);
    $profile_id = (int) $s->fetchColumn();
}

if (!$profile_id) {
    echo json_encode(['error' => 'Profile not found']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// ── LIST CONVERSATIONS ────────────────────────────────────────────────────────
if ($action === 'conversations') {
    if ($role === 'customer') {
        $sql = "
            SELECT
                conv.id,
                conv.mechanic_id,
                conv.updated_at,
                m.full_name       AS other_name,
                m.profile_photo   AS other_photo,
                (SELECT body       FROM messages WHERE conversation_id = conv.id ORDER BY created_at DESC LIMIT 1) AS last_msg,
                (SELECT created_at FROM messages WHERE conversation_id = conv.id ORDER BY created_at DESC LIMIT 1) AS last_at,
                (SELECT COUNT(*)   FROM messages WHERE conversation_id = conv.id AND sender_role = 'mechanic' AND is_read = 0) AS unread
            FROM conversations conv
            JOIN mechanics m ON m.id = conv.mechanic_id
            WHERE conv.customer_id = ?
            ORDER BY conv.updated_at DESC
        ";
        $s = $conn->prepare($sql);
        $s->execute([$profile_id]);
    } else {
        $sql = "
            SELECT
                conv.id,
                conv.customer_id,
                conv.updated_at,
                c.full_name       AS other_name,
                c.profile_photo   AS other_photo,
                (SELECT body       FROM messages WHERE conversation_id = conv.id ORDER BY created_at DESC LIMIT 1) AS last_msg,
                (SELECT created_at FROM messages WHERE conversation_id = conv.id ORDER BY created_at DESC LIMIT 1) AS last_at,
                (SELECT COUNT(*)   FROM messages WHERE conversation_id = conv.id AND sender_role = 'customer' AND is_read = 0) AS unread
            FROM conversations conv
            JOIN customers c ON c.id = conv.customer_id
            WHERE conv.mechanic_id = ?
            ORDER BY conv.updated_at DESC
        ";
        $s = $conn->prepare($sql);
        $s->execute([$profile_id]);
    }

    echo json_encode(['conversations' => $s->fetchAll(PDO::FETCH_ASSOC)]);
    exit;
}

// ── SEARCH MECHANICS (customer only) ─────────────────────────────────────────
if ($action === 'search_mechanics') {
    if ($role !== 'customer') {
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    $q = trim($_POST['q'] ?? '');
    if ($q === '') {
        echo json_encode(['mechanics' => []]);
        exit;
    }

    $like = '%' . $q . '%';
    $s = $conn->prepare("
        SELECT
            m.id,
            m.full_name,
            m.profile_photo,
            m.specialization
        FROM mechanics m
        WHERE m.full_name LIKE ?
        ORDER BY m.full_name ASC
        LIMIT 10
    ");
    $s->execute([$like]);
    echo json_encode(['mechanics' => $s->fetchAll(PDO::FETCH_ASSOC)]);
    exit;
}

// ── SEND MESSAGE ──────────────────────────────────────────────────────────────
if ($action === 'send') {
    $conv_id    = (int) ($_POST['conversation_id'] ?? 0);
    $body       = trim($_POST['body'] ?? '');
    $booking_id = !empty($_POST['booking_id']) ? (int) $_POST['booking_id'] : null;

    if (!$body) { echo json_encode(['error' => 'Empty message']); exit; }

    // If no conv_id, look up or create
    if (!$conv_id) {
        if ($role === 'customer') {
            $mech_id = (int) ($_POST['mechanic_id'] ?? 0);
            $cust_id = $profile_id;
        } else {
            $cust_id = (int) ($_POST['customer_id'] ?? 0);
            $mech_id = $profile_id;
        }
        if (!$cust_id || !$mech_id) { echo json_encode(['error' => 'Missing IDs']); exit; }

        $s = $conn->prepare("SELECT id FROM conversations WHERE customer_id=? AND mechanic_id=?");
        $s->execute([$cust_id, $mech_id]);
        $conv_id = (int) $s->fetchColumn();

        if (!$conv_id) {
            $ins = $conn->prepare("INSERT INTO conversations (customer_id, mechanic_id, booking_id) VALUES (?,?,?)");
            $ins->execute([$cust_id, $mech_id, $booking_id]);
            $conv_id = (int) $conn->lastInsertId();
        }
    }

    // Verify access
    if ($role === 'customer') {
        $chk = $conn->prepare("SELECT id FROM conversations WHERE id=? AND customer_id=?");
        $chk->execute([$conv_id, $profile_id]);
    } else {
        $chk = $conn->prepare("SELECT id FROM conversations WHERE id=? AND mechanic_id=?");
        $chk->execute([$conv_id, $profile_id]);
    }
    if (!$chk->fetchColumn()) { echo json_encode(['error' => 'Access denied']); exit; }

    $ins = $conn->prepare("INSERT INTO messages (conversation_id, sender_id, sender_role, body) VALUES (?,?,?,?)");
    $ins->execute([$conv_id, $user_id, $role, $body]);
    $msg_id = $conn->lastInsertId();

    // Bump conversation updated_at
    $conn->prepare("UPDATE conversations SET updated_at=NOW() WHERE id=?")->execute([$conv_id]);

    // Create notification for the other party
    if ($role === 'customer') {
        $q = $conn->prepare("SELECT user_id FROM mechanics m JOIN conversations c ON c.mechanic_id=m.id WHERE c.id=?");
        $q->execute([$conv_id]);
        $notif_user = (int) $q->fetchColumn();
    } else {
        $q = $conn->prepare("SELECT user_id FROM customers cu JOIN conversations c ON c.customer_id=cu.id WHERE c.id=?");
        $q->execute([$conv_id]);
        $notif_user = (int) $q->fetchColumn();
    }
    if ($notif_user) {
        $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?,?,'general')")
             ->execute([$notif_user, 'You have a new message.']);
    }

    echo json_encode([
        'success'         => true,
        'message_id'      => $msg_id,
        'conversation_id' => $conv_id
    ]);
    exit;
}

// ── FETCH MESSAGES ────────────────────────────────────────────────────────────
if ($action === 'fetch') {
    $conv_id  = (int) ($_GET['conversation_id'] ?? 0);
    $since_id = (int) ($_GET['since_id']        ?? 0);

    if (!$conv_id) { echo json_encode(['messages' => []]); exit; }

    // Verify access
    if ($role === 'customer') {
        $chk = $conn->prepare("SELECT id FROM conversations WHERE id=? AND customer_id=?");
        $chk->execute([$conv_id, $profile_id]);
    } else {
        $chk = $conn->prepare("SELECT id FROM conversations WHERE id=? AND mechanic_id=?");
        $chk->execute([$conv_id, $profile_id]);
    }
    if (!$chk->fetchColumn()) { echo json_encode(['messages' => []]); exit; }

    $s = $conn->prepare("
        SELECT id, sender_id, sender_role, body, is_read,
               DATE_FORMAT(created_at, '%h:%i %p') AS time_fmt,
               created_at
        FROM messages
        WHERE conversation_id = ? AND id > ?
        ORDER BY created_at ASC
        LIMIT 100
    ");
    $s->execute([$conv_id, $since_id]);
    $msgs = $s->fetchAll(PDO::FETCH_ASSOC);

    // Mark as read
    $opp_role = $role === 'customer' ? 'mechanic' : 'customer';
    $conn->prepare("UPDATE messages SET is_read=1 WHERE conversation_id=? AND sender_role=? AND is_read=0")
         ->execute([$conv_id, $opp_role]);

    echo json_encode(['messages' => $msgs, 'user_id' => $user_id]);
    exit;
}

// ── MARK ALL READ ─────────────────────────────────────────────────────────────
if ($action === 'mark_read') {
    $conv_id  = (int) ($_POST['conversation_id'] ?? 0);
    $opp_role = $role === 'customer' ? 'mechanic' : 'customer';
    $conn->prepare("UPDATE messages SET is_read=1 WHERE conversation_id=? AND sender_role=? AND is_read=0")
         ->execute([$conv_id, $opp_role]);
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['error' => 'Unknown action']);