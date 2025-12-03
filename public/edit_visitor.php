<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";

$id = $_GET["id"];

// fetch existing visitor
$stmt = $pdo->prepare("SELECT * FROM visitors WHERE id=? LIMIT 1");
$stmt->execute([$id]);
$visitor = $stmt->fetch();

if (!$visitor) {
    die("Visitor not found.");
}

// update record
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["visitor_name"]);
    $date = $_POST["visit_date"];
    $time = $_POST["visit_time"];
    $address = $_POST["address"];
    $contact = $_POST["contact"];
    $school = $_POST["school_office"];
    $purpose = $_POST["purpose"];

    if ($name) {
        $update = $pdo->prepare("
            UPDATE visitors SET 
                visitor_name=?, 
                visit_date=?, 
                visit_time=?, 
                address=?, 
                contact=?, 
                school_office=?, 
                purpose=? 
            WHERE id=?
        ");
        $update->execute([$name, $date, $time, $address, $contact, $school, $purpose, $id]);

        header("Location: index.php");
        exit;
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="container">
    <div class="card p-4">
        <h4>Edit Visitor</h4>

        <form method="POST">
            <label>Name</label>
            <input type="text" name="visitor_name" value="<?= $visitor['visitor_name'] ?>" class="form-control mb-2" required>

            <label>Date</label>
            <input type="date" name="visit_date" value="<?= $visitor['visit_date'] ?>" class="form-control mb-2" required>

            <label>Time</label>
            <input type="time" name="visit_time" value="<?= $visitor['visit_time'] ?>" class="form-control mb-2" required>

            <label>Address</label>
            <input type="text" name="address" value="<?= $visitor['address'] ?>" class="form-control mb-2">

            <label>Contact</label>
            <input type="text" name="contact" value="<?= $visitor['contact'] ?>" class="form-control mb-2">

            <label>School / Office</label>
            <input type="text" name="school_office" value="<?= $visitor['school_office'] ?>" class="form-control mb-2">

            <label>Purpose</label>
            <select name="purpose" class="form-control mb-3">
                <option value="INQUIRY" <?= $visitor['purpose']=="INQUIRY"?"selected":"" ?>>Inquiry</option>
                <option value="EXAM" <?= $visitor['purpose']=="EXAM"?"selected":"" ?>>Exam</option>
                <option value="VISIT" <?= $visitor['purpose']=="VISIT"?"selected":"" ?>>Visit</option>
                <option value="OTHERS" <?= $visitor['purpose']=="OTHERS"?"selected":"" ?>>Others</option>
            </select>

            <button class="btn btn-success">Update</button>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>
</body></html>
