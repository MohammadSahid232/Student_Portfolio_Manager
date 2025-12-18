<!DOCTYPE html>
<html>
<head>
    <title>Student Portfolio Manager</title>
    <style>
        /* General body styling */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f7fa;
            color: #333;
        }

        /* Header */
        header {
            background-color: #4CAF50;
            color: white;
            padding: 20px 40px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        header h2 {
            margin: 0;
            font-size: 2em;
        }

        /* Navigation */
        nav {
            display: flex;
            justify-content: center;
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        nav a {
            color: #333;
            text-decoration: none;
            padding: 15px 20px;
            transition: 0.3s;
            font-weight: bold;
        }

        nav a:hover {
            background-color: #4CAF50;
            color: white;
            border-radius: 5px;
        }

        /* Container */
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* Forms */
        form input[type="text"],
        form input[type="email"],
        form input[type="file"],
        form input[type="number"] {
            width: 100%;
            padding: 10px 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: 0.3s;
        }

        form input:focus {
            border-color: #4CAF50;
            outline: none;
        }

        form button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: 0.3s;
        }

        form button:hover {
            background-color: #45a049;
        }

        /* Messages */
        .error { color: #e74c3c; font-weight: bold; }
        .success { color: #27ae60; font-weight: bold; }

        /* Student card */
        .student-card {
            background: #f9f9f9;
            padding: 15px 20px;
            margin-bottom: 15px;
            border-left: 5px solid #4CAF50;
            border-radius: 5px;
        }

        .student-card strong {
            color: #333;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 15px;
            background: #f4f7fa;
            color: #666;
            margin-top: 30px;
            font-size: 0.9em;
        }
    </style>
</head>
<body>

<header>
    <h2>Student Portfolio Manager</h2>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="add-student.php">Add Student</a>
    <a href="upload.php">Upload Portfolio</a>
    <a href="students.php">View Students</a>
</nav>
