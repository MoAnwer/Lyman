  <nav class="sidebar close">
    <header>
      <div class="image-text">
        <span class="image">
          <img src="<?=$image . $logo?>" alt="logo">
        </span>
        <div class="text header-text">
          <span class="name">ليمان التعليمي</span>
          <span class="profession">متعة التعلم</span>
        </div>
      </div>
      <i class="fas fa-chevron-left toggle"></i>
    </header>
    <div class="menu-bar">
      <div class="menu">
        <li class="search-box">
          <i class="fas fa-search icon"></i>
          <input type="search" placeholder="بحث....">
        </li>
        <ul class="menu-link">
          <li class="nav-link">
            <a href="http://lyman.com/admin/dashboard">
              <i class="fas fa-home icon"></i>
              <span class="text nav-text">لوحة التحكم</span>
            </a>
          </li>
          <li class="nav-link">
            <a href="notifications">
              <i class="fas fa-bell icon"></i>
              <span class="text nav-text">الإشعارات</span>
            </a>
          </li>
          <li class="nav-link">
            <a href="http://lyman.com/admin/books">
              <i class="fas fa-newspaper icon"></i>
              <span class="text nav-text">الكتب</span>
            </a>
          </li>
          <li class="nav-link">
            <a href="articles">
              <i class="fas fa-heart icon"></i>
              <span class="text nav-text">المقالات</span>
            </a>
          </li>
          <li class="nav-link">
            <a href="http://lyman.com/admin/classes?action=show">
              <i class="fas fa-video icon"></i>
              <span class="text nav-text">الحصص</span>
            </a>
          </li>
          <li class="nav-link">
            <a href="http://lyman.com/admin/games">
              <i class="fas fa-gamepad icon"></i>
              <span class="text nav-text">الالعاب التعليمية</span>
            </a>
          </li>
          <li class="nav-link">
            <a href="profile">
              <i class="fas fa-user-circle icon"></i>
              <span class="text nav-text">الحساب</span>
            </a>
          </li>
        </ul>
      </div>
      <div class="button-content">
        <hr/>
        <li>
          <a href="<?=$logoutLink?>">
            <i class="fas fa-arrow-right-from-bracket icon" style="transform: rotate(180deg);"></i>
            <span class="text nav-text ">تسجيل خروج</span>
          </a>
        </li>
        <li class="mode">
          <div class="moon-sun">
            <i class="fas fa-moon icon moon"></i>
            <i class="fas fa-sun icon sun"></i>
          </div>
          <span class="mode-text text">الوضع الداكن</span>
          <div class="toggle-switch">
            <div class="switch"></div>
          </div>
        </li>
      </div>
    </div>
  </nav>