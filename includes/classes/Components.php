<?php

class Components {

  /**
   * Header Component Function v3.0
   * arguments :
   * - $data  = Array Contains variables to pass them into  header file, items of this array :
   * [1] "title" => Title of page
   * [2] "baseCss" => Main css file for this page
   * [3] "meta" => Array of meta tag values (description, keywords)
   **/

  public static function Header($data = []) {
    global $tpl;
    global $css;
    global $image;
    global $noNav;
    $title = $data['title'] ?? "Unknown Page";
    $baseCss = $data['baseCss'] . ".css";
    $meta = $data['meta'] ?? NULL;
    $desc = $data['meta']['desc'] ?? NULL;
    $keywords = $data['meta']['keywords'] ?? NULL;
    $cover = explode('/', isset($data['cover']))[count(explode('/', isset($data['cover']))) - 1] ?? 'web.jpg';
    $jsonD = isset($data['json-d']) ? $data['json-d'] : [];

    include $tpl . "header.php";
  }

  /**
   * Footer Component Function v1.0
   * Include footer component and pass some variables to him
   */

  public static function Footer($fileName = "footer.php") {
    global $tpl;
    global $js;
    include $tpl . "$fileName";
  }

  /**
   * SideBar Component Function v1.0
   * Include Sidebar component and passing array Contains variables to pass them into sidebar file
   * @param data['logo'] => Logo Img
   * @param data['logout'] => Logout Page Link
   */

  public static function SideBar($data = []) {
    global $tpl;
    global $css;
    global $image;

    $logo = $data['logo'] ?? "icon.png";
    $logoutLink = $data['links']['logoutLink'] ?? "";

    include $tpl . "sidebar.php";
  }


  /**
   * Main Title Component Function v1.0
   * Make Main Titles of Sections
   * @arguments : $data [Title = Value, Description = Value]
   */

  public static function mainTitle($data = []) {
    $title = $data['title'] ?? $data[0];
    $desc = $data['desc'] ?? $data[1];
    echo " <div class='main-title'>
        <h2>$title</h2>
        <p>$desc</p>
      </div>";
  }

  /**
   * Color Box Component Function v1.0
   * Include colors file
  **/

  public static function ColorsBox($fileName = "colors.php") {
    global $tpl;
    include $tpl . "$fileName";
  }

  /**
   * Landing Component Function v1.0
   * Make Landing Component for pages
   * @arguments : $data = ['Icon' = icon , 'Title' = Value]
  **/

  public static function Landing($data = []) {
    $icon = $data['icon'] ?? $data[1];
    $title = $data['title'] ?? $data[0];
    echo "<main class='landing'>
        <div class='overly'>
          <div class='content'>
            <i class='{$icon}'></i>
            <h2>{$title}</h2>
          </div>
        </div>
      </main>";
  }

  /**
   * Article Component Function v1.0
   *  
  **/

  public static function Article($data = []) {

    $id = $data['id'];
    $poster = $data['img'];
    $title = $data['title'];
    $bio = $data['bio'];
    $date = $data['date'];
    $views = $data['views'];
    $admin = $data['admin'];

    // Create the arabic data with month name
    $newData = explode("-", $date);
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
    $date = $newData[2] . $months[$newData[1]] . $newData[0];
    if (isset($admin)) {
      echo "
      <div class='article'>
        <div class='image'>
          <img src='$poster' alt='$poster'>
        </div>
        <div class='text-content'>
          <h4>
            <a href='http://lyman.com/article?artid=$id'>
              $title
            </a>
          </h4>
          <p>$bio</p>
        </div>
        <hr>
        <div class='article-details'>
          <div class='actions'>
            <span class='edit' title='تعديل'>
              <a href='http://lyman.com/admin/articles?action=edit&id=$id'><i class='fa fa-edit'></i></a>
            </span>
            <span class='delete' title='حذف'>
              <a href='http://lyman.com/admin/articles?action=delete&id=$id'><i class='fa fa-xmark-circle'></i></a>
            </span>
          </div>
          <span class='data'>$date</span>
          <span class='view'>$views <i class='fa fa-eye'></i></span>
        </div>
      </div>
      ";
    } else {
      echo "
        <div class='article'>
          <div class='image'>
            <img src='$poster' alt='$poster'>
          </div>
          <div class='text-content'>
            <h4>
              <a href='http://lyman.com/article?artid=$id'>
                $title
              </a>
            </h4>
            <p>$bio</p>
          </div>
          <hr>
          <div class='article-details'>
            <span class='data'>$date</span>
            <span class='view'>$views <i class='fa fa-eye'></i></span>
          </div>
        </div>
      ";
    }
  }

  /**
   * ArticleCard Component Function v1.0
   * @arguments :
   * $data = ['id', 'img', 'title']
  **/

  public static function ArticleCard($data = []) {
    $id = $data['id'];
    $poster = $data['img'];
    $title = $data['title'];
    echo "      <div class='article'>
              <div class='image'>
                <img src='$poster' alt='phone' loading='lazy'>
              </div>
                <div class='text-content'>
                  <h6><a href='article?artid=$id'>$title</a></h6>
                </div>
            </div>
    ";
  }

  /**
   * SubjectsBar Component Function v1.0
   * @arguments :
   * $data = ['className']
  **/

  public static function subjectsBar($data = []) {
    global $db;
    $sidebarTitle = $data['title'];
    $class = $data['class'];
    $stage = $data['stage'];

    // Get data from subjects table
    $sql = $db->prepare("SELECT * FROM subjects WHERE SubjectStage = ? AND SubjectClass = ?");
    $sql->execute([$stage, $class]);
    $subjects = $sql->fetchAll(PDO::FETCH_ASSOC);


    // array of icons 
    $iconsOfSubjects = [
      'التربية الإسلامية' => "people-roof",
      'الرياضيات' => "atom",
      'اللغة العربية' => "a",
      'اللغة الإنجليزية' => "language",
      'العلوم' => "meteor",
      'الجغرافيا' => "location-dot",
      'التاريخ' => "map-location",
      'التكنولوجيا' => "laptop",
      'الكيميماء' => "lap",
      'الفيزياء' => "lap"
    ];

    echo "
    <div class='settings-overly'></div>
    <aside id='bars'>
      <i class='fas fa-xmark' id='close'></i>
      <ul class='subjects-links'>
        <span class='class-name'>$sidebarTitle</span>";

        foreach ($subjects as $subject) {
          $subName = $subject['SubjectName'];
          $icon = $iconsOfSubjects[$subName];
          $edit = Session::has('lyman_admin') ? "<span><a href='http://lyman.com/admin/classes?action=edit_subject&id={$subject['SubjectID']}'>edit</a></span>" : '';
          echo "<li>
            <a href='http://lyman.com/class/lessons?subject=$subName&class=$class&stage=$stage&unit=1&icon=$icon'>
            <i class='fas fa-$icon'></i>
            $subName
            $edit
            </a>
          </li>
          ";
        }
        echo "
        </ul>
        <div class='more-links'>
        <a href='http://lyman.com' title='الرئيسية'><i class='fas fa-home'></i></a>
        <a href='http://lyman.com/Interactive_classes' title='التفاعلبة'><i class='fas fa-atom'></i></a>
        <a href='http://lyman.com/Articles' title='المقالات'><i class='fas fa-newspaper'></i></a>
        <a href='http://lyman.com/Content' title='المحتوي'><i class='fas fa-indent'></i></a>
        <a href='http://lyman.com/Eductional_issues' title='قضايا'><i class='fas fa-pen-nib'></i></a>
        </div>
      </aside>
    ";
  }


  /**
   * UnitsBar Component Function v1.2
   * $data = ['subjectName', 'subjectUnitsNumber']
  **/

  public static function unitsBar($data = []) {
    $subject = $data['subject'];
    $subjectUnitsNumber = $data['subjectUnitsNumber'] ?? 1;
    $class = $data['class'];
    $stage = $data['stage'];
    $icon = $data['icon'];

    $arabicUnitsName = [
      1 => "الأول",
      2 => "الثاني",
      3 => "الثالث",
      4 => "الرابع",
      5 => "الخامس",
      6 => "السادس",
      7 => "السابع",
      8 => "الثامن",
      9 => "التاسع",
      10 => "العاشر",
      11 => "الحادي عشر",
      12 => "الثاني عشر",
      13 => "الثالث عشر",
      14 => "الرابع عشر",
      15 => "الخامس عشر",
    ];

    echo "
      <nav class='classes-titles'>
        <ul class='classes-links'>
        <i class='fas fa-book-open'></i>
        ";
        for ($i = 1; $i <= $subjectUnitsNumber; $i++) { 
          echo "<li>
          <a href='lessons?subject=$subject&class=$class&stage=$stage&unit=$i&icon=$icon' class='class-link'>الباب {$arabicUnitsName[$i]}</a>
        </li>
          ";
        }
    echo "
      </ul>
    </nav>
  ";
  }

  /**
   * subjectHeader Component Function v1.1
   * @param array $data
  **/

  public static function subjectHeader($data = []) {
    global $tpl;
    global $css;
    global $image;

    $title = $data['title'] ?? "Unknown Page";
    $icon = $data['icon'] ?? "fas fa-atom";
    $class = $data['class'] ?? "المادة";

    include $tpl . "subjectHeader.php";
  }

  /** 
  * Create tag card component
  * @param array $data 
  **/

  public static function Tag($data = []) {
    $id = $data['id'];
    $title = $data['title'];
    $views = $data['views'];
    $count = $data['count'];
    echo "
        <div class='tag'>
            <div class='tag-title'>
              <div class='count'>
              $count
              </div>
              <a href='http://lyman.com/article?artid=$id'>$title</a>
            </div>
            <div class='tag-details'>
              <div class='views'>
                <div class='views-count'>
                  $views
                </div>
                <i class='fa fa-eye'></i>
              </div>
            </div>
          </div>";
  }

  public static function viewHeader($data = []) {
    global $image;
    global $css;
    global $tpl;

    $title = $data['pageTitle'];
    $viewName = $data['viewTitle'];
    
    include_once $tpl . 'viewHeader.php';
  }

  public static function error($data = []) {
    global $image;
    global $css;
    global $tpl;

    $statusCode = $data['statusCode'];
    $message = $data['message'];

    include_once $tpl . 'error.php';
  }



  public static function BookCard(object $book) {

    $book->category = str_replace('_', ' ', $book->category);

    echo "<div class='book'>
          <div class='name'>
            <i class='fas fa-newspaper'></i>
            <div class='subject-name'>
              $book->name
            </div>
            <i class='fas fa-chevron-left arrow'></i>
            <span class='class-name'>
              $book->category
            </span>
          </div>
          <div class='actions-icons'>
              <a class='show' href='http://lyman.com/view?resource=pdf&id=$book->id'>
                <i class='fas fa-eye'></i>
              </a>
              <a class='edit' href='http://lyman.com/admin/functions/editBook?book=$book->id'>
                <i class='fas fa-edit'></i>
              </a>
              <a class='delete' href='http://lyman.com/admin/functions/deleteBook?book=$book->book_link&id=$book->id'>
                <i class='fas fa-xmark'></i>
              </a>
          </div>
        </div>";

  }
  
  public static function newBookForm(string $actionURI) {

    $actionURI = htmlspecialchars($actionURI);

    echo "<form action='$actionURI' method='post' enctype='multipart/form-data'>
            <input type='text' name='name' placeholder='اسم الكتاب' required/>
            <div class='form-input'>
              <input type='radio' name='book_categroy' value='الأول_إبتدائي' id='base_1'>
              <label for='base_1'> الأول إبتدائي </label>
            </div>
            <div class='form-input'>
              <input type='radio' name='book_categroy' value='الثاني_إبتدائي' id='base_2'>
              <label for='base_2'> الثاني إبتدائي </label>
            </div>
            <div class='form-input'>
              <input type='radio' name='book_categroy' value='الثالث_إبتدائي' id='base_3'>
              <label for='base_3'> الثالث إبتدائي </label>
            </div>
            <div class='form-input'>
              <input type='radio' name='book_categroy' value='الرابع_إبتدائي' id='base_4'>
              <label for='base_4'> الرابع إبتدائي </label>
            </div>
            <div class='form-input'>
              <input type='radio' name='book_categroy' value='الخامس_إبتدائي' id='base_5'>
              <label for='base_5'> الخامس إبتدائي </label>
            </div>
            <div class='form-input'>
              <input type='radio' name='book_categroy' value='السادس_إبتدائي' id='base_6'>
              <label for='base_6'> السادس إبتدائي </label>
            </div>
            <hr>
            <div class='form-input'>
              <input type='radio' name='book_categroy' value='الأول_متوسط' id='mid_1'>
              <label for='mid_1'> الأول متوسط </label>
            </div>
            <div class='form-input'>
              <input type='radio' name='book_categroy' value='الثاني_متوسط' id='mid_2'>
              <label for='mid_2'> الثاني متوسط </label>
            </div>
            <div class='form-input'>
              <input type='radio' name='book_categroy' value='الثالث_متوسط' id='mid_3'>
              <label for='mid_3'> الثالث متوسط </label>
            </div>
            <hr>
            <div class='form-input'>
              <input type='radio' name='book_categroy' value='تربوي' id='book_cat'>
              <label for='mid_3'> تربوي </label>
            </div>
            <hr>
            <label for='book'>تحميل الكتاب : </label>
            <input type='file' name='book' accept='.pdf'>
            <input type='submit' value='إضافة الكتاب'>
        </form>";
  }

  public static function pagination($data = []) {
    $totalPages = $data['totalPages'];
    $currentPage = $data['currentPage'];

    echo "<div class='pagination'>";
    for ($i = 1; $i <= $totalPages; $i++) {
      if ($i == $currentPage) {
        echo "<a href='?page=$i#articles' class='active'>$i</a>";
      } else {
        echo "<a href='?page=$i#articles'>$i</a>";
      }
    }
    echo "</div>";
  }
}
