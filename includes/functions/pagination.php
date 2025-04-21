<?php 

  include "../../init.php";

  $dots = "../../";

  include $dots . $funcs . 'db.php';
  
  // for pagination
  $limitPerPage = 8;
  
  $currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;

  $articles = Article::pagination($limitPerPage, $currentPage);

  array_push($articles, Article::totalPages($limitPerPage), $currentPage);
  echo json_encode($articles);