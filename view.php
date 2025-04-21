<?php

  include 'init.php';
  include $funcs . 'db.php';

  $viewResource = @filter(trim($_GET['resource'], '../'), 'string');
  $id = filter($_GET['id'], 'int');

  // Valid view types

  $viewTypes = ['pdf', 'video'];

  
  if(in_array($viewResource, $viewTypes) && $viewResource == 'pdf') {

    $book = Book::find($id);

    // if the id fake
    if(empty($book)) {

      Components::error([
        'statusCode' => 404,
        'message' => 'عفواً هذه الصفحة غير موجودة'
      ]);

    } else {

      Components::viewHeader([
        'pageTitle' => 'كتاب ' . $book->name,
        'viewTitle' => $book->name . ' ' . str_replace('_', ' ', $book->category)
      ]);

    }

    ?>
    
    <iframe src="<?=$book->book_link?>" frameborder="0"></iframe>
    
    <?php

  } elseif ($viewResource == 'video') {
    
    $lesson = Subjects::findLesson($id);

    if(empty($lesson)) {

      Components::error([
        'statusCode' => 404,
        'message' => 'عفواً هذه الصفحة غير موجودة'
      ]);

    } else {

      Components::viewHeader([
        'pageTitle' =>  $lesson->VideoName,
        'viewTitle'  =>  $lesson->VideoSubject . ' ' . $lesson->VideoClass . ' ' . $lesson->VideoStage . ' | '.  $lesson->VideoName
      ]);

    }

    ?>
    

    
    <video src="<?= $lesson->VideoLink?>" controls poster="<?=$lesson->VideoPoster?>" width="30%"></video>


    <?php
  } else {

    Components::error([
      'statusCode' => 404,
      'message' => 'عفواً هذه الصفحة غير موجودة'
    ]);

  }