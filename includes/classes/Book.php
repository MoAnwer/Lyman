<?php

class Book {


  public static function create($data = []) {
    global $db;
    $sql = $db->prepare("INSERT INTO books (name, category, book_link) VALUES (?, ?, ?)");
    $sql->execute([$data['name'], $data['category'], $data['book_link']]);
    return $sql->rowCount();
  }

  public static function all(string $order = 'ASC') {
    global $db;
    $sql = $db->query("SELECT * FROM books ORDER BY id $order");
    return $sql->fetchAll(PDO::FETCH_OBJ);
  }

  public static function delete(int $id) {
    global $db;
    $sql = $db->prepare("DELETE  FROM books WHERE id = ?");
    $sql->execute([$id]);
  }

  public static function find(int $id) {
    global $db;

    $sql = $db->prepare("SELECT * FROM books WHERE id = ?");

    $sql->execute([$id]);
    
    return $sql->fetch(PDO::FETCH_OBJ);
  }

  public static function lastId() {
    global $db;
    return $db->lastInsertId();
  }
  
}