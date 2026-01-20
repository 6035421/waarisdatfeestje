<?php
class User {
    private $id;
    private $name;
    private $email;
    private $password;
    private $created_at;
    private $updated_at;

    public function __construct($name, $email, $password) {
        $this->name = $name;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }

    public function getId() {
        return $this->id;
    }

    public function getName() {
        return $this->name;
    }

    public function setName($name) {
        $this->name = $name;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    // Slaat de gebruiker op in de database
    public function save() {
        $db = Database::getInstance()->getConnection();
        
        if ($this->id) {
            $stmt = $db->prepare("UPDATE users SET name = ?, email = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            return $stmt->execute([$this->name, $this->email, $this->id]);
        } else {
            $stmt = $db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $result = $stmt->execute([$this->name, $this->email, $this->password]);
            if ($result) {
                $this->id = $db->lastInsertId();
            }
            return $result;
        }
    }

    public static function findById($id) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($data) {
            $user = new self($data['name'], $data['email'], '');
            $user->id = $data['id'];
            $user->password = $data['password'];
            $user->created_at = $data['created_at'];
            $user->updated_at = $data['updated_at'];
            return $user;
        }
        return null;
    }

    public static function findByEmail($email) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($data) {
            $user = new self($data['name'], $data['email'], '');
            $user->id = $data['id'];
            $user->password = $data['password'];
            $user->created_at = $data['created_at'];
            $user->updated_at = $data['updated_at'];
            return $user;
        }
        return null;
    }

    // Verifieer de inloggegevens van een gebruiker
    public static function authenticate($email, $password) {
        $user = self::findByEmail($email);
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return null;
    }

    public static function getAll() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT * FROM users ORDER BY name");
        $users = [];
        
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $user = new self($data['name'], $data['email'], '');
            $user->id = $data['id'];
            $user->password = $data['password'];
            $user->created_at = $data['created_at'];
            $user->updated_at = $data['updated_at'];
            $users[] = $user;
        }
        
        return $users;
    }

    public static function emailExists($email) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }

    public function getActivities() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT a.* FROM activities a WHERE a.organizer_id = ? ORDER BY a.date, a.time");
        $stmt->execute([$this->id]);
        $activities = [];
        
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $activity = new Activity($data['title'], $data['description'], $data['date'], $data['time'], $data['location'], $data['type'], $data['organizer_id']);
            $activity->id = $data['id'];
            $activity->status = $data['status'];
            $activity->weather_data = json_decode($data['weather_data'], true);
            $activity->notes = $data['notes'];
            $activity->created_at = $data['created_at'];
            $activity->updated_at = $data['updated_at'];
            $activities[] = $activity;
        }
        
        return $activities;
    }
}
