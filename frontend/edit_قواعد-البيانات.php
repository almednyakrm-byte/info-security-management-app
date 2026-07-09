**edit_قواعد-البيانات.php**

<?php
session_start();

// Validate session
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get record ID from URL
$id = $_GET['id'];

// Fetch existing record details
$record = json_decode(file_get_contents('../backend/قواعد-البيانات.php?id=' . $id), true);

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل قواعد البيانات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-slate-900 text-lg font-bold mb-4">تعديل قواعد البيانات</h2>
        <form id="edit-form" class="space-y-4">
            <div>
                <label for="name" class="text-slate-900">اسم القاعدة</label>
                <input type="text" id="name" name="name" class="w-full p-2 text-slate-900 border border-slate-300 rounded-md" value="<?= $record['name'] ?>">
            </div>
            <div>
                <label for="description" class="text-slate-900">وصف القاعدة</label>
                <textarea id="description" name="description" class="w-full p-2 text-slate-900 border border-slate-300 rounded-md"><?= $record['description'] ?></textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md">حفظ التعديلات</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/قواعد-البيانات.php',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_<?= $_SESSION['mod_slug'] ?>.php';
                        } else {
                            alert('Error: ' + response.message);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**قواعد-البيانات.php (backend)**

<?php
// Validate session
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get record ID from URL
$id = $_GET['id'];

// Fetch existing record details
$record = array();
if ($id) {
    $query = "SELECT * FROM قواعد_البيانات WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        $record = mysqli_fetch_assoc($result);
    }
}

// Update record
if (isset($_POST['name']) && isset($_POST['description'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $query = "UPDATE قواعد_البيانات SET name = '$name', description = '$description' WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        echo json_encode(array('success' => true, 'message' => 'Record updated successfully'));
    } else {
        echo json_encode(array('success' => false, 'message' => 'Error updating record'));
    }
}

// Close database connection
mysqli_close($conn);
?>

Note: This code assumes you have a MySQL database connection established in the `قواعد-البيانات.php` backend file. You should replace the placeholder database connection code with your actual database connection code.