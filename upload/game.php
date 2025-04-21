<?php
  
  include "init.php";
  
  $game = filter($_GET['gameid'] ?? 0, 'int');
  
    $gamesSwf = [
      1 => 'million_sience_3_middle.swf'
    ];


  if(!in_array($game, array_keys($gamesSwf))) {
    Components::error([
      'statusCode' => 404,
      'message' => 'عفواً هذه اللعبة غير موجودة'
    ]);
  }


  $gameSrc = $games . $gamesSwf[$game];

  Components::Header([
    "title" => "الالعاب التعليمية",
    "baseCss" => "base/class",
    "meta" => [
      "desc" => "الالعاب التعليمية ليمان التعليمي",
      "keywords" => "الإسطوانة التعليمية من سيربح المليون",
    ]
  ]);
?>

<section class="game-container">
  <object title="لعبة من سيربح المليون">
    <embed src="<?=$gameSrc?>"></embed>
  </object>
</section>

<script src="https://unpkg.com/@ruffle-rs/ruffle"></script>



