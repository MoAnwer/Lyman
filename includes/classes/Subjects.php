<?php

  class Subjects {
    public static array $subjectsNamesArray = [];

    public static function newSubject($data = []) {
      global $db;
      $sql   = $db->prepare("INSERT INTO subjects VALUES (NULL, ?, ?, ?, ?)");
      $stmt  = $sql->execute([$data['name'], $data['stage'], $data['class'], $data['unitsNumber']]);
      if ($stmt) {
        return TRUE;
      }
    }

    public static function getSubjects() {
      global $db;
      $sql = $db->query("SELECT DISTINCT SubjectName FROM subjects");
      $subjects = $sql->fetchAll(PDO::FETCH_ASSOC);
      foreach ($subjects as $value) {
        self::$subjectsNamesArray[] = $value['SubjectName'];
      }
      return $subjects;
    }

    public static function newLesson($data = []) {
      global $db;
      $sql   = $db->prepare("INSERT INTO videos VALUES (NULL, ?, ?, ?, ?, ?, ?, ?)");
      $sql->execute([
        $data['name'],
        $data['video'],
        $data['poster'],
        $data['stage'],
        $data['class'],
        $data['subject'],
        $data['unit']
      ]);
    }

    public static function updateLesson($data = []) {
      global $db;
      $sql   = $db->prepare("UPDATE videos SET VideoName= ?, VideoLink= ?, VideoPoster = ?, VideoStage = ?, VideoClass= ?, VideoSubject= ?, VideoUnit= ? WHERE VideoID = ?");
      $sql->execute([
        $data['name'],
        $data['video'],
        $data['poster'],
        $data['stage'],
        $data['class'],
        $data['subject'],
        $data['unit'],
        $data['id']
      ]);
    }

    public static function updateSubject($data = []) {
      global $db;
      $sql   = $db->prepare("UPDATE subjects SET SubjectName= ?, SubjectStage= ?, SubjectClass = ?, SubjectUnitsNumber = ? WHERE SubjectID = ?");
      $sql->execute([
        $data['name'],
        $data['stage'],
        $data['class'],
        $data['units'],
        $data['id']
      ]);
    }
  
    public static function getLessons($data = []) {
      global $db;
      $stage = $data['stage'];
      $class = $data['class'];
      $subject = $data['subject'];
      $unit = $data['unit'];
      $sql = $db->prepare("SELECT * FROM videos WHERE VideoStage = ? AND VideoClass = ? AND VideoSubject = ? AND VideoUnit = ?");
      $sql->execute([$stage, $class, $subject, $unit]);
      $lessons = $sql->fetchAll(PDO::FETCH_ASSOC);
      return $lessons;
    }


    public static function getLesson() {
      global $db;
      $sql = $db->query("SELECT * FROM videos");
      $lesson = $sql->fetchAll(PDO::FETCH_OBJ);
      return $lesson;
    }


    public static function LessonsCount($data = []) {
      global $db;
      $stage = $data['stage'];
      $class = $data['class'];
      $sql = $db->prepare("SELECT COUNT(*) AS lessons FROM videos WHERE VideoStage = ? AND VideoClass = ?");
      $sql->execute([$stage, $class]);
      $lessons = $sql->fetch(PDO::FETCH_ASSOC)['lessons'];
      return $lessons;
    }

  
    public static function deleteLesson($id, $stage, $videoName) {
      global $db;

      $videoName;


      $sql = $db->prepare("DELETE FROM videos WHERE VideoID = ?");
      $sql->execute([$id]);

      if (file_exists($videoName)) {
        @unlink($videoName);
      }
      
    }

    public static function findLesson(int $id) {
      global $db;

      $sql = $db->prepare("SELECT * FROM videos WHERE VideoID = ?");

      $sql->execute([$id]);
      
      return $sql->fetch(PDO::FETCH_OBJ);
    }

    public static function lastId() {
      global $db;
      return $db->lastInsertId();
    }
  }