<?php
// energy.php
require_once 'db_connect.php';
include 'header.php';

$message = "";
$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $role != 'student') {
    $month = $_POST['usage_month'];
    $electricity = $_POST['electricity_units'];
    $water = $_POST['water_usage'];
    $staff_id = $_SESSION['user_id'];

    if (empty($month) || empty($electricity) || empty($water)) {
        $error = "All fields are required.";
    }
    else {
        try {
            $stmt = $pdo->prepare("INSERT INTO energy_usage (usage_month, electricity_units, water_usage, staff_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$month, $electricity, $water, $staff_id]);
            $message = "Energy record added successfully.";
        }
        catch (PDOException $e) {
            $error = "Error adding record: " . $e->getMessage();
        }
    }
}
?>

<h2>Energy Usage Management</h2>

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
    <h3>Add New Record</h3>
    <form method="POST" class="login-container" style="margin: 1rem 0; width: 100%; max-width: 100%;">
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <div class="form-group" style="flex: 1; min-width: 200px;">
                <label for="usage_month">Month</label>
                <input type="month" id="usage_month" name="usage_month" title="Select the month for this report" required>
            </div>
            <div class="form-group" style="flex: 1; min-width: 200px;">
                <label for="electricity_units">Electricity (Units)</label>
                <input type="number" step="0.01" id="electricity_units" name="electricity_units" title="Enter total electricity units consumed" required>
            </div>
            <div class="form-group" style="flex: 1; min-width: 200px;">
                <label for="water_usage">Water Usage (Litres/m³)</label>
                <input type="number" step="0.01" id="water_usage" name="water_usage" title="Enter total water usage in Litres or Cubic Meters" required>
            </div>
        </div>
        <button type="submit" class="btn">Add Record</button>
    </form>
</div>
<?php
endif; ?>

<div style="margin-top: 2rem;">
    <h3>Historical Energy Records</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Electricity (Units)</th>
                    <th>Water Usage</th>
                    <th>Date Recorded</th>
                </tr>
            </thead>
            <tbody>
                <?php
try {
    $stmt = $pdo->query("SELECT * FROM energy_usage ORDER BY usage_month DESC");
    while ($row = $stmt->fetch()) {
        echo "<tr>
                                <td>" . htmlspecialchars($row['usage_month']) . "</td>
                                <td>" . htmlspecialchars($row['electricity_units']) . "</td>
                                <td>" . htmlspecialchars($row['water_usage']) . "</td>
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
