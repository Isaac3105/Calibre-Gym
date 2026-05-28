<?php
require_once __DIR__ . '/lesson.php';

function getDatabaseConnection(){
  $dbPath = __DIR__ . '/../database/gym.sqlite';
  $db = new PDO('sqlite:' . $dbPath);
  $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
  $db->exec('PRAGMA foreign_keys = ON;');
  completePastScheduledLessons($db);
  return $db;
}
?>