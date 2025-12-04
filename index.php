<?php
session_start();
require_once 'config/database.php';
require_once 'models/User.php';
require_once 'models/Activity.php';
require_once 'models/Notification.php';

$user = null;
if (isset($_SESSION['user_id'])) {
    $user = User::findById($_SESSION['user_id']);
}

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'login':
        require_once 'views/login.php';
        break;
    case 'register':
        require_once 'views/register.php';
        break;
    case 'activities':
        require_once 'views/activities.php';
        break;
    case 'calendar':
        require_once 'views/calendar.php';
        break;
    case 'create_activity':
        require_once 'views/create_activity.php';
        break;
    case 'activity_details':
        require_once 'views/activity_details.php';
        break;
    case 'edit_activity':
        require_once 'views/edit_activity.php';
        break;
    case 'notifications':
        require_once 'views/notifications.php';
        break;
    case 'logout':
        session_destroy();
        header('Location: index.php?page=login');
        break;
    default:
        require_once 'views/home.php';
        break;
}
?>
