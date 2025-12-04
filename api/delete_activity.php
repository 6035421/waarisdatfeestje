<?php
session_start();
require_once '../config/database.php';
require_once '../models/Activity.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php?page=login');
    exit;
}

$activityId = $_GET['id'] ?? 0;
$activity = Activity::findById($activityId);

if ($activity && $activity->getOrganizerId() == $_SESSION['user_id']) {
    $activity->delete();
}

header('Location: ../index.php?page=activities');
?>
