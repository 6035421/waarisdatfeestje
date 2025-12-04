<?php
class Activity {
    private $id;
    private $title;
    private $description;
    private $date;
    private $time;
    private $location;
    private $type;
    private $status;
    private $organizer_id;
    private $weather_data;
    private $notes;
    private $created_at;
    private $updated_at;

    public function __construct($title, $description, $date, $time, $location, $type, $organizer_id) {
        $this->title = $title;
        $this->description = $description;
        $this->date = $date;
        $this->time = $time;
        $this->location = $location;
        $this->type = $type;
        $this->organizer_id = $organizer_id;
        $this->status = 'planned';
    }

    public function getId() {
        return $this->id;
    }

    public function getTitle() {
        return $this->title;
    }

    public function setTitle($title) {
        $this->title = $title;
    }

    public function getDescription() {
        return $this->description;
    }

    public function setDescription($description) {
        $this->description = $description;
    }

    public function getDate() {
        return $this->date;
    }

    public function setDate($date) {
        $this->date = $date;
    }

    public function getTime() {
        return $this->time;
    }

    public function setTime($time) {
        $this->time = $time;
    }

    public function getLocation() {
        return $this->location;
    }

    public function setLocation($location) {
        $this->location = $location;
    }

    public function getType() {
        return $this->type;
    }

    public function setType($type) {
        $this->type = $type;
    }

    public function getStatus() {
        return $this->status;
    }

    public function setStatus($status) {
        $this->status = $status;
    }

    public function getOrganizerId() {
        return $this->organizer_id;
    }

    public function setWeatherData($weather_data) {
        $this->weather_data = $weather_data;
    }

    public function getWeatherData() {
        return $this->weather_data;
    }

    public function getNotes() {
        return $this->notes;
    }

    public function setNotes($notes) {
        $this->notes = $notes;
    }

    private function setId($id) {
        $this->id = $id;
    }

    private function setCreatedAt($created_at) {
        $this->created_at = $created_at;
    }

    private function setUpdatedAt($updated_at) {
        $this->updated_at = $updated_at;
    }

    public function getFormattedDate() {
        $date = new DateTime($this->date);
        return $date->format('d-m-Y');
    }

    public function getFormattedTime() {
        return substr($this->time, 0, 5);
    }

    public function save() {
        $db = Database::getInstance()->getConnection();
        $isNew = !$this->id;
        
        if ($this->id) {
            $stmt = $db->prepare("UPDATE activities SET title = ?, description = ?, date = ?, time = ?, location = ?, type = ?, status = ?, weather_data = ?, notes = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            $result = $stmt->execute([
                $this->title, 
                $this->description, 
                $this->date, 
                $this->time, 
                $this->location, 
                $this->type, 
                $this->status, 
                json_encode($this->weather_data), 
                $this->notes, 
                $this->id
            ]);
            
            if ($result) {
                Notification::createForActivity($this, 'activity_updated', $_SESSION['user_id'] ?? null);
            }
            
            return $result;
        } else {
            $stmt = $db->prepare("INSERT INTO activities (title, description, date, time, location, type, organizer_id, weather_data, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $result = $stmt->execute([
                $this->title, 
                $this->description, 
                $this->date, 
                $this->time, 
                $this->location, 
                $this->type, 
                $this->organizer_id, 
                json_encode($this->weather_data), 
                $this->notes
            ]);
            if ($result) {
                $this->id = $db->lastInsertId();
                Notification::createForActivity($this, 'activity_created');
            }
            return $result;
        }
    }

    public static function findById($id) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM activities WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($data) {
            $activity = new self($data['title'], $data['description'], $data['date'], $data['time'], $data['location'], $data['type'], $data['organizer_id']);
            $activity->setId($data['id']);
            $activity->setStatus($data['status']);
            $activity->weather_data = json_decode($data['weather_data'], true);
            $activity->setNotes($data['notes']);
            $activity->setCreatedAt($data['created_at']);
            $activity->setUpdatedAt($data['updated_at']);
            return $activity;
        }
        return null;
    }

    public static function getAll() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT * FROM activities ORDER BY date, time");
        $activities = [];
        
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $activity = new self($data['title'], $data['description'], $data['date'], $data['time'], $data['location'], $data['type'], $data['organizer_id']);
            $activity->setId($data['id']);
            $activity->setStatus($data['status']);
            $activity->weather_data = json_decode($data['weather_data'], true);
            $activity->setNotes($data['notes']);
            $activity->setCreatedAt($data['created_at']);
            $activity->setUpdatedAt($data['updated_at']);
            $activities[] = $activity;
        }
        
        return $activities;
    }

    public static function getUpcomingActivities() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT * FROM activities WHERE date >= CURDATE() AND status = 'planned' ORDER BY date, time LIMIT 5");
        $activities = [];
        
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $activity = new self($data['title'], $data['description'], $data['date'], $data['time'], $data['location'], $data['type'], $data['organizer_id']);
            $activity->setId($data['id']);
            $activity->setStatus($data['status']);
            $activity->weather_data = json_decode($data['weather_data'], true);
            $activity->setNotes($data['notes']);
            $activity->setCreatedAt($data['created_at']);
            $activity->setUpdatedAt($data['updated_at']);
            $activities[] = $activity;
        }
        
        return $activities;
    }

    public static function search($query, $type = null, $status = null) {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT * FROM activities WHERE (title LIKE ? OR description LIKE ? OR location LIKE ?)";
        $params = ["%$query%", "%$query%", "%$query%"];
        
        if ($type) {
            $sql .= " AND type = ?";
            $params[] = $type;
        }
        
        if ($status) {
            $sql .= " AND status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY date, time";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $activities = [];
        
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $activity = new self($data['title'], $data['description'], $data['date'], $data['time'], $data['location'], $data['type'], $data['organizer_id']);
            $activity->setId($data['id']);
            $activity->setStatus($data['status']);
            $activity->weather_data = json_decode($data['weather_data'], true);
            $activity->setNotes($data['notes']);
            $activity->setCreatedAt($data['created_at']);
            $activity->setUpdatedAt($data['updated_at']);
            $activities[] = $activity;
        }
        
        return $activities;
    }

    public function delete() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("DELETE FROM activities WHERE id = ?");
        return $stmt->execute([$this->id]);
    }

    public function addParticipant($userId = null, $guestName = null, $guestEmail = null) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO activity_participants (activity_id, user_id, guest_name, guest_email) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$this->id, $userId, $guestName, $guestEmail]);
    }

    public function getParticipants() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT ap.*, u.name as user_name, u.email as user_email FROM activity_participants ap LEFT JOIN users u ON ap.user_id = u.id WHERE ap.activity_id = ?");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrganizer() {
        return User::findById($this->organizer_id);
    }
}
