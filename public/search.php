<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";

// Get search query
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

// SORTING PARAMETERS
$sortColumn = $_GET['sort'] ?? 'visit_date';
$sortOrder  = $_GET['order'] ?? 'DESC';
$allowedColumns = ['visitor_name', 'visit_date', 'visit_time', 'contact', 'school_office', 'purpose'];
if (!in_array($sortColumn, $allowedColumns)) $sortColumn = 'visit_date';
$sortOrder = strtoupper($sortOrder) === 'ASC' ? 'ASC' : 'DESC';

// Fetch search results
$stmt = $pdo->prepare("
    SELECT * FROM visitors 
    WHERE visitor_name LIKE ? 
       OR contact LIKE ? 
       OR school_office LIKE ? 
    ORDER BY $sortColumn $sortOrder
");
$like = "%$q%";
$stmt->execute([$like, $like, $like]);
$results = $stmt->fetchAll();
?>

<?php include "../includes/header.php"; ?>

<div class="container">
    <h4>Search Visitors</h4>

    <!-- SEARCH FORM -->
    <form class="row mb-3">
        <div class="col-10">
            <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" 
                   class="form-control" placeholder="Search name, contact, school office..." required>
        </div>
        <div class="col-2">
            <button class="btn btn-primary w-100">Search</button>
        </div>
    </form>

    <a href="index.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

    <!-- VISITOR TABLE -->
    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-primary">
                    <tr>
                        <?php
                        // Helper function for sortable links
                        function sort_link($col, $label, $currentSort, $currentOrder, $q) {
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
                            return "<a href='?q=$q&sort=$col&order=$order'>$label$arrow</a>";
                        }
                        ?>
                        <th><?= sort_link('visitor_name','Name',$sortColumn,$sortOrder,$q) ?></th>
                        <th><?= sort_link('visit_date','Date',$sortColumn,$sortOrder,$q) ?></th>
                        <th><?= sort_link('visit_time','Time',$sortColumn,$sortOrder,$q) ?></th>
                        <th><?= sort_link('contact','Contact',$sortColumn,$sortOrder,$q) ?></th>
                        <th><?= sort_link('school_office','School/Office',$sortColumn,$sortOrder,$q) ?></th>
                        <th><?= sort_link('purpose','Purpose',$sortColumn,$sortOrder,$q) ?></th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($results)): ?>
                        <tr><td colspan="7" class="text-center">No results found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($results as $v): ?>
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
