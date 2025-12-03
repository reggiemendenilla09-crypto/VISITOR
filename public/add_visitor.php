<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["visitor_name"]);
    $date = $_POST["visit_date"];
    $time = $_POST["visit_time"];
    $address = $_POST["address"];
    $contact = $_POST["contact"];
    $school = $_POST["school_office"];
    $purpose = $_POST["purpose"];

    if ($name) {
        $stmt = $pdo->prepare("INSERT INTO visitors (visitor_name, visit_date, visit_time, address, contact, school_office, purpose, created_by) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $date, $time, $address, $contact, $school, $purpose, $_SESSION['user_id']]);

        header("Location: index.php");
        exit;
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="container">
    <div class="card p-4">
        <h4>Add Visitor</h4>
        <form method="POST">

            <label>Name</label>
            <input type="text" name="visitor_name" class="form-control mb-2" required>

            <label>Date</label>
            <input type="date" id="dateInput" name="visit_date" class="form-control mb-2" required>

            <label>Time</label>
            <input type="time" id="timeInput" name="visit_time" class="form-control mb-2" required>

            <label>Address</label>
            <input type="text" name="address" class="form-control mb-2">

            <label>Contact</label>
            <input type="text" name="contact" class="form-control mb-2">

            <label>School / Office</label>
            <input type="text" name="school_office" class="form-control mb-2">

            <label>Purpose</label>
            <select name="purpose" class="form-control mb-3">
                <option value="INQUIRY">Inquiry</option>
                <option value="EXAM">Exam</option>
                <option value="VISIT">Visit</option>
                <option value="OTHERS">Others</option>
            </select>

            <button class="btn btn-success">Save</button>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>

<script>
// Auto-set current date
document.getElementById("dateInput").value = new Date().toISOString().split("T")[0];

// Auto-set current time (updated every second)
function updateTime() {
    let now = new Date();
    let h = String(now.getHours()).padStart(2, '0');
    let m = String(now.getMinutes()).padStart(2, '0');
    document.getElementById("timeInput").value = `${h}:${m}`;
}

updateTime(); 
setInterval(updateTime, 1000);
</script>

</body>
</html>
