**edit_أدوار-المستخدمين.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$existingRecord = json_decode(file_get_contents('../backend/أدوار-المستخدمين.php?id=' . $id), true);

// Check if record exists
if (empty($existingRecord)) {
    echo 'Error: Record not found.';
    exit;
}

// Set page title and content
$pageTitle = 'تعديل أدوار المستخدمين';
$pageContent = '
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-8">
        <h1 class="text-3xl font-bold mb-4 text-slate-900">' . $pageTitle . '</h1>
        <form id="edit-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-slate-700">اسم الدور</label>
                <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-slate-400 border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" value="' . $existingRecord['name'] . '">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-slate-700">وصف الدور</label>
                <textarea id="description" name="description" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-slate-400 border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" rows="4">' . $existingRecord['description'] . '</textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">حفظ التغييرات</button>
        </form>
    </div>
';

// Include JavaScript file
include 'edit_أدوار-المستخدمين.js';
?>


**edit_أدوار-المستخدمين.js**
javascript
// Fetch existing record details via GET
fetch('../backend/أدوار-المستخدمين.php?id=' + <?php echo $id; ?>)
    .then(response => response.json())
    .then(data => {
        // Populate form fields
        document.getElementById('name').value = data.name;
        document.getElementById('description').value = data.description;
    })
    .catch(error => console.error('Error:', error));

// Handle form submission
document.getElementById('edit-form').addEventListener('submit', event => {
    event.preventDefault();

    // Get form data
    const formData = new FormData(document.getElementById('edit-form'));

    // Send PUT request to backend
    fetch('../backend/أدوار-المستخدمين.php', {
        method: 'PUT',
        body: formData,
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Redirect to list page
            window.location.href = 'list_أدوار-المستخدمين.php';
        } else {
            console.error('Error:', data.message);
        }
    })
    .catch(error => console.error('Error:', error));
});


**backend/أدوار-المستخدمين.php**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    echo json_encode(array('error' => 'ID not set'));
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Check if record exists
$record = get_record($id);

if (empty($record)) {
    echo json_encode(array('error' => 'Record not found'));
    exit;
}

// Update record
update_record($id, $_POST);

// Return success message
echo json_encode(array('success' => true));
exit;

function get_record($id) {
    // Database query to get record
    // ...
}

function update_record($id, $data) {
    // Database query to update record
    // ...
}
?>

Note: This code assumes that you have a `get_record` and `update_record` functions in your backend PHP file that handle database queries to retrieve and update the record. You should replace these functions with your actual database code.