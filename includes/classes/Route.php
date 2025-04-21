<?php

  class Route {
    public static function redirectTo($page){
      header("location: $page");
      exit();
    }
  }