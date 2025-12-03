<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";

// Default date is today
$today = date("Y-m-d");

// SORTING PARAMETERS
$sortColumn = $_GET['sort'] ?? 'visit_date';
$sortOrder  = $_GET['order'] ?? 'DESC';

// Whitelist allowed columns to prevent SQL injection
$allowedColumns = ['visitor_name', 'visit_date', 'visit_time', 'contact', 'school_office', 'purpose'];
if (!in_array($sortColumn, $allowedColumns)) $sortColumn = 'visit_date';
$sortOrder = strtoupper($sortOrder) === 'ASC' ? 'ASC' : 'DESC';

// Counts for dashboard cards
$stmt = $pdo->prepare("SELECT * FROM visitors WHERE visit_date = ? ORDER BY visit_time DESC");
$stmt->execute([$today]);
$visitors_today = $stmt->fetchAll();
$count_today = count($visitors_today);

$exam = $pdo->prepare("SELECT COUNT(*) FROM visitors WHERE visit_date=? AND purpose='EXAM'");
$exam->execute([$today]);
$count_exam = $exam->fetchColumn();

$others = $pdo->prepare("SELECT COUNT(*) FROM visitors WHERE visit_date=? AND purpose='OTHERS'");
$others->execute([$today]);
$count_others = $others->fetchColumn();

// Check if user selected a date range
$startDate = $_GET['start'] ?? $today;
$endDate   = $_GET['end'] ?? $today;

// Fetch visitors with sorting
$stmt = $pdo->prepare("
    SELECT * FROM visitors 
    WHERE visit_date BETWEEN ? AND ? 
    ORDER BY $sortColumn $sortOrder
");
$stmt->execute([$startDate, $endDate]);
$visitors = $stmt->fetchAll();
?>

<?php include "../includes/header.php"; ?>

<div class="container">

    <!-- DASHBOARD CARDS -->
    <div class="row text-center mb-4">
        <div class="col">
            <div class="card p-3">
                <h5>Today</h5>
                <h3><?= $count_today ?></h3>
            </div>
        </div>
        <div class="col">
            <div class="card p-3">
                <h5>Exam</h5>
                <h3><?= $count_exam ?></h3>
            </div>
        </div>
        <div class="col">
            <div class="card p-3">
                <h5>Others</h5>
                <h3><?= $count_others ?></h3>
            </div>
        </div>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="mb-3">
        <a href="add_visitor.php" class="btn btn-primary">Add Visitor</a>
        <a href="search.php" class="btn btn-info">Search</a>
        <a href="export_csv.php" class="btn btn-success">Export CSV</a>
    </div>

    <!-- DATE FILTER FORM -->
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-4">
            <label>Start Date</label>
            <input type="date" name="start" value="<?= $startDate ?>" class="form-control">
        </div>

        <div class="col-md-4">
            <label>End Date</label>
            <input type="date" name="end" value="<?= $endDate ?>" class="form-control">
        </div>

        <div class="col-md-4 d-flex align-items-end">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <!-- VISITOR TABLE -->
    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-primary">
                    <tr>
                        <?php
                        function sort_link($col, $label, $currentSort, $currentOrder, $startDate, $endDate) {
                            $arrow = '';
                            $order = 'ASC';
                            if ($currentSort === $col) {
                                if ($currentOrder === 'ASC') {
                                    $arrow = ' ▲';
                                    $order = 'DESC';
                                } else {
                                    $arrow = ' ▼';
                                    $order = 'ASC';
                                }
                            }
                            return "<a href='?start=$startDate&end=$endDate&sort=$col&order=$order'>$label$arrow</a>";
                        }
                        ?>
                        <th><?= sort_link('visitor_name','Name',$sortColumn,$sortOrder,$startDate,$endDate) ?></th>
                        <th><?= sort_link('visit_date','Date',$sortColumn,$sortOrder,$startDate,$endDate) ?></th>
                        <th><?= sort_link('visit_time','Time',$sortColumn,$sortOrder,$startDate,$endDate) ?></th>
                        <th><?= sort_link('contact','Contact',$sortColumn,$sortOrder,$startDate,$endDate) ?></th>
                        <th><?= sort_link('school_office','School/Office',$sortColumn,$sortOrder,$startDate,$endDate) ?></th>
                        <th><?= sort_link('purpose','Purpose',$sortColumn,$sortOrder,$startDate,$endDate) ?></th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($visitors)): ?>
                    <tr>
                        <td colspan="7" class="text-center">No records found.</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($visitors as $v): ?>
                    <tr>
                        <td><?= htmlspecialchars($v['visitor_name']) ?></td>
                        <td><?= strtoupper(date("d M Y", strtotime($v['visit_date']))) ?></td>
                        <td><?= $v['visit_time'] ?></td>
                        <td><?= $v['contact'] ?></td>
                        <td><?= $v['school_office'] ?></td>
                        <td><?= $v['purpose'] ?></td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="edit_visitor.php?id=<?= $v['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete_visitor.php?id=<?= $v['id'] ?>" 
                                   onclick="return confirm('Delete this visitor?')" 
                                   class="btn btn-danger btn-sm">Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
