<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | LearnHub</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #075985;
            color: white;
            padding: 18px 5%;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .top h1 {
            font-size: 25px;
        }

        .top a {
            color: white;
            text-decoration: none;
        }

        nav {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .welcome {
            padding: 35px 7%;
        }

        .welcome h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #64748b;
        }

        .dashboard {
            padding: 0 7% 40px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .card h3 {
            color: #64748b;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .card strong {
            font-size: 28px;
            color: #075985;
        }

        .courses {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        .courses h2 {
            margin-bottom: 20px;
        }

        .course {
            padding: 18px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .course:last-child {
            border-bottom: none;
        }

        .course h3 {
            margin-bottom: 8px;
        }

        .course p {
            color: #64748b;
            margin-bottom: 12px;
        }

        .course a {
            display: inline-block;
            background: #075985;
            color: white;
            padding: 9px 16px;
            border-radius: 5px;
            text-decoration: none;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }

        @media (max-width: 600px) {
            nav {
                gap: 12px;
            }

            .welcome h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    <header>

        <div class="top">
            <h1>LearnHub</h1>
            <a href="index.php">Home</a>
        </div>

        <nav>
            <a href="index.php">Home</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="html.php">HTML</a>
            <a href="css.php">CSS</a>
            <a href="editor.php">Code Editor</a>
            <a href="exercise.php">Exercises</a>
            <a href="profile.php">Profile</a>
            <a href="navigation.php">Explore</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>

    </header>

    <section class="welcome">
        <h2>Welcome to Your Dashboard!</h2>
        <p>Continue learning and build your skills one lesson at a time.</p>
    </section>

    <main class="dashboard">

        <div class="cards">

            <div class="card">
                <h3>Available Courses</h3>
                <strong>2</strong>
            </div>

            <div class="card">
                <h3>Completed Courses</h3>
                <strong>0</strong>
            </div>

            <div class="card">
                <h3>Learning Progress</h3>
                <strong>0%</strong>
            </div>

        </div>

        <section class="courses">

            <h2>My Learning</h2>

            <div class="course">
                <h3>HTML Tutorial</h3>
                <p>Learn how to structure websites using HTML.</p>
                <a href="html.php">Start Learning</a>
            </div>

            <div class="course">
                <h3>CSS Tutorial</h3>
                <p>Learn how to style and design beautiful websites.</p>
                <a href="css.php">Start Learning</a>
            </div>

        </section>

    </main>

    <footer>
        &copy; 2026 LearnHub. All Rights Reserved.
    </footer>

</body>
</html>