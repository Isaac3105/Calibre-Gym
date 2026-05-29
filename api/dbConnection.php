<?php
require_once __DIR__ . '/lesson.php';

function getDatabaseConnection(){
  static $db = null;
  if ($db !== null) {
    return $db;
  }

  $dbPath = __DIR__ . '/../database/gym.sqlite';
  $db = new PDO('sqlite:' . $dbPath);
  $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
  $db->exec('PRAGMA foreign_keys = ON;');
  $db->exec('PRAGMA journal_mode = WAL;');
  $db->exec('PRAGMA busy_timeout = 10000;');
  completePastScheduledLessons($db);
  return $db;
}
?>