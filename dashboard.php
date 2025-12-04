<?php
session_start();
$title = "Dashboard";

require_once 'functions/connectdb.php';
require_once 'functions/visitor.php';

// DELETE FUNCTION
if (isset($_POST['delete'])) {
    $visitor_id = $_POST['visitor_id'];

    if (deleteVisitors($visitor_id)) {
        $_SESSION['msg'] = 'Visitor deleted successfully!';
    } else {
        $_SESSION['msg'] = 'Failed to delete visitor!';
    }

    header("Location: dashboard.php");
    exit;
}

// FILTER SEARCH
$filter = $_GET['filter'] ?? "";
if ($filter !== "") {
    $visitors = findVisitors($filter);
} else {
    $visitors = getAllVisitors();
}

// CONNECT TO DB
$conn = Connect();

// -----------------------------------------
// TODAY / EXAM / OTHERS STATISTICS (FINAL)
// -----------------------------------------
$today = date("Y-m-d");

$sql = "
    SELECT 
        COUNT(*) AS today_total,
        SUM(CASE WHEN purpose = 'Exam' THEN 1 ELSE 0 END) AS exam_total,
        SUM(CASE WHEN purpose <> 'Exam' THEN 1 ELSE 0 END) AS others_total
    FROM visitor
    WHERE date_of_visit = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $today);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();

$todayCount  = $stats['today_total'];
$examCount   = $stats['exam_total'];
$othersCount = $stats['others_total'];

$conn->close();
?>

<!doctype html>
<html lang="en">
<head>
    <?php include "components/head.php"; ?>
    <link rel="stylesheet" href="css/dashboard.css">

    <style>
        .top-area { display:flex; justify-content:space-between; margin-bottom:18px; }
        .search-input { padding:8px; width:320px; border:1px solid #bbb; border-radius:4px; }
        .stat-row { display:flex; gap:20px; margin-top:24px; }
        .stat-box { flex:1; border:1px solid #222; padding:20px; text-align:center; border-radius:6px; background:#fff; }
        .stat-box h6 { letter-spacing:1px; }
        .num { font-size:40px; font-weight:bold; color:#007bff; }
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th, td { border:1px solid #ccc; padding:10px; text-align:center; }
        th { background:#007bff; color:white; }
        .btn-danger { background-color:#dc3545; border:none; border-radius:4px; padding:5px 10px; color:white; cursor:pointer; }
        .btn-danger:hover { background-color:#c82333; }
        .alert-info { margin-top:15px; }
    </style>
</head>

<body>
<?php include "components/nav-bar.php"; ?>

<div class="container-fluid">
<div class="row">

<?php include "components/side-bar.php"; ?>

<main class="col-md-9 ml-sm-auto col-lg-10 px-md-4">

    <!-- Search -->
    <div class="top-area">
        <form method="get">
            <input class="search-input" name="filter"
                   placeholder="Search name, id, purpose..."
                   value="<?= htmlspecialchars($filter) ?>">
            <button class="btn btn-primary">Go</button>

            <?php if ($filter !== ""): ?>
                <a href="dashboard.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Message -->
    <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-info"><?= $_SESSION['msg']; ?></div>
        <?php unset($_SESSION['msg']); ?>
    <?php endif; ?>

    <!-- Visitor Table -->
    <table>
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
        foreach ($visitors as $visitor):
            $i++;
        ?>
            <tr>
                <td><?= $i ?></td>
                <td><?= $visitor['date_of_visit'] ?></td>
                <td><?= $visitor['last_name'] . ", " . $visitor['first_name'] ?></td>
                <td><?= $visitor['contact_number'] ?></td>
                <td><?= $visitor['address'] ?></td>
                <td><?= $visitor['school_office'] ?></td>
                <td><?= $visitor['purpose'] ?></td>
                <td>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="visitor_id" value="<?= $visitor['visitor_id'] ?>">
                        <button class="btn-danger" name="delete"
                                onclick="return confirm('Delete this visitor?');">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Stats Boxes -->
    <div class="stat-row">
        <div class="stat-box">
            <h6>TODAY</h6>
            <p class="num"><?= $todayCount ?></p>
        </div>

        <div class="stat-box">
            <h6>EXAM</h6>
            <p class="num"><?= $examCount ?></p>
        </div>

        <div class="stat-box">
            <h6>OTHERS</h6>
            <p class="num"><?= $othersCount ?></p>
        </div>
    </div>

</main>
</div>
</div>

</body>
</html>
