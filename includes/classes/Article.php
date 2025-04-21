<?php
 
  class Article {

    /**
     * create new article
     * @return string
     */
  
    public static function create($data = []) : string {
      global $db;
      $img = $data['img'];
      $title = $data['title'];
      $bio = $data['bio'];
      $table = $data['table'];
      $content = $data['content'];
      $keywords = $data['keywords'];
      $author = $data['author'];
      try {
        $stmt = $db->prepare("INSERT INTO 
                              articles 
                                (ArtImg, ArtTitle, ArtBio, ArtAuthor, ArtTableContent, ArtContent, ArtDate, ArtTags)
                              VALUES 
                                (?, ?, ?, ?, ?, ?, CURRENT_DATE, ?) 
                            ");
        $insertQuery = $stmt->execute([$img, $title, $bio, $author, $table, $content, $keywords]);
        return $insertQuery;
      } catch (\PDOException $e) {
        echo $e->getMessage();
      }
    }

    /**
     * updata article data
     * @return string
     */

    public static function update(int $id, $data = []) : string {
      global $db;
      $img = $data['img'];
      $title = $data['title'];
      $bio = $data['bio'];
      $table = $data['table'];
      $content = $data['content'];
      $keywords = $data['keywords'];
      $author = $data['author'];
      try {
        $stmt = $db->prepare("UPDATE
                              articles 
                              SET
                              ArtImg = ?,
                              ArtTitle = ?,
                              ArtBio = ?, 
                              ArtAuthor = ?,
                              ArtTableContent = ?, 
                              ArtContent = ?, 
                              ArtTags = ?
                              WHERE ArtID = ?
                            ");
        $updateQuery = $stmt->execute([$img, $title, $bio, $author, $table, $content, $keywords, $id]);
        return $updateQuery;
      } catch (\PDOException $e) {
        echo $e->getMessage();
      }
    }
    
    /**
     * delete articles from database
     * @return array 
     */
    public static function delete(int $id) : void {
      global $db;
      $stmt = $db->prepare("DELETE FROM articles WHERE ArtID = ?");
      $stmt->execute([$id]);
    }

    /**
     * get articles from database
     * @return object 
     */

    public static function getArticles(bool $content = false, $limit = 100)   {
      global $db;

      try {
        if (!$content) {
          $selectQuery = $db->prepare("SELECT ArtID, ArtImg, ArtTitle, ArtBio, ArtDate, ArtViews FROM articles ORDER BY ArtDate DESC LIMIT $limit");
          $selectQuery->execute();
          $articles = $selectQuery->fetchAll(\PDO::FETCH_OBJ);
          if($selectQuery->rowCount() > 0) {
            return $articles;
          }
        } else {
          $selectQuery = $db->query("SELECT * FROM articles");
          $articles = $selectQuery->fetchAll(\PDO::FETCH_OBJ);
          if($selectQuery->rowCount() > 0) {
            return $articles;
          }
        }
      } catch (\PDOException $e) {
        echo $e->getMessage();
      }
    }

    /**
     * Get articles from database
     * @return  array 
     */

    public static function getLatest() : array {
      global $db;
      $selectQuery = $db->query("SELECT ArtID, ArtImg, ArtTitle, ArtBio, ArtDate, ArtViews FROM articles ORDER BY ArtID DESC LIMIT 6");
      $articles = $selectQuery->fetchAll(\PDO::FETCH_ASSOC);
      if($selectQuery->rowCount() > 0) {
        return $articles;
      }
    }

    /**
     * get articles from database
     * @param int id
     * @param bool withContent
     * @return object|bool
    **/

    public static function getArticleById(int $id, $withContent = false) : object | bool {
      global $db;
        // Get Art Without the content
        if (!$withContent) {
          $selectQuery = $db->prepare("SELECT ArtID, ArtImg, ArtTitle, ArtAuthor,ArtBio, ArtDate, ArtViews FROM articles WHERE ArtID  = ?");
          $selectQuery->execute([$id]);
          $article = $selectQuery->fetch(PDO::FETCH_OBJ);
          if($selectQuery->rowCount() > 0) {
            return $article;
          } else {
            return FALSE;
          }
        // Get it With the content
        } else {
          $selectQuery = $db->prepare("SELECT * FROM articles WHERE ArtID  = ?");
          $selectQuery->execute([$id]);
          $article = $selectQuery->fetch(PDO::FETCH_OBJ);
          if($selectQuery->rowCount() > 0) {
            return $article;
          } else {
            return FALSE;
          }
        }
    }

    /**
     * get articles from database
     * @return array 
    **/

    public static function getArtTableContent(string $separator = ",", string $data) : array {
      return explode($separator, $data);
    }

    /**
     * Get date with the arabic month name
     * @param string separator = ""
     * @param string date
     * @return string
    **/

    public static function getArabicDate(string $separator = "-", string $date) : string {
      $newDate = explode($separator, $date);
      $months = [
        "01" => " يناير ",
        "02" => " فبراير ",
        "03" => " مارس ",
        "04" => " ابريل ",
        "05" => " مايو ",
        "06" => " يونيو ",
        "07" => " يوليو ",
        "08" => " أغسطس ",
        "09" => " سبتمبر ",
        "10" => " أكتوبر ",
        "11" => " نوفمبر ",
        "12" => " ديسمبر ",
      ];
      // from right to left
      $arabicDate = $newDate[2] . $months[$newDate[1]] . $newDate[0]; 
      return $arabicDate;
    }

    /**
     * Get Article With Tag
     * @param string tag
     * @return array
    **/

    public static function getTagData(string $tag) : array {
      global $db;
      $sql = $db->query("SELECT ArtID, ArtTitle, ArtViews FROM articles WHERE ArtTags LIKE '%$tag%'");
      $data = $sql->fetchAll(\PDO::FETCH_ASSOC);
      return $data;
    }

    /**
     * Get Art With Tag Data [ID, Title, Views]
     * @param string tag
     * @return int
    **/
    
    public static function getTagCount(string $tag) : int {
      global $db;
      $stmt = $db->prepare("SELECT COUNT(ArtID) FROM articles WHERE ArtTags LIKE '%$tag%'");
      $stmt->execute();
      return $stmt->fetchColumn();
    }

    /**
     * Increment The Article Views Count 
     * @param int id
     * @return int
    **/

    public static function incrementViews(int $id) : void {
      global $db;
      $sql = $db->prepare("UPDATE articles SET ArtViews = ArtViews + 1 WHERE ArtID = ?");
      $sql->execute([$id]);
    }

    public static function randomArticles() : array {
      global $db;
      $sql = $db->query("SELECT ArtID, ArtTitle, ArtImg, ArtViews FROM articles LIMIT 100");
      $data = $sql->fetchAll(PDO::FETCH_DEFAULT);
      $randArticles = [];
      for ($i= 1; $i <= 3; $i++) { 
        $randArticles[] = $data[rand(1, count($data) - 1)];
      }
      return $randArticles;
    }

    public static function pagination($limitPerPage = 5, $currentPage = 1) {
      global $db;

      // عدد السجلات لكل صفحة
      $limitPerPage = $limitPerPage;

        // حساب رقم السجل الذي سيبدأ منه الاستعلام
      $start = ($currentPage - 1) * $limitPerPage;

        // استعلام SQL لجلب البيانات
      $sql = "SELECT * FROM articles LIMIT $start, $limitPerPage";
      $result = $db->query($sql);

      $data = [];

      // عرض البيانات
      if ($result->rowCount() > 0) {
        $data = $result->fetchAll(PDO::FETCH_OBJ);
      }
      // to set arabic month name
      foreach ($data as $article) {
        $article->ArtDate = monthName($article->ArtDate);
      }
      return $data;
    }
 
    public static function totalPages($limitPerPage) {
      global $db;

      // حساب إجمالي عدد السجلات
      $sqlTotal = "SELECT COUNT(*) AS total FROM articles";
      $resultTotal = $db->query($sqlTotal);
      $rowTotal = $resultTotal->fetch(PDO::FETCH_OBJ);
      $totalRecords = $rowTotal->total;

      // حساب إجمالي عدد الصفحات
      $totalPages = ceil($totalRecords / $limitPerPage);
      return $totalPages;

    }
  }