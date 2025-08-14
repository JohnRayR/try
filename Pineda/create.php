<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Transaction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f1e1; /* Light khaki background */
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 600px;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #5e4b3d; /* Dark brownish khaki */
            margin-bottom: 20px;
        }

        .form-control {
            border-radius: 5px;
            border: 1px solid #d8c79d; /* Light khaki border */
        }

        .btn-primary {
            background-color: #a49363;
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background-color: #8a7d54;
        }

        .page-link {
            color: #a49363;
        }

        .page-link:hover {
            color: white;
            background-color: #8a7d54;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h1>Add Transaction</h1>
        <form action="insert.php" method="POST" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="firstName" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="firstName" name="firstName" required>
                </div>

                <div class="col-md-6">
                    <label for="lastName" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="lastName" name="lastName" required>
                </div>
            </div>

            <div class="mb-3 mt-3">
                <label for="borrowed" class="form-label">Book Title</label>
                <input type="text" class="form-control" id="borrowed" name="borrowed" required>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="date" class="form-label">Date to Return</label>
                    <input type="date" class="form-control" id="date" name="date" required>
                </div>

                <div class="col-md-6">
                    <label for="contact" class="form-label">Contact</label>
                    <input type="tel" class="form-control" id="contact" name="contact" required>
                </div>
            </div>

            <div class="mb-3 mt-3">
                <label for="profilePicture" class="form-label">Profile Picture</label>
                <input type="file" class="form-control" id="profilePicture" name="profilePicture" required>
            </div>

            <div class="d-grid mt-4">
                <button type="submit" name="submit" class="btn btn-primary">Create Account</button>
            </div>

            <div class="text-center mt-3">
                <a href="index.php" class="page-link">View Member List</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
