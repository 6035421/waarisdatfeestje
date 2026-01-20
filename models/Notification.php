<?php
class Notification {
    private $id;
    private $user_id;
    private $activity_id;
    private $message;
    private $type;
    private $is_read;
    private $created_at;

    public function __construct($user_id, $activity_id, $message, $type) {
        $this->user_id = $user_id;
        $this->activity_id = $activity_id;
        $this->message = $message;
        $this->type = $type;
        $this->is_read = false;
    }

    public function save() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO notifications (user_id, activity_id, message, type) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$this->user_id, $this->activity_id, $this->message, $this->type]);
    }

    public static function createForActivity($activity, $type, $excludeUserId = null) {
        $db = Database::getInstance()->getConnection();
        
        // Verkrijg alle deelnemers van de activiteit
        $stmt = $db->prepare("SELECT user_id, guest_email FROM activity_participants WHERE activity_id = ? AND user_id IS NOT NULL");
        $stmt->execute([$activity->getId()]);
        $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $organizerId = $activity->getOrganizerId();
        
        foreach ($participants as $participant) {
            $userId = $participant['user_id'];
            
            // Negeer als dit de gebruiker is die wij uitzonderen
            if ($excludeUserId && $userId == $excludeUserId) {
                continue;
            }
            
            $message = self::generateMessage($activity, $type, $userId == $organizerId);
            $notification = new self($userId, $activity->getId(), $message, $type);
            $notification->save();
        }
        
        // Stuur ook een melding naar de organisator als hij niet is uitgezondert
        if ($organizerId != $excludeUserId) {
            $message = self::generateMessage($activity, $type, true);
            $notification = new self($organizerId, $activity->getId(), $message, $type);
            $notification->save();
        }
    }

    private static function generateMessage($activity, $type, $isOrganizer) {
        $activityTitle = $activity->getTitle();
        $activityDate = $activity->getFormattedDate();
        $activityTime = $activity->getFormattedTime();
        
        switch ($type) {
            case 'activity_created':
                if ($isOrganizer) {
                    return "Je hebt de activiteit '$activityTitle' aangemaakt voor $activityDate om $activityTime.";
                } else {
                    return "Je bent uitgenodigd voor '$activityTitle' op $activityDate om $activityTime.";
                }
                
            case 'activity_updated':
                if ($isOrganizer) {
                    return "Je hebt de activiteit '$activityTitle' bijgewerkt.";
                } else {
                    return "De activiteit '$activityTitle' is bijgewerkt. Controleer de details.";
                }
                
            case 'activity_cancelled':
                return "De activiteit '$activityTitle' is geannuleerd.";
                
            case 'invitation':
                return "Je bent uitgenodigd voor '$activityTitle' op $activityDate om $activityTime.";
                
            default:
                return "Er is een update voor de activiteit '$activityTitle'.";
        }
    }

    public static function getUserNotifications($userId, $limit = 10) {
        $db = Database::getInstance()->getConnection();
        $limit = (int)$limit; // Moet een integer zijn
        $stmt = $db->query("
            SELECT n.*, a.title as activity_title 
            FROM notifications n 
            LEFT JOIN activities a ON n.activity_id = a.id 
            WHERE n.user_id = $userId 
            ORDER BY n.created_at DESC 
            LIMIT $limit
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getUnreadCount($userId) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = FALSE");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    }

    public static function markAsRead($notificationId, $userId) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE notifications SET is_read = TRUE WHERE id = ? AND user_id = ?");
        return $stmt->execute([$notificationId, $userId]);
    }

    public static function markAllAsRead($userId) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE notifications SET is_read = TRUE WHERE user_id = ?");
        return $stmt->execute([$userId]);
    }

    public static function deleteOldNotifications($days = 30) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("DELETE FROM notifications WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)");
        return $stmt->execute([$days]);
    }
}
