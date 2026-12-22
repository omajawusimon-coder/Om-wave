<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation | LearnHub</title>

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
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .intro {
            margin-bottom: 30px;
        }

        .intro h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .intro p {
            color: #64748b;
        }

        .navigation-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
        }

        .nav-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }

        .nav-card:hover {
            transform: translateY(-5px);
        }

        .nav-card h3 {
            color: #075985;
            margin-bottom: 10px;
        }

        .nav-card p {
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .nav-card a {
            display: inline-block;
            background: #075985;
            color: white;
            padding: 10px 16px;
            border-radius: 5px;
            text-decoration: none;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }
    </style>
</head>

<body>

    <header>
        <h1>LearnHub</h1>
        <a href="index.php">Home</a>
    </header>

    <main class="container">

        <section class="intro">
            <h2>Explore LearnHub</h2>
            <p>Choose where you want to go and continue your learning journey.</p>
        </section>

        <section class="navigation-grid">

            <div class="nav-card">
                <h3>Home</h3>
                <p>Return to the main LearnHub homepage.</p>
                <a href="index.php">Visit Home</a>
            </div>

            <div class="nav-card">
                <h3>Student Dashboard</h3>
                <p>View your learning dashboard and available courses.</p>
                <a href="dashboard.php">Open Dashboard</a>
            </div>

            <div class="nav-card">
                <h3>HTML Tutorial</h3>
                <p>Learn how to structure web pages using HTML.</p>
                <a href="html.php">Learn HTML</a>
            </div>

            <div class="nav-card">
                <h3>CSS Tutorial</h3>
                <p>Learn how to style and design web pages.</p>
                <a href="css.php">Learn CSS</a>
            </div>

            <div class="nav-card">
                <h3>Code Editor</h3>
                <p>Write and test your HTML, CSS and JavaScript code.</p>
                <a href="editor.php">Open Editor</a>
            </div>

            <div class="nav-card">
                <h3>Exercises</h3>
                <p>Test your knowledge through practical questions.</p>
                <a href="exercise.php">Start Exercises</a>
            </div>

            <div class="nav-card">
                <h3>My Profile</h3>
                <p>View and edit your student profile.</p>
                <a href="profile.php">View Profile</a>
            </div>

            <div class="nav-card">
                <h3>Login</h3>
                <p>Open the student login interface.</p>
                <a href="login.php">Login</a>
            </div>

            <div class="nav-card">
                <h3>Register</h3>
                <p>Open the student registration interface.</p>
                <a href="register.php">Register</a>
            </div>

        </section>

    </main>

    <footer>
        &copy; 2026 LearnHub. All Rights Reserved.
    </footer>

</body>
</html>