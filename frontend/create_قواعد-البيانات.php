**create_قواعد-البيانات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/database.php';

// Check if form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if (empty($name) || empty($description)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert data into database
        $sql = "INSERT INTO قواعد_البيانات (name, description) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$name, $description]);

        // Redirect back to list page
        header('Location: list_قواعد-البيانات.php');
        exit;
    }
}

// Include header
require_once '../includes/header.php';

?>

<!-- Create form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-slate-900 mb-4">Create قواعد البيانات</h2>
    <form action="" method="post" class="space-y-4">
        <div>
            <label for="name" class="block text-sm font-medium text-slate-900">Name</label>
            <input type="text" id="name" name="name" class="block w-full p-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-slate-900">Description</label>
            <textarea id="description" name="description" class="block w-full p-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required></textarea>
        </div>
        <button type="submit" class="w-full py-2 px-4 text-sm font-bold text-white bg-indigo-500 rounded-lg hover:bg-indigo-700">Create</button>
    </form>
</div>

<!-- Include footer -->
<?php require_once '../includes/footer.php'; ?>


**create_قواعد-البيانات.js**
javascript
// Get form
const form = document.querySelector('form');

// Add event listener to form submission
form.addEventListener('submit', async (e) => {
    e.preventDefault();

    // Get form data
    const formData = new FormData(form);

    // Send AJAX request
    try {
        const response = await fetch('../backend/قواعد-البيانات.php', {
            method: 'POST',
            body: formData,
        });

        // Check if response is OK
        if (response.ok) {
            // Redirect back to list page
            window.location.href = 'list_قواعد-البيانات.php';
        } else {
            throw new Error('Failed to create قواعد البيانات');
        }
    } catch (error) {
        console.error(error);
    }
});


**Note:** Make sure to replace `../backend/قواعد-البيانات.php` with the actual PHP file that handles the form submission. Also, ensure that the database connection and query are correct.