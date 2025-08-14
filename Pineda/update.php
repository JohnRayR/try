<?php
require "db_connect.php";
$id = $_GET["id"];

$sql = "SELECT * FROM library WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$firstName = $row["firstName"];
$lastName = $row["lastName"];
$borrowed = $row["borrowed"];
$date = $row["date"];
$contact = $row["contact"];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Borrower</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f4f1e1] flex items-center justify-center min-h-screen font-sans">
    <div class="bg-white max-w-md w-full p-6 rounded-lg shadow-lg">
        <h1 class="text-xl font-bold text-center text-[#7b6c3a] mb-4">Update Library Borrower</h1>
        <form action="edit.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $id; ?>">

            <div class="mb-4">
                <label for="firstName" class="block text-[#7b6c3a] font-medium mb-1">First Name</label>
                <input type="text" id="firstName" name="firstName" value="<?= $firstName; ?>" required
                    class="w-full px-3 py-2 border rounded bg-[#f4f1e1] text-sm border-[#d8c79d] focus:outline-none focus:ring-2 focus:ring-[#a49363]">
            </div>

            <div class="mb-4">
                <label for="lastName" class="block text-[#7b6c3a] font-medium mb-1">Last Name</label>
                <input type="text" id="lastName" name="lastName" value="<?= $lastName; ?>" required
                    class="w-full px-3 py-2 border rounded bg-[#f4f1e1] text-sm border-[#d8c79d] focus:outline-none focus:ring-2 focus:ring-[#a49363]">
            </div>

            <div class="mb-4">
                <label for="borrowed" class="block text-[#7b6c3a] font-medium mb-1">Borrowed Book</label>
                <input type="text" id="borrowed" name="borrowed" value="<?= $borrowed; ?>" required
                    class="w-full px-3 py-2 border rounded bg-[#f4f1e1] text-sm border-[#d8c79d] focus:outline-none focus:ring-2 focus:ring-[#a49363]">
            </div>

            <div class="mb-4">
                <label for="date" class="block text-[#7b6c3a] font-medium mb-1">New Due Date</label>
                <input type="text" id="date" name="date" value="<?= $date; ?>" required
                    class="w-full px-3 py-2 border rounded bg-[#f4f1e1] text-sm border-[#d8c79d] focus:outline-none focus:ring-2 focus:ring-[#a49363]">
            </div>

            <div class="mb-4">
                <label for="contact" class="block text-[#7b6c3a] font-medium mb-1">Contact</label>
                <input type="text" id="contact" name="contact" value="<?= $contact; ?>" required
                    class="w-full px-3 py-2 border rounded bg-[#f4f1e1] text-sm border-[#d8c79d] focus:outline-none focus:ring-2 focus:ring-[#a49363]">
            </div>

            <div class="mb-4">
                <label for="profilePicture" class="block text-[#7b6c3a] font-medium mb-1">Profile Picture</label>
                <input type="file" id="profilePicture" name="profilePicture"
                    class="w-full px-3 py-2 border rounded text-sm border-[#d8c79d]">
            </div>

            <div class="flex justify-between items-center">
                <a href="index.php" class="text-[#7b6c3a] hover:text-[#8a7d54] text-sm">Back to List</a>
                <button type="submit"
                    class="bg-[#a49363] hover:bg-[#8a7d54] text-white px-4 py-2 rounded text-sm">Update</button>
            </div>
        </form>
    </div>
</body>

</html>
