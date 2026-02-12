<?php
// waste.php
require_once 'db_connect.php';
include 'header.php';

$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $role != 'student') {
    $date = $_POST['record_date'];
    $dry = $_POST['dry_waste_kg'];
    $wet = $_POST['wet_waste_kg'];
    $staff_id = $_SESSION['user_id'];

    if (empty($date) || empty($dry) || empty($wet)) {
        $error = "All fields are required.";
    }
    else {
        try {
            $stmt = $pdo->prepare("INSERT INTO waste_management (record_date, dry_waste_kg, wet_waste_kg, staff_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$date, $dry, $wet, $staff_id]);
            $message = "Waste record added successfully.";
        }
        catch (PDOException $e) {
            $error = "Error adding record: " . $e->getMessage();
        }
    }
}
?>

<h2>Waste Management</h2>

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
    <h3>Log Waste Collection</h3>
    <form method="POST" class="login-container" style="margin: 1rem 0; width: 100%; max-width: 100%;">
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <div class="form-group" style="flex: 1; min-width: 200px;">
                <label for="record_date">Date</label>
                <input type="date" id="record_date" name="record_date" value="<?php echo date('Y-m-d'); ?>" title="Select the date of collection" required>
            </div>
            <div class="form-group" style="flex: 1; min-width: 200px;">
                <label for="dry_waste_kg">Dry Waste (kg)</label>
                <input type="number" step="0.1" id="dry_waste_kg" name="dry_waste_kg" title="Enter weight of dry waste in kilograms" required>
            </div>
            <div class="form-group" style="flex: 1; min-width: 200px;">
                <label for="wet_waste_kg">Wet Waste (kg)</label>
                <input type="number" step="0.1" id="wet_waste_kg" name="wet_waste_kg" title="Enter weight of wet waste in kilograms" required>
            </div>
        </div>
        <button type="submit" class="btn">Add Record</button>
    </form>
</div>
<?php
endif; ?>

<div style="margin-top: 2rem;">
    <h3>Waste Collection Logs</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Dry Waste (kg)</th>
                    <th>Wet Waste (kg)</th>
                    <th>Total (kg)</th>
                </tr>
            </thead>
            <tbody>
                <?php
try {
    $stmt = $pdo->query("SELECT *, (dry_waste_kg + wet_waste_kg) as total FROM waste_management ORDER BY record_date DESC");
    while ($row = $stmt->fetch()) {
        echo "<tr>
                                <td>" . htmlspecialchars($row['record_date']) . "</td>
                                <td>" . htmlspecialchars($row['dry_waste_kg']) . "</td>
                                <td>" . htmlspecialchars($row['wet_waste_kg']) . "</td>
                                <td>" . htmlspecialchars($row['total']) . "</td>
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
