    <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
      <div class="sidebar-sticky pt-3">
        <ul class="nav flex-column">
          <li class="nav-item">
            <a class="nav-link <?=$title=='Dashboard'?'active':''?>" href="dashboard.php">
              <span data-feather="home"></span>
              Dashboard <span class="sr-only">(current)</span>
            </a>
          </li>
          
          <li class="nav-item">
            <a class="nav-link <?=$title=='Visitors'?'active':''?>" href="visitor.php">
              <span data-feather="users"></span>
              Visitors
            </a>
          </li>
          
        </ul>
      </div>
    </nav>