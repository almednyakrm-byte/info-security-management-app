<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تطبيق إدارة أمن المعلومات للشركات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">تطبيق إدارة أمن المعلومات للشركات</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">مرحباً <?php echo $_SESSION['username']; ?></h2>
            <p>إدارة أمن المعلومات للشركات</p>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-slate-800 p-4 rounded">
                    <h3 class="text-lg font-bold mb-2">أمن المعلومات</h3>
                    <p id="info-security-stat"></p>
                </div>
                <div class="bg-slate-800 p-4 rounded">
                    <h3 class="text-lg font-bold mb-2">أدوار المستخدمين</h3>
                    <p id="user-roles-stat"></p>
                </div>
                <div class="bg-slate-800 p-4 rounded">
                    <h3 class="text-lg font-bold mb-2">قواعد البيانات</h3>
                    <p id="database-stat"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">روابط سريعة</h2>
            <ul class="list-disc list-inside">
                <li><a href="info-security.php" class="text-indigo-500 hover:text-indigo-700">أمن المعلومات</a></li>
                <li><a href="user-roles.php" class="text-indigo-500 hover:text-indigo-700">أدوار المستخدمين</a></li>
                <li><a href="database.php" class="text-indigo-500 hover:text-indigo-700">قواعد البيانات</a></li>
            </ul>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('info-security-stat').innerText = data.infoSecurityStat;
                document.getElementById('user-roles-stat').innerText = data.userRolesStat;
                document.getElementById('database-stat').innerText = data.databaseStat;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a PHP backend with an API endpoint at `/api/stats` that returns a JSON object with the stats data. You'll need to replace this with your actual API endpoint and data structure.

The JavaScript code uses the `fetch` API to make a GET request to the `/api/stats` endpoint and then updates the HTML elements with the received data.

Note that this code uses Tailwind CSS for styling, and the color palette is set to `slate-900` and `indigo-500` as requested. The layout is designed to look premium with a glassmorphism effect.