<title><?=$message ?></title>
<?php header('HTTP/1.1 ' . $statusCode) ?>
  <style>
    body {
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Tajawal", sans-serif;
    }
    .container {
      text-align: center;
    }
    .container h1 {
      font-size: 7em;
      margin: 0;
      color: #ddd;
    }
  </style>
<div class="container">
  <h1><?= $statusCode?></h1>
  <p><?= $message?></p>
</div>

<?php exit()?>