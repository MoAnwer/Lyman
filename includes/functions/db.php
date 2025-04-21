<?php
  $dns = "mysql:host=localhost;dbname=EducationalLyman";
  $pass = "";
  $user = "root";

  try {

    $db = new PDO($dns,$user,$pass);
    return $db;

  } catch (PDOException $e) {

    echo $e->getMessage();

  }
