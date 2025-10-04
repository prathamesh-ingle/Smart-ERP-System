<?php 
session_start();
require_once('classes/actions.class.php');
$actionClass = new Actions();
$page = $_GET['page'] ?? "home";
$page_title = ucwords(str_replace("_", " ", $page));

// Database connection
$conn = new mysqli("localhost", "root", "", "erp");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch attendance data only for the home page
$attendanceData = ["Present" => 0, "Late" => 0, "Absent" => 0, "Holiday" => 0];
if ($page === "home") {
    $sql = "SELECT status, COUNT(*) as count FROM attendance_tbl GROUP BY status";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        switch ($row['status']) {
            case 1: $attendanceData["Present"] = $row['count']; break;
            case 2: $attendanceData["Late"] = $row['count']; break;
            case 3: $attendanceData["Absent"] = $row['count']; break;
            case 4: $attendanceData["Holiday"] = $row['count']; break;
        }
    }
}
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<?php include_once('inc/header.php'); ?>
<body>
<?php include_once('inc/navigation.php'); ?>
    <div class="container-md py-3">
        <?php if(isset($_SESSION['flashdata']) && !empty($_SESSION['flashdata'])): ?>
            <div class="flashdata flashdata-<?= $_SESSION['flashdata']['type'] ?? 'default' ?> mb-3">
                <div class="d-flex w-100 align-items-center flex-wrap">
                    <div class="col-11"><?= $_SESSION['flashdata']['msg'] ?? '' ?></div>
                    <div class="col-1 text-center">
                        <a href="javascript:void(0)" onclick="this.closest('.flashdata').remove()" class="flashdata-close"><i class="far fa-times-circle"></i></a>
                    </div>
                </div>
            </div>
        <?php unset($_SESSION['flashdata']); ?>
        <?php endif; ?>
        <div class="main-wrapper">
            <?php include_once("pages/{$page}.php"); ?>
        </div>
    </div>
    <?php include_once('inc/footer.php'); ?>

    <?php if ($page === "home"): ?>
        <div class="d-flex flex-column align-items-center">
    <canvas id="attendanceChart" style="max-width: 400px; max-height: 400px;"></canvas>
    <canvas id="classAttendanceChart" style="max-width: 400px; max-height: 400px; margin-top: 20px;"></canvas>
</div>

        <?php endif; ?>
    </div>

    <?php if ($page === "home"): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        var ctx = document.getElementById('attendanceChart').getContext('2d');
        var attendanceChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Present', 'Late', 'Absent', 'Holiday'],
                datasets: [{
                    data: [
                        <?= $attendanceData['Present'] ?>,
                        <?= $attendanceData['Late'] ?>,
                        <?= $attendanceData['Absent'] ?>,
                        <?= $attendanceData['Holiday'] ?>
                    ],
                    backgroundColor: ['#28a745', '#ffc107', '#dc3545', '#007bff']
                }]
            },
            options: {
                animation: {
                    animateRotate: true,
                    animateScale: true
                }
            }
        });
    </script>
    <?php endif; ?>
    

</body>
</html>