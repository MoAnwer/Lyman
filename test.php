<?php

  include 'init.php';
  include $funcs . 'db.php';

if (isset($_GET['query'])) {
  $query = trim(htmlspecialchars($_GET['query']));
  $sql = $db->query("SELECT * FROM articles WHERE ArtTitle LIKE '%$query%'");
  $data = $sql->fetchAll(PDO::FETCH_ASSOC);
  echo "نتائج البحث عن: " . htmlspecialchars($query) . '<br>'; 
  echo "عدد نتائج البحث : "  . count($data). '<br>';
  echo "<pre>";
  print_r($data);
  echo "</pre>";
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>نموذج بحث باستخدام AJAX</title>
</head>
<body>
    <div class="col-sm-6 col-sm-offset-3">
        <h1>نموذج البحث</h1>
        <form id="search-form">
            <div class="form-group">
                <label for="query">أدخل استعلام البحث:</label>
                <input type="text" class="form-control" id="query" name="query" placeholder="ابحث هنا..."/>
            </div>
            <button type="submit" class="btn btn-success">بحث</button>
        </form>
        <div id="results"></div>
    </div>
    <script src="jquery.min.js"></script>
    <script>
    $(document).ready(function () {
        $("#search-form").submit(function (event) {
            event.preventDefault(); // منع إعادة تحميل الصفحة
            var query = $("#query").val(); // الحصول على قيمة البحث
            $.ajax({
                type: "GET",
                url: "test.php", // ملف المعالجة
                data: { query: query },
                success: function (data) {
                    $("#results").html(data); // عرض النتائج
                },
                error: function () {
                    $("#results").html("<p>حدث خطأ أثناء البحث.</p>");
                }
            });
        });
    });
    </script>
</body>
</html>