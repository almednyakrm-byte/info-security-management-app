**create_أدوار-المستخدمين.php**

<?php
// Session validation
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
require_once 'header.php';
require_once 'navigation.php';

// Form data
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];

    // Validation
    if (empty($name) || empty($description)) {
        $error = 'Please fill all fields';
    } else {
        // Insert data into database
        $sql = "INSERT INTO أدوار_المستخدمين (name, description) VALUES ('$name', '$description')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            $success = 'Record added successfully';
            header('Location: list_أدوار-المستخدمين.php');
            exit;
        } else {
            $error = 'Error adding record';
        }
    }
}

// Form
?>

<div class="container mx-auto p-4 pt-6">
    <div class="bg-white rounded-lg shadow-md p-4">
        <h2 class="text-slate-900 font-bold text-lg mb-4">إضافة أدوار المستخدمين</h2>
        <form id="create-form" method="post">
            <div class="mb-4">
                <label for="name" class="text-slate-900 font-bold">اسم الأدور</label>
                <input type="text" id="name" name="name" class="w-full p-2 mb-2 border border-slate-300 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="description" class="text-slate-900 font-bold">وصف الأدور</label>
                <textarea id="description" name="description" class="w-full p-2 mb-2 border border-slate-300 rounded-lg" required></textarea>
            </div>
            <button type="submit" name="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">إضافة</button>
        </form>
        <?php if (isset($error)) : ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 mt-4" role="alert">
                <?= $error ?>
            </div>
        <?php endif; ?>
        <?php if (isset($success)) : ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 mt-4" role="alert">
                <?= $success ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/أدوار-المستخدمين.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        window.location.href = 'list_أدوار-المستخدمين.php';
                    } else {
                        $('#error').html(response.error);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
require_once 'footer.php';
?>


**backend/أدوار-المستخدمين.php**

<?php
// Database connection
$conn = mysqli_connect('localhost', 'username', 'password', 'database');

// Check connection
if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

// Form data
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];

    // Insert data into database
    $sql = "INSERT INTO أدوار_المستخدمين (name, description) VALUES ('$name', '$description')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo json_encode(['success' => 'Record added successfully']);
    } else {
        echo json_encode(['error' => 'Error adding record']);
    }
}

// Close connection
mysqli_close($conn);
?>