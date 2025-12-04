<?php
session_start();
$title = 'New Visitor';
require_once 'functions/visitor.php';

if (isset($_POST['insert'])) {
    $id_number     = $_POST['id_number'];
    $date_of_visit = $_POST['date_of_visit']; 
    $time_of_visit = $_POST['time_of_visit'];
    $fname         = $_POST['first_name'];
    $lname         = $_POST['last_name'];
    $contact       = $_POST['contact_number'];
    $address       = $_POST['address'];
    $school_office = $_POST['school_office'];
    $purpose       = $_POST['purpose'];

    if (addVisitors($id_number, $date_of_visit, $time_of_visit, $fname, $lname, $contact, $address, $school_office, $purpose)) {
        $_SESSION['action'] = 'Add';
        $_SESSION['msg'] = 'Visitor added successfully!';
        header('Location: visitor.php');
        exit;
    }
}
?>

<!doctype html>
<html lang="en">
<?php include 'components/head.php'; ?>
<body class="bg-light">
<?php include 'components/nav-bar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Card -->
            <div class="card shadow-lg rounded-4 border-0">
                <div class="card-header text-white rounded-top-4" style="background: linear-gradient(90deg, #4b6cb7, #182848);">
                    <h4 class="mb-0">New Visitor</h4>
                </div>
                <div class="card-body p-4">
                    <form method="post">

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control rounded-3" id="id_number" name="id_number" placeholder="ID Number">
                            <label for="id_number">ID Number</label>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6 form-floating">
                                <input type="text" class="form-control rounded-3" id="first_name" name="first_name" placeholder="First Name">
                                <label for="first_name">First Name</label>
                            </div>
                            <div class="col-md-6 form-floating">
                                <input type="text" class="form-control rounded-3" id="last_name" name="last_name" placeholder="Last Name">
                                <label for="last_name">Last Name</label>
                            </div>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control rounded-3" id="contact_number" name="contact_number" placeholder="Contact Number">
                            <label for="contact_number">Contact Number</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control rounded-3" id="address" name="address" placeholder="Address">
                            <label for="address">Address</label>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4 form-floating">
                                <input type="text" class="form-control rounded-3" id="school_office" name="school_office" placeholder="School/Office">
                                <label for="school_office">School / Office</label>
                            </div>
                            <div class="col-md-4 form-floating">
                                <input type="date" class="form-control rounded-3" id="date_of_visit" name="date_of_visit" placeholder="Date of Visit">
                                <label for="date_of_visit">Date of Visit</label>
                            </div>
                            <div class="col-md-4 form-floating">
                                <input type="time" class="form-control rounded-3" id="time_of_visit" name="time_of_visit" placeholder="Time of Visit">
                                <label for="time_of_visit">Time of Visit</label>
                            </div>
                        </div>

                        <div class="form-floating mb-4">
                            <select class="form-select rounded-3" id="purpose" name="purpose">
                                <option value="">-- Select Purpose --</option>
                                <option value="Inquiry">Inquiry</option>
                                <option value="Exam">Exam</option>
                                <option value="Visit">Visit</option>
                            </select>
                            <label for="purpose">Purpose</label>
                        </div>

               
                        <div class="d-flex justify-content-between">
                            <button type="reset" class="btn btn-outline-secondary btn-lg px-4 rounded-3">Reset</button>
                            <button type="submit" name="insert" class="btn btn-primary btn-lg px-4 rounded-3">Save Visitor</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
      <script>window.jQuery || document.write('<script src="../assets/js/vendor/jquery.slim.min.js"><\/script>')</script><script src="../assets/dist/js/bootstrap.bundle.min.js"></script>

      
      <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
    <script src="js/dashboard.js"></script>
</body>
</html>
