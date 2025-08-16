<?php
// dashboard.php

// --------------------
// Session and Access Control
// --------------------
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: signin.php');
    exit();
}

include('db_connect.php');

// --------------------
// Handle CRUD Operations
// --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        // Check if email already exists
        $email = $_POST['email'];
        $check_email_stmt = $conn->prepare("SELECT id FROM employees WHERE email = ?");
        $check_email_stmt->bind_param("s", $email);
        $check_email_stmt->execute();
        $check_email_stmt->store_result();

        if ($check_email_stmt->num_rows > 0) {
            $error_message = "The email address is already in use. Please use a different email.";
        } else {
            // Add record
            $stmt = $conn->prepare("INSERT INTO employees (first_name, last_name, email, department, position, salary, hire_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssds", $_POST['first_name'], $_POST['last_name'], $_POST['email'], $_POST['department'], $_POST['position'], $_POST['salary'], $_POST['hire_date']);
            $stmt->execute();
            $stmt->close();
        }
        $check_email_stmt->close();
    } elseif (isset($_POST['update'])) {
        // Check if email already exists (excluding current record)
        $email = $_POST['email'];
        $id = $_POST['id'];
        $check_email_stmt = $conn->prepare("SELECT id FROM employees WHERE email = ? AND id != ?");
        $check_email_stmt->bind_param("si", $email, $id);
        $check_email_stmt->execute();
        $check_email_stmt->store_result();

        if ($check_email_stmt->num_rows > 0) {
            $error_message = "The email address '$email' is already in use. Please use a different email.";
        } else {
            // Update record
            $stmt = $conn->prepare("UPDATE employees SET first_name=?, last_name=?, email=?, department=?, position=?, salary=?, hire_date=? WHERE id=?");
            $stmt->bind_param("sssssdsi", $_POST['first_name'], $_POST['last_name'], $_POST['email'], $_POST['department'], $_POST['position'], $_POST['salary'], $_POST['hire_date'], $_POST['id']);
            $stmt->execute();
            $stmt->close();
        }
        $check_email_stmt->close();
    } elseif (isset($_POST['delete'])) {
        // Delete record
        $stmt = $conn->prepare("DELETE FROM employees WHERE id=?");
        $stmt->bind_param("i", $_POST['id']);
        $stmt->execute();
        $stmt->close();
    }
}

// --------------------
// Data Retrieval
// --------------------
$single_employee = null;
if (isset($_GET['view_id'])) {
    // If a view_id is provided, retrieve just that record
    $view_id = filter_input(INPUT_GET, 'view_id', FILTER_VALIDATE_INT);
    if ($view_id) {
        $stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
        $stmt->bind_param("i", $view_id);
        $stmt->execute();
        $result_single = $stmt->get_result();
        $single_employee = $result_single->fetch_assoc();
        $stmt->close();
    }
} else {
    // Otherwise retrieve all records
    $result = $conn->query("SELECT * FROM employees");
    $employees = $result->fetch_all(MYSQLI_ASSOC);
}

include("header.php");
?>
<main class="content">

    <h2>Company Information System</h2>

    <h2>Welcome, <?= htmlspecialchars($_SESSION['user']['username']); ?>!</h2>
    <?php if ($single_employee): ?>
        <!-- Single Record Details Section -->
        <section class="single-record-section">
            <h2>Employee Details</h2>
            <p><strong>ID:</strong> <?= htmlspecialchars($single_employee['id']); ?></p>
            <p><strong>First Name:</strong> <?= htmlspecialchars($single_employee['first_name']); ?></p>
            <p><strong>Last Name:</strong> <?= htmlspecialchars($single_employee['last_name']); ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($single_employee['email']); ?></p>
            <p><strong>Department:</strong> <?= htmlspecialchars($single_employee['department']); ?></p>
            <p><strong>Position:</strong> <?= htmlspecialchars($single_employee['position']); ?></p>
            <p><strong>Salary:</strong> $<?= number_format($single_employee['salary'], 2); ?></p>
            <p><strong>Hire Date:</strong> <?= htmlspecialchars($single_employee['hire_date']); ?></p>
            <a href="dashboard.php" class="back-link">← Back to All Records</a>
        </section>
    <?php else: ?>
        <!-- Full Table Section -->
        <section class="table-section">
            <h2>Employee Records</h2>
            <?php if (isset($error_message)) echo '<p class="error">' . htmlspecialchars($error_message) . '</p>'; ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Salary</th>
                        <th>Hire Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employees as $employee): ?>
                        <tr data-id="<?= $employee['id']; ?>">
                            <td><?= htmlspecialchars($employee['id']); ?></td>
                            <td><?= htmlspecialchars($employee['first_name']); ?></td>
                            <td><?= htmlspecialchars($employee['last_name']); ?></td>
                            <td><?= htmlspecialchars($employee['email']); ?></td>
                            <td><?= htmlspecialchars($employee['department']); ?></td>
                            <td><?= htmlspecialchars($employee['position']); ?></td>
                            <td><?= number_format($employee['salary'], 2); ?></td>
                            <td><?= htmlspecialchars($employee['hire_date']); ?></td>
                            <td>
                                <a href="dashboard.php?view_id=<?= $employee['id']; ?>" class="view-btn">View</a>
                                <button type="button" onclick="editRecord(<?= $employee['id']; ?>)">Edit</button>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?= $employee['id']; ?>">
                                    <button type="submit" name="delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    <?php endif; ?>

    <!-- Add/Update Record Form -->
    <section class="form-section">

        <h2>Add/Update Record</h2>
        <form id="recordForm" method="POST">
            <input type="hidden" id="recordId" name="id">
            <div class="form-group">
                <label for="first_name">First Name</label>
                <input type="text" id="first_name" name="first_name" required>
            </div>
            <div class="form-group">
                <label for="last_name">Last Name</label>
                <input type="text" id="last_name" name="last_name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required value="<?php if (isset($email)) echo htmlspecialchars($email); ?>">
                <?php if (isset($error_message)) echo '<p class="error">' . htmlspecialchars($error_message) . '</p>'; ?>
            </div>
            <div class="form-group">
                <label for="department">Department</label>
                <input type="text" id="department" name="department" required>
            </div>
            <div class="form-group">
                <label for="position">Position</label>
                <input type="text" id="position" name="position" required>
            </div>
            <div class="form-group">
                <label for="salary">Salary</label>
                <input type="number" id="salary" name="salary" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="hire_date">Hire Date</label>
                <input type="date" id="hire_date" name="hire_date" required>
            </div>
            <div class="form-actions">
                <button type="submit" name="add">Add Record</button>
                <button type="submit" name="update">Update Record</button>
                <button type="reset" onclick="clearForm()">Clear Form</button>
            </div>
        </form>
    </section>
</main>


<?php include('footer.php'); ?>
</body>

</html>