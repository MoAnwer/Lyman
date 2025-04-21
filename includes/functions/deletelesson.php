<?php

  include '../classes/Subjects.php';



  Subjects::deleteLesson($_GET['id'], $_GET['stage'], $_GET['video']);
  
