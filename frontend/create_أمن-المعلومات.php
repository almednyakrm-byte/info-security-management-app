**create_أمن-المعلومات.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/database.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $risk_level = trim($_POST['risk_level']);
    $mitigation_strategy = trim($_POST['mitigation_strategy']);

    // Check for empty fields
    if (empty($name) || empty($description) || empty($risk_level) || empty($mitigation_strategy)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert data into database
        $sql = "INSERT INTO أمن_المعلومات (name, description, risk_level, mitigation_strategy) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $description, $risk_level, $mitigation_strategy);
        $stmt->execute();
        $stmt->close();

        // Redirect back to list page
        header('Location: list_أمن-المعلومات.php');
        exit;
    }
}

// Include header and navigation
require_once '../includes/header.php';
?>

<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold text-slate-900 mb-4">Create أمن المعلومات</h1>

    <form class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4" method="POST" id="create-form">
        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name:</label>
            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="name" name="name" required>
        </div>

        <div class="mb-4">
            <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description:</label>
            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="description" name="description" required></textarea>
        </div>

        <div class="mb-4">
            <label for="risk_level" class="block text-gray-700 text-sm font-bold mb-2">Risk Level:</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="risk_level" name="risk_level" required>
                <option value="">Select Risk Level</option>
                <option value="Low">Low</option>
                <option value="Medium">Medium</option>
                <option value="High">High</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="mitigation_strategy" class="block text-gray-700 text-sm font-bold mb-2">Mitigation Strategy:</label>
            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="mitigation_strategy" name="mitigation_strategy" required></textarea>
        </div>

        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" name="submit">Create</button>
    </form>
</div>

<?php
// Include footer
require_once '../includes/footer.php';
?>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/أمن-المعلومات.php',
                data: $(this).serialize(),
                success: function(data) {
                    if (data === 'success') {
                        window.location.href = 'list_أمن-المعلومات.php';
                    } else {
                        alert('Error creating record');
                    }
                }
            });
        });
    });
</script>


**backend/أمن-المعلومات.php**

<?php
// Include database connection
require_once '../config/database.php';

// Check if form data has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $risk_level = trim($_POST['risk_level']);
    $mitigation_strategy = trim($_POST['mitigation_strategy']);

    // Insert data into database
    $sql = "INSERT INTO أمن_المعلومات (name, description, risk_level, mitigation_strategy) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $description, $risk_level, $mitigation_strategy);
    $stmt->execute();
    $stmt->close();

    echo 'success';
} else {
    echo 'error';
}
?>