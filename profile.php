<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | LearnHub</title>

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
            background: #172554;
            color: white;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h1 {
            font-size: 25px;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            color: #93c5fd;
        }

        .container {
            max-width: 650px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .profile-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        .avatar {
            width: 85px;
            height: 85px;
            background: #075985;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 32px;
            margin: 0 auto 15px;
        }

        h2 {
            text-align: center;
            margin-bottom: 8px;
        }

        .description {
            text-align: center;
            color: #64748b;
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-weight: bold;
            margin: 17px 0 7px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus {
            outline: 2px solid #38bdf8;
            border-color: #075985;
        }

        button {
            width: 100%;
            background: #075985;
            color: white;
            border: none;
            padding: 13px;
            border-radius: 6px;
            margin-top: 25px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #0369a1;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #075985;
            text-decoration: none;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media(max-width: 600px) {
            header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <header>
        <h1>LearnHub</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="html.php">HTML</a>
            <a href="css.php">CSS</a>
            <a href="editor.php">Code Editor</a>
            <a href="exercise.php">Exercises</a>
            <a href="profile.php">Profile</a>
        </nav>
    </header>

    <main class="container">

        <div class="profile-card">

            <div class="avatar" id="avatar">S</div>

            <h2>Student Profile</h2>

            <p class="description">
                Manage your personal information.
            </p>

            <form id="profileForm">

                <label for="fullName">Full Name</label>
                <input type="text" id="fullName"
                       value="Student Name" required>

                <label for="email">Email Address</label>
                <input type="email" id="email"
                       value="student@example.com" required>

                <label for="username">Username</label>
                <input type="text" id="username"
                       value="student01" required>

                <label for="goal">Learning Goal</label>
                <input type="text" id="goal"
                       value="Become a Web Developer">

                <button type="submit">Save Changes</button>

            </form>

            <a href="dashboard.php" class="back">
                Return to Dashboard
            </a>

        </div>

    </main>

    <footer>
        © 2026 LearnHub. All Rights Reserved.
    </footer>

    <script>
        const fullName = document.getElementById("fullName");
        const avatar = document.getElementById("avatar");

        fullName.addEventListener("input", function() {
            avatar.textContent =
                fullName.value.trim().charAt(0).toUpperCase() || "S";
        });

        document.getElementById("profileForm").addEventListener("submit", function(event) {
            event.preventDefault();

            alert("Profile updated for this demonstration. Changes are not permanently saved.");
        });
    </script>

</body>
</html>