<?php

  class User {

    private static string $id;

    public static function saveResource(int $userid, int $resourceId, string $category) {
      
      global $db;

      $sql = $db->prepare("INSERT INTO savedResources VALUES (NULL, ?, ?, ?, current_timestamp())");
      $stmt = $sql->execute([$userid, $resourceId, $category]);

      if ($stmt) {
        
        return true;

      }

    }

    public static function saveCheck(int $resourceId, int $userid) {
       
      global $db;

      $sql = $db->prepare("SELECT * FROM savedResources WHERE ResourceID = ? AND UserID = ?");
      $stmt = $sql->execute([$resourceId, $userid]);
      $data = $sql->fetchAll(PDO::FETCH_ASSOC);

      if(count($data) > 0) {
        return true;
        
      }

    }

  }