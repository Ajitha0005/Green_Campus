<?php
// plantation.php
require_once 'db_connect.php';
include 'header.php';

$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $role != 'student') {
    $tree = $_POST['tree_name'];
    $location = $_POST['location'];
    $date = $_POST['date_planted'];
    $staff_id = $_SESSION['user_id'];

    if (empty($tree) || empty($location) || empty($date)) {
        $error = "All fields are required.";
    }
    else {
        try {
            $stmt = $pdo->prepare("INSERT INTO plantation (tree_name, location, date_planted, staff_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$tree, $location, $date, $staff_id]);
            $message = "Plantation record added successfully.";
        }
        catch (PDOException $e) {
            $error = "Error adding record: " . $e->getMessage();
        }
    }
}
?>

<h2>Tree Plantation Records</h2>

<?php if ($message): ?>
    <div class="success-msg"><?php echo htmlspecialchars($message); ?></div>
<?php
endif; ?>
<?php if ($error): ?>
    <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
<?php
endif; ?>

<?php if ($role != 'student'): ?>
<div class="content-section">
    <h3>Record New Plantation</h3>
    <form method="POST" class="login-container" style="margin: 1rem 0; width: 100%; max-width: 100%;">
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <div class="form-group" style="flex: 1; min-width: 200px;">
                <label for="tree_name">Tree Name</label>
                <input type="text" id="tree_name" name="tree_name" placeholder="e.g. Neem, Banyan" title="Enter the common name of the tree" required>
            </div>
            <div class="form-group" style="flex: 1; min-width: 200px;">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" placeholder="e.g. North Gate, Main Block" title="Enter the specific area where it was planted" required>
            </div>
            <div class="form-group" style="flex: 1; min-width: 200px;">
                <label for="date_planted">Date Planted</label>
                <input type="date" id="date_planted" name="date_planted" value="<?php echo date('Y-m-d'); ?>" title="Select the date of plantation" required>
            </div>
        </div>
        <button type="submit" class="btn">Add Record</button>
    </form>
</div>
<?php
endif; ?>

<div style="margin-top: 2rem;">
    <h3>Plantation History</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Tree Name</th>
                    <th>Location</th>
                    <th>Date Planted</th>
                    <th>Recorded On</th>
                </tr>
            </thead>
            <tbody>
                <?php
try {
    $stmt = $pdo->query("SELECT * FROM plantation ORDER BY date_planted DESC");
    while ($row = $stmt->fetch()) {
        echo "<tr>
                                <td>" . htmlspecialchars($row['tree_name']) . "</td>
                                <td>" . htmlspecialchars($row['location']) . "</td>
                                <td>" . htmlspecialchars($row['date_planted']) . "</td>
                                <td>" . htmlspecialchars($row['created_at']) . "</td>
                              </tr>";
    }
}
catch (PDOException $e) {
    echo "<tr><td colspan='4'>Error: " . $e->getMessage() . "</td></tr>";
}
?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
