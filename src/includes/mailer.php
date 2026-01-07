<?php
/**
 * LogiTrack Enterprise - Mailer Utility
 * This class handles system notifications and email alerts.
 * In a production environment, this would integrate with PHPMailer or a 3rd party API.
 */

class Mailer {
    private static $logFile = __DIR__ . '/../../logs/email_log.txt';
    private static $adminEmail = 'admin@logitrack.pro';

    /**
     * Sends a system alert to the administrator.
     */
    public static function sendAlert($subject, $message) {
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[$timestamp] TO: " . self::$adminEmail . " | SUBJECT: $subject | MESSAGE: $message\n";
        
        // Ensure logs directory exists
        if (!is_dir(__DIR__ . '/../../logs')) {
            mkdir(__DIR__ . '/../../logs', 0777, true);
        }

        // Simulate sending by logging
        file_put_contents(self::$logFile, $logEntry, FILE_APPEND);
        
        // Return true to simulate success
        return true;
    }

    /**
     * Triggers an automated notification in the database as well.
     */
    public static function notify($pdo, $message, $type = 'INFO', $id_user = null) {
        if (!$pdo) return false;
        
        $id_user = $id_user ?? ($_SESSION['user']['id_user'] ?? 1);
        
        $stmt = $pdo->prepare("INSERT INTO notifications (message, type, id_user) VALUES (?, ?, ?)");
        return $stmt->execute([$message, $type, $id_user]);
    }
}
