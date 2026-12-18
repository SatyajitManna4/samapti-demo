<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees Management System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            margin: 0 auto;
        }

        header {
            background-color: #65a4e3;
            padding: 10px 0;
            margin-bottom: 20px;
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            display: inline-block;
        }

        .btn-outline-success {
            border-color: #28a745;
            color: #28a745;
            border-radius: 50px;
        }

        .btn-outline-success:hover {
            background-color: #29302b;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <nav class="navbar navbar-light bg-light">
                <div class="container-fluid">
                    <a class="navbar-brand">EMPLOYEES MANAGEMENT SYSTEM</a>
                        <button class="btn btn-outline-success" type="submit">
                            <a href="./form" class="btn btn-outline-success me-2">Add Employee</a>
                        </button>
                </div>
            </nav>      
        </header>
        <table class="table table-striped" border="2">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Designation</th>
                    <th scope="col">Salary</th>
                    <th scope="col">Access Level</th>
                    <th scope="col">Status</th>
                    <th scope="col">Created At</th>
                </tr>
            </thead>
        </table>
    </div>
</body>
</html>