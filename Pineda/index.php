<?php
require "db_connect.php";
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$records_per_page = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $records_per_page;

$sql = "SELECT COUNT(id) FROM library";
$result = $conn->query($sql);
$row = $result->fetch_row();
$total_records = $row[0];
$total_pages = ceil($total_records / $records_per_page);

$search = isset($_GET['search']) ? $_GET['search'] : '';

if ($search) {
    $sql = "SELECT * FROM library
    WHERE firstName LIKE '%$search%' OR lastName LIKE '%$search%' OR
    borrowed LIKE '%$search%'
    LIMIT $start, $records_per_page";
} else {
    $sql = "SELECT * FROM library
    LIMIT $start, $records_per_page";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #f4f1e1; /* Khaki-like background color */
        }

        h1 {
            color: #7b6c3a; /* Dark brownish khaki color for title */
        }

        .custom-btn-primary {
            background-color: #a49363; /* Khaki-ish button color */
            color: white;
        }

        .custom-btn-primary:hover {
            background-color: #8a7d54; /* Darker khaki */
        }

        .table-header {
            background-color: #c5b88a; /* Slightly darker khaki */
            color: white;
        }
    </style>
</head>

<body class="font-sans">

    <!-- Navbar with logo, search, and logout -->
    <nav class="bg-[#d8c79d] flex items-center px-4 py-3">
        <!-- Logo -->
        <a class="flex items-center" href="#">
            <img src="logo.png" alt="Library Logo" class="w-20 h-20 rounded-full object-cover">
        </a>

        <!-- Search Bar -->
        <form class="ml-auto flex items-center gap-2" action="index.php" method="get">
            <input type="text" name="search" class="form-input px-4 py-2 rounded border" placeholder="Search Borrowers" required>
            <button type="submit" class="custom-btn-primary px-4 py-2 rounded">Search</button>
        </form>

        <!-- Logout -->
        <form action="logout.php" method="POST" class="ml-4">
            <button type="submit" class="flex items-center px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-10V5m0 6H3" />
                </svg>
                Logout
            </button>
        </form>
    </nav>

    <div class="container mx-auto my-8">
        <h1 class="text-center text-3xl font-bold mb-6">Library Borrower List</h1>

        <div class="flex justify-between mb-4">
            <a href="create.php" class="custom-btn-primary px-4 py-2 rounded">Add Borrower</a>
        </div>

        <div class="overflow-x-auto">
            <table class="table-auto w-full border-collapse border border-gray-200 text-center">
                <thead class="table-header">
                    <tr>
                        <th class="border border-gray-200 px-4 py-2">ID</th>
                        <th class="border border-gray-200 px-4 py-2">First Name</th>
                        <th class="border border-gray-200 px-4 py-2">Last Name</th>
                        <th class="border border-gray-200 px-4 py-2">Borrowed Book</th>
                        <th class="border border-gray-200 px-4 py-2">Due Date</th>
                        <th class="border border-gray-200 px-4 py-2">Contact</th>
                        <th class="border border-gray-200 px-4 py-2">Profile</th>
                        <th class="border border-gray-200 px-4 py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows >= 0) {
                        $count = 1 + $start;
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                            <td class='border border-gray-200 px-4 py-2'>" . $count . "</td>
                            <td class='border border-gray-200 px-4 py-2'>" . htmlspecialchars($row['firstName']) . "</td>
                            <td class='border border-gray-200 px-4 py-2'>" . htmlspecialchars($row['lastName']) . "</td>
                            <td class='border border-gray-200 px-4 py-2'>" . htmlspecialchars($row['borrowed']) . "</td>
                            <td class='border border-gray-200 px-4 py-2'>" . htmlspecialchars($row['date']) . "</td>
                            <td class='border border-gray-200 px-4 py-2'>" . htmlspecialchars($row['contact']) . "</td>
                            <td class='border border-gray-200 px-4 py-2'><img src='" . htmlspecialchars($row['profilePicture']) . "' alt='Profile' class='w-12 h-12 object-cover rounded'></td>
                            <td class='border border-gray-200 px-4 py-2'>
                                <a href='update.php?id=" . $row['id'] . "' class='px-2 py-1 bg-yellow-500 text-white rounded'>Update</a>
                                <a href='delete.php?id=" . $row['id'] . "' class='px-2 py-1 bg-red-500 text-white rounded' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                            </td>
                        </tr>";
                            $count++;
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <nav class="mt-4">
            <ul class="flex justify-center gap-2">
                <?php
                for ($i = 1; $i <= $total_pages; $i++) {
                    echo "<li><a href='index.php?page=$i' class='px-3 py-1 border border-gray-300 rounded hover:bg-gray-200'>$i</a></li>";
                }
                ?>
            </ul>
        </nav>
    </div>

</body>
</html>
