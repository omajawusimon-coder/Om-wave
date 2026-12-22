<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML Exercises - LearnHub</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #eaf2f8;
            color: #263238;
        }

        nav {
            background: #172554;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav h2 {
            color: white;
            margin: 0;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-links a:hover {
            color: #93c5fd;
        }

        .container {
            max-width: 850px;
            margin: 30px auto;
            padding: 0 15px;
        }

        header {
            text-align: center;
            margin-bottom: 30px;
        }

        header h1 {
            color: #183b56;
        }

        .question {
            background: white;
            padding: 22px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .question h3 {
            margin-top: 0;
        }

        .option {
            display: block;
            background: #f0f4f7;
            padding: 13px;
            margin: 10px 0;
            border-radius: 6px;
            cursor: pointer;
        }

        .option:hover {
            background: #dceaf3;
        }

        .option input {
            margin-right: 10px;
        }

        button {
            background: #087f8c;
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            margin: 10px 5px 10px 0;
        }

        button:hover {
            background: #05636d;
        }

        #result {
            display: none;
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-top: 25px;
        }

        .correct {
            color: green;
            font-weight: bold;
        }

        .wrong {
            color: red;
            font-weight: bold;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media(max-width: 600px) {
            nav {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<nav>
    <h2>LearnHub</h2>

    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="html.php">HTML</a>
        <a href="css.php">CSS</a>
        <a href="editor.php">Code Editor</a>
        <a href="exercise.php">Exercises</a>
        <a href="profile.php">Profile</a>
    </div>
</nav>

<div class="container">

    <header>
        <h1>HTML Exercises</h1>
        <p>Test your understanding of HTML with these questions.</p>
        <strong>Number of questions: 5</strong>
    </header>

    <form id="quizForm">

        <div class="question">
            <h3>1. What does HTML stand for?</h3>

            <label class="option">
                <input type="radio" name="q1" value="a">
                HyperText Markup Language
            </label>

            <label class="option">
                <input type="radio" name="q1" value="b">
                HighText Machine Language
            </label>

            <label class="option">
                <input type="radio" name="q1" value="c">
                HyperTool Markup Language
            </label>
        </div>

        <div class="question">
            <h3>2. Which tag creates the largest heading?</h3>

            <label class="option">
                <input type="radio" name="q2" value="a">
                &lt;h6&gt;
            </label>

            <label class="option">
                <input type="radio" name="q2" value="b">
                &lt;h1&gt;
            </label>

            <label class="option">
                <input type="radio" name="q2" value="c">
                &lt;head&gt;
            </label>
        </div>

        <div class="question">
            <h3>3. Which tag is used to create a paragraph?</h3>

            <label class="option">
                <input type="radio" name="q3" value="a">
                &lt;h1&gt;
            </label>

            <label class="option">
                <input type="radio" name="q3" value="b">
                &lt;body&gt;
            </label>

            <label class="option">
                <input type="radio" name="q3" value="c">
                &lt;p&gt;
            </label>
        </div>

        <div class="question">
            <h3>4. Which tag is used to insert an image?</h3>

            <label class="option">
                <input type="radio" name="q4" value="a">
                &lt;image&gt;
            </label>

            <label class="option">
                <input type="radio" name="q4" value="b">
                &lt;img&gt;
            </label>

            <label class="option">
                <input type="radio" name="q4" value="c">
                &lt;picture&gt;
            </label>
        </div>

        <div class="question">
            <h3>5. Which tag creates a hyperlink?</h3>

            <label class="option">
                <input type="radio" name="q5" value="a">
                &lt;a&gt;
            </label>

            <label class="option">
                <input type="radio" name="q5" value="b">
                &lt;linktext&gt;
            </label>

            <label class="option">
                <input type="radio" name="q5" value="c">
                &lt;href&gt;
            </label>
        </div>

        <button type="submit">Submit Answers</button>
        <button type="reset" onclick="resetQuiz()">Retake Quiz</button>

    </form>

    <div id="result"></div>

</div>

<footer>
    © 2026 LearnHub. All Rights Reserved.
</footer>

<script>
    const correctAnswers = {
        q1: "a",
        q2: "b",
        q3: "c",
        q4: "b",
        q5: "a"
    };

    document.getElementById("quizForm").addEventListener("submit", function(event) {
        event.preventDefault();

        let score = 0;
        let resultHTML = "<h2>Your Quiz Results</h2>";

        for (let question in correctAnswers) {
            const selected = document.querySelector(
                'input[name="' + question + '"]:checked'
            );

            const questionNumber = question.replace("q", "");

            if (selected && selected.value === correctAnswers[question]) {
                score++;

                resultHTML += '<p class="correct">Question ' +
                    questionNumber + ': Correct!</p>';
            } else {
                resultHTML += '<p class="wrong">Question ' +
                    questionNumber + ': Incorrect. Correct answer: ' +
                    correctAnswers[question].toUpperCase() + '</p>';
            }
        }

        resultHTML += "<h3>Your score: " + score + " / 5</h3>";

        if (score === 5) {
            resultHTML += "<p>Excellent! You got everything correct.</p>";
        } else {
            resultHTML += "<p>Keep practising. You can retake the quiz.</p>";
        }

        const result = document.getElementById("result");
        result.innerHTML = resultHTML;
        result.style.display = "block";

        result.scrollIntoView({ behavior: "smooth" });
    });

    function resetQuiz() {
        document.getElementById("result").style.display = "none";
    }
</script>

</body>
</html>