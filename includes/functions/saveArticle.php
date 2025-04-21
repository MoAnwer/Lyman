<?php

  include "../../init.php";

  $dots = "../../";

  include $dots . $funcs . 'db.php';

  $data = json_decode(file_get_contents("php://input"), true);

  $userid = $data['userid'];
  $artid = $data['artid'];
  $category = $data['category'];

  User::saveResource($userid, $artid, $category);