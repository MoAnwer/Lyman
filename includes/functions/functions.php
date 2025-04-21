<?php

  /*
  * Get Latest Items v1.0
  * @return array
  */

  function getLatest(string $field, string $table, string $order, int $limit = 5) : array {
    global $db;
    $stmt = $db->query("SELECT $field FROM $table ORDER BY $order DESC LIMIT $limit");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  /*
  * Get Latest Where Items v1.0
  * @return array
  */

  function getLatestWhere(string $field, string $table, string $order, $options = [])  : array {
    global $db;
    $where = $options['where'] ?? 1;
    $limit = $options['limit'] ?? 5;
    $stmt = $db->query("SELECT $field FROM $table WHERE $where ORDER BY $order DESC LIMIT $limit");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  /*
  * Count Items Items v1.0
  */

  function countItems(string $item, string $table)  {
    global $db;
    $stmt = $db->prepare("SELECT COUNT($item) FROM $table");
    $stmt->execute();
    return $stmt->fetchColumn();
  }

  /*
  * Check Items v1.0
  * @return int
  */

  function checkItem(string $select, string $from, $value) : int {
    global $db;
    $stmt  = $db->prepare("SELECT $select FROM $from WHERE $select  = ?");
    $stmt->execute([$value]);
    return $stmt->rowCount();
  }

  /**
   * generateToken v1
   * @retrun string
   */

  function generateToken() : string {
    if(!isset($_SESSION["csrf_token"])) {
      $token = password_hash('mohamed_anwer_csrf_token', PASSWORD_DEFAULT);
      $_SESSION["csrf_token"] = $token;
    } else {
      $token = $_SESSION["csrf_token"];
    }
    return $token;
  }

  /**
   * error function v1
   * @param $error error type
   * @param $message error message
   */

   function errorMsg($error = '', $message = null) : string {
      $errors = [
        'invalidLogin' => 'Invalid Login Way !!',
      ];

      if(!isset($message)) {
        return "<i class='fas fa-xmark-circle'></i><p>".$errors[$error]."</p>";
      } else {
        return "<i class='fas fa-xmark-circle'></i><p>".$message."</p>";
      }

   }

   /**
    * filter the value by its type
    * @param int|string value
    * @param string type
    */

   function filter(int|string $value,  string $type) : int|string {
      if(isset($value) && !empty($value)) {
        switch ($type) {
          case 'int' :
            $value = (int) filter_var($value, FILTER_VALIDATE_INT);
            break;
          case 'string' :
            $value = filter_var($value, FILTER_SANITIZE_SPECIAL_CHARS);
            break;
          default:
            $value;
            break;
        }
        return $value;
      } else {
        return false;
      }
    }

  /**
   * Set HTTP header
   * @param int status
   */
   function abort(int $status) {
    header("HTTP/1.1 $status");
    exit();
   }


   /**
    * get users comments and feedbacks
    */

   function getComments() : array {
    global $db;
    $sql = "SELECT 
              u.UserName as UserName,
              c.UserJop,
              c.Comment,
              c.CommentStars,
              c.CommentActivate
            FROM
              comments c
            INNER JOIN
              users u
            ON 
              u.UserID = c.UserID
            WHERE c.CommentActivate = 1
            ORDER BY c.CommentID DESC
            LIMIT 3
            ";
    $stmt = $db->query($sql);
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $comments;
  }

  /**
   * generateJsonD function v1.0
   * generate json-d object
   * @param array data
   * @return string
   */
  function generateJsonD(array $data) : string {
    
    return json_encode($data) . "\n";

  }

  function monthName($date) {
    $newData = explode("-", $date);
    $months = [
      "01" => " يناير ",
      "02" => " فبراير ",
      "03" => " مارس ",
      "04" => " ابريل ",
      "05" => " مايو ",
      "06" => " يونيو ",
      "07" => " يوليو ",
      "08" => " أغسطس ",
      "09" => " سبتمبر ",
      "10" => " أكتوبر ",
      "11" => " نوفمبر ",
      "12" => " ديسمبر ",
    ];
    $date = $newData[2] . $months[$newData[1]] . $newData[0];
    return $date;
  }