<?php
session_start();
$title ='Visitors';

include 'functions/visitor.php';

if(isset($_POST['delete'])){
  $visitor_id = $_POST['visitor_id']; 
  if(deleteVisitors($visitor_id)){
    $_SESSION['action']='delete';
    $_SESSION['msg']='Visitor deleted successfully!';
    header('location:visitor.php');
    exit;
  }
}

if(isset($_POST['search'])){
  $search = $_POST['txtsearch'];
  $visitors = findVisitors($search);
}else{
  $visitors = getAllVisitors();
}

?>
<!doctype html>
<html lang="en">
  <?php include 'components/head.php'; ?>
  <body>
    <?php include 'components/nav-bar.php'; ?>

    <div class="container-fluid">
      <div class="row">
        <?php include 'components/side-bar.php'; ?>

        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
          <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Manage Visitors</h1>        
          </div>
                       
          <div class="top-area mb-3">
            <form method="post" class="d-flex gap-2">
                <input class="form-control search-input" name="txtsearch"
                       placeholder="Search name, id, purpose..."
                       value="<?= isset($search) ? htmlspecialchars($search) : '' ?>">
                <button class="btn btn-primary" name="search" type="submit">Search</button>
                <?php if (!empty($search)): ?>
                  <a href="visitor.php" class="btn btn-secondary">Clear</a>
                  <?php endif; ?>
           </form>
          </div>

          <a href="visitor-form.php" class="btn btn-success text-white mb-3 float-right">
            <i class="fas fa-plus-square"></i> New Visitor
          </a>

          <?php if(isset($_SESSION['action'])): ?>
            <div class="alert alert-success mt-3 col-6">
              <?= $_SESSION['msg'] ?>
            </div>
          <?php unset($_SESSION['action']); endif; ?>

          <div class="table-responsive">
            <table class="table table-striped table-sm">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Date</th>
                  <th>Visitor Name</th>
                  <th>Contact #</th>
                  <th>Address</th>
                  <th>School/Office</th>
                  <th>Purpose</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
              <?php
              $i = 0;
              foreach($visitors as $visitor){
                $i++;
              ?>
                <tr>
                  <td><?=$i?></td>
                  <td><?=$visitor['date_of_visit']?></td>
                  <td><?=$visitor['last_name'] . " " . $visitor['first_name']?></td>
                  <td><?=$visitor['contact_number']?></td>
                  <td><?=$visitor['address']?></td>
                  <td><?=$visitor['school_office']?></td>
                  <td><?=$visitor['purpose']?></td>
                  <td>
                    <form method="post" style="display:inline;">
                      <input type="hidden" name="visitor_id" value="<?=$visitor['visitor_id']?>">
                      <button class="btn btn-danger btn-sm" name="delete" onclick="return confirm('Delete this visitor?');">
                        <i class="fas fa-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              <?php } ?>
              </tbody>
            </table>
          </div>
        </main>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
      <script>window.jQuery || document.write('<script src="../assets/js/vendor/jquery.slim.min.js"><\/script>')</script><script src="../assets/dist/js/bootstrap.bundle.min.js"></script>

      
      <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
    <script src="js/dashboard.js"></script>
  </body>
</html>
