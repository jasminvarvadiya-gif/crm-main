<?php
declare(strict_types=1);

/**
 * Internal Team Chat Controller (connects Admin, Manager & Member panels)
 * Supports text, emojis, auto-linked URLs, photos, videos, PDFs, documents & drag-and-drop uploads.
 */
final class ChatController
{
    private const MAX_FILE_BYTES = 26214400; // 25 MB

    /** @var array<string, array{type: string, mimes: string[]}> */
    private const ALLOWED_EXTENSIONS = [
        'jpg'  => ['type' => 'image',    'mimes' => ['image/jpeg']],
        'jpeg' => ['type' => 'image',    'mimes' => ['image/jpeg']],
        'png'  => ['type' => 'image',    'mimes' => ['image/png']],
        'gif'  => ['type' => 'image',    'mimes' => ['image/gif']],
        'webp' => ['type' => 'image',    'mimes' => ['image/webp']],
        'mp4'  => ['type' => 'video',    'mimes' => ['video/mp4', 'application/octet-stream']],
        'webm' => ['type' => 'video',    'mimes' => ['video/webm', 'application/octet-stream']],
        'mov'  => ['type' => 'video',    'mimes' => ['video/quicktime', 'video/mp4', 'application/octet-stream']],
        'pdf'  => ['type' => 'pdf',      'mimes' => ['application/pdf']],
        'doc'  => ['type' => 'document', 'mimes' => ['application/msword', 'application/octet-stream']],
        'docx' => ['type' => 'document', 'mimes' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream']],
        'xls'  => ['type' => 'document', 'mimes' => ['application/vnd.ms-excel', 'application/octet-stream']],
        'xlsx' => ['type' => 'document', 'mimes' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream']],
        'ppt'  => ['type' => 'document', 'mimes' => ['application/vnd.ms-powerpoint', 'application/octet-stream']],
        'pptx' => ['type' => 'document', 'mimes' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip', 'application/octet-stream']],
        'txt'  => ['type' => 'document', 'mimes' => ['text/plain']],
        'csv'  => ['type' => 'document', 'mimes' => ['text/csv', 'text/plain', 'application/csv', 'application/vnd.ms-excel']],
        'zip'  => ['type' => 'document', 'mimes' => ['application/zip', 'application/x-zip-compressed', 'application/octet-stream']],
    ];

    public static function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }

    public static function index(): void
    {
        $user = Auth::requireAuth();
        $uid = (int)$user['id'];

        $peerId = Validator::cleanInt($_GET['user'] ?? null);
        $channel = ($peerId && $peerId > 0 && $peerId !== $uid) ? 'direct' : 'team';

        $activePeer = null;
        if ($channel === 'direct') {
            $activePeer = User::find($peerId);
            if (!$activePeer || !(int)$activePeer['is_active']) {
                $channel = 'team';
                $peerId = null;
            } else {
                Chat::markRead($uid, $peerId);
            }
        }

        Blade::render('user.chat.index', [
            'pageTitle'  => 'Team Chat — ' . APP_NAME,
            'activeNav'  => 'chat',
            'user'       => $user,
            'flash'      => Response::consumeFlash(),
            'contacts'   => Chat::contacts($uid),
            'channel'    => $channel,
            'activePeer' => $activePeer,
            'messages'   => Chat::messages($uid, $channel, $peerId, 0),
        ]);
    }

    public static function poll(): void
    {
        $user = Auth::requireAuth();
        $uid = (int)$user['id'];

        $channel = Validator::inEnum($_GET['channel'] ?? 'team', ['team', 'direct'], 'team');
        $peerId  = Validator::cleanInt($_GET['user'] ?? null);
        $afterId = Validator::cleanInt($_GET['after_id'] ?? 0, 0);

        if ($channel === 'direct' && $peerId && $peerId > 0) {
            Chat::markRead($uid, $peerId);
        }

        $msgs = Chat::messages($uid, $channel, $peerId, $afterId);
        $formatted = [];
        foreach ($msgs as $m) {
            $attachment = null;
            if (!empty($m['attachment_path'])) {
                $attachment = [
                    'url'        => route_url('chat/file', ['id' => (int)$m['id']]),
                    'name'       => (string)($m['attachment_name'] ?: 'attachment'),
                    'type'       => (string)($m['attachment_type'] ?: 'document'),
                    'size_label' => self::formatBytes((int)($m['attachment_size'] ?? 0)),
                    'ext'        => strtoupper(pathinfo((string)($m['attachment_name'] ?? ''), PATHINFO_EXTENSION) ?: 'FILE'),
                ];
            }

            $formatted[] = [
                'id'           => (int)$m['id'],
                'sender_id'    => (int)$m['sender_id'],
                'sender_name'  => $m['sender_name'],
                'sender_role'  => role_label($m['sender_role']),
                'avatar_color' => $m['avatar_color'] ?: '#0f4c45',
                'avatar_url'   => user_avatar_url($m),
                'initials'     => strtoupper(substr($m['sender_name'], 0, 2)),
                'message'      => $m['message'],
                'attachment'   => $attachment,
                'is_read'      => (int)($m['is_read'] ?? 0) === 1,
                'is_edited'    => (int)($m['is_edited'] ?? 0) === 1,
                'time'         => date('h:i A', strtotime($m['created_at'])),
                'is_mine'      => (int)$m['sender_id'] === $uid,
            ];
        }

        $readIds = [];
        if ($channel === 'direct' && $peerId && $peerId > 0) {
            $readIds = Chat::readMessageIds($uid, $peerId);
        }
        $sync = Chat::syncChanges($uid, $channel, $peerId);

        Response::json([
            'ok'          => true,
            'messages'    => $formatted,
            'read_ids'    => $readIds,
            'edited'      => $sync['edited'],
            'deleted_ids' => $sync['deleted_ids'],
            'unread'      => Chat::totalUnread($uid),
        ]);
    }

    public static function send(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();
        $uid = (int)$user['id'];

        $channel    = Validator::inEnum($_POST['channel'] ?? 'team', ['team', 'direct'], 'team');
        $receiverId = Validator::cleanInt($_POST['receiver_id'] ?? null);
        $message    = trim((string)($_POST['message'] ?? ''));

        $attachment = null;
        if (!empty($_FILES['attachment']['name']) && (int)($_FILES['attachment']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $attachment = self::handleUpload($_FILES['attachment']);
            } catch (RuntimeException $e) {
                Response::json(['ok' => false, 'error' => $e->getMessage()], 422);
            }
        }

        if ($message === '' && $attachment === null) {
            Response::json(['ok' => false, 'error' => 'Type a message or attach a file.'], 422);
        }
        if (mb_strlen($message) > 2000) {
            Response::json(['ok' => false, 'error' => 'Message must be 2000 characters or fewer.'], 422);
        }

        if ($channel === 'direct') {
            $peer = $receiverId ? User::find($receiverId) : null;
            if (!$peer || !(int)$peer['is_active'] || (int)$peer['id'] === $uid) {
                Response::json(['ok' => false, 'error' => 'Invalid recipient.'], 422);
            }
        } else {
            $receiverId = null;
        }

        $msgId = Chat::send($uid, $channel, $receiverId, $message, $attachment);

        if ($channel === 'direct' && $receiverId) {
            $preview = $message !== ''
                ? mb_substr($message, 0, 90)
                : ('Sent ' . ($attachment['type'] ?? 'file') . ': ' . ($attachment['name'] ?? 'attachment'));
            Notification::create(
                $receiverId,
                'New message from ' . $user['name'],
                $preview,
                route_url('chat', ['user' => $uid])
            );
        }

        Response::json([
            'ok' => true,
            'id' => $msgId,
        ]);
    }

    /**
     * Edit an existing message (sender only). Syncs to both sender & receiver via poll.
     */
    public static function edit(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();
        $uid = (int)$user['id'];

        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        $message = trim((string)($_POST['message'] ?? ''));

        if ($id <= 0 || $message === '' || mb_strlen($message) > 2000) {
            Response::json(['ok' => false, 'error' => 'Message must be between 1 and 2000 characters.'], 422);
        }

        $msg = Chat::findById($id);
        if (!$msg || (int)($msg['is_deleted'] ?? 0) === 1) {
            Response::json(['ok' => false, 'error' => 'Message not found.'], 404);
        }
        if ((int)$msg['sender_id'] !== $uid) {
            Response::json(['ok' => false, 'error' => 'You can only edit your own messages.'], 403);
        }

        Chat::updateMessage($id, $message);
        Response::json(['ok' => true, 'id' => $id, 'message' => $message]);
    }

    /**
     * Delete a message for both sender & receiver (sender or Admin). Also removes any stored file.
     */
    public static function delete(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();
        $uid = (int)$user['id'];

        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        $msg = Chat::findById($id);
        if (!$msg || (int)($msg['is_deleted'] ?? 0) === 1) {
            Response::json(['ok' => false, 'error' => 'Message not found.'], 404);
        }
        if ((int)$msg['sender_id'] !== $uid && !RBAC::isAdmin($user)) {
            Response::json(['ok' => false, 'error' => 'You can only delete your own messages.'], 403);
        }

        // Remove physical attachment file if present
        if (!empty($msg['attachment_path'])) {
            $stored = basename((string)$msg['attachment_path']);
            $full = ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'chat' . DIRECTORY_SEPARATOR . $stored;
            if (is_file($full)) {
                @unlink($full);
            }
        }

        Chat::deleteMessage($id);
        Response::json(['ok' => true, 'id' => $id]);
    }

    /**
     * Authenticated, permission-checked file streaming for chat attachments.
     */
    public static function file(): void
    {
        $user = Auth::requireAuth();
        $uid = (int)$user['id'];
        $id = Validator::cleanInt($_GET['id'] ?? 0, 0);

        $msg = Chat::findById($id);
        if (!$msg || empty($msg['attachment_path'])) {
            http_response_code(404);
            exit('Attachment not found.');
        }

        // Strict room privacy for direct messages
        if (($msg['channel'] ?? '') === 'direct') {
            $isSender   = (int)$msg['sender_id'] === $uid;
            $isReceiver = (int)($msg['receiver_id'] ?? 0) === $uid;
            if (!$isSender && !$isReceiver && !RBAC::isAdmin($user)) {
                http_response_code(403);
                exit('Forbidden.');
            }
        }

        $fileName = basename((string)$msg['attachment_path']);
        $fullPath = ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'chat' . DIRECTORY_SEPARATOR . $fileName;
        if (!is_file($fullPath)) {
            http_response_code(404);
            exit('File missing on disk.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string)($finfo->file($fullPath) ?: 'application/octet-stream');
        $downloadName = preg_replace('/[^a-zA-Z0-9._ -]/', '_', (string)($msg['attachment_name'] ?: $fileName));
        $type = (string)($msg['attachment_type'] ?? 'document');
        $forceDownload = isset($_GET['download']) && $_GET['download'] === '1';
        $disposition = (!$forceDownload && in_array($type, ['image', 'video', 'pdf'], true)) ? 'inline' : 'attachment';

        header('X-Content-Type-Options: nosniff');
        header('Content-Type: ' . $mime);
        header('Content-Disposition: ' . $disposition . '; filename="' . $downloadName . '"');
        header('Content-Length: ' . filesize($fullPath));
        header('Cache-Control: private, max-age=3600');
        readfile($fullPath);
        exit;
    }

    /**
     * Validate and store an uploaded chat attachment safely.
     * @return array{path: string, name: string, type: string, size: int}
     */
    private static function handleUpload(array $file): array
    {
        $err = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($err !== UPLOAD_ERR_OK) {
            throw new RuntimeException('File upload failed (error code ' . $err . ').');
        }

        $size = (int)($file['size'] ?? 0);
        if ($size <= 0 || $size > self::MAX_FILE_BYTES) {
            throw new RuntimeException('File must be smaller than 25 MB.');
        }

        $origName = basename((string)($file['name'] ?? 'file'));
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        if (!isset(self::ALLOWED_EXTENSIONS[$ext])) {
            throw new RuntimeException('Unsupported file type (.' . $ext . '). Allowed: photos, videos, PDF, Office docs, TXT, CSV, ZIP.');
        }

        $rule = self::ALLOWED_EXTENSIONS[$ext];
        $tmpPath = (string)($file['tmp_name'] ?? '');
        if (!is_uploaded_file($tmpPath)) {
            throw new RuntimeException('Invalid upload source.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $detectedMime = (string)($finfo->file($tmpPath) ?: '');
        if ($detectedMime !== '' && !in_array($detectedMime, $rule['mimes'], true)) {
            throw new RuntimeException('File contents do not match the .' . $ext . ' format.');
        }

        $uploadDir = ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'chat';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $safeStored = bin2hex(random_bytes(12)) . '.' . $ext;
        $dest = $uploadDir . DIRECTORY_SEPARATOR . $safeStored;
        if (!move_uploaded_file($tmpPath, $dest)) {
            throw new RuntimeException('Could not save uploaded file.');
        }

        return [
            'path' => 'uploads/chat/' . $safeStored,
            'name' => mb_substr($origName, 0, 200),
            'type' => $rule['type'],
            'size' => $size,
        ];
    }
}
