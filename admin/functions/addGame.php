<?php
  include "../../init.php";
  include "../../" . $funcs . "db.php";

  $dots = "../../";

  if (isset($_POST['addGame'])) {
    $gameName = quotemeta($_POST['gameName']);
    $gameDesciption = $_POST['gameDesciption'];
    $class = $_POST['class'];
    $stage = $_POST['stage'];
    $subject = $_POST['subject'];

    $_FILES['gameSwfFile']['name'] = 'lyman_game_' . md5(time() * rand(0, 40)) . '.swf';

    $gameSwfFile = $_FILES['gameSwfFile']['name'];
    
    $gameTargetDir = "../../" . $games;

    Uploader::uploadFile($gameTargetDir, "gameSwfFile");

    $sql = $db->prepare("INSERT INTO games VALUES (NULL, ?, ?, ?, ?, ?,?)");
    $sql->execute([$gameName, $gameDesciption, $class, $stage, $subject, $gameSwfFile]);



    if($sql)  {
      $insertedGameId = $db->lastInsertId();
      header('location: ../../game?gameid=' . $insertedGameId);
    }

  }