<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=visitors.csv");

$stmt = $pdo->query("SELECT * FROM visitors ORDER BY visit_date DESC, visit_time DESC");
$rows = $stmt->fetchAll();

$output = fopen("php://output", "w");

fputcsv($output, ["ID", "Name", "Date", "Time", "Address", "Contact", "School Office", "Purpose"]);

foreach ($rows as $r) {
    fputcsv($output, [
        $r["id"],
        $r["visitor_name"],
        $r["visit_date"],
        $r["visit_time"],
        $r["address"],
        $r["contact"],
        $r["school_office"],
        $r["purpose"]
    ]);
}

fclose($output);
exit;
