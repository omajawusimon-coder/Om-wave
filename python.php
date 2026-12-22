<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Python Tutorial - LearnHub</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #eef3f8;
            color: #263238;
        }

        header {
            background: #172b4d;
            color: white;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .layout {
            display: flex;
        }

        aside {
            width: 230px;
            min-height: 100vh;
            background: white;
            padding: 25px 15px;
        }

        aside h3 {
            margin-bottom: 15px;
        }

        aside a {
            display: block;
            padding: 12px;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
        }

        aside a:hover {
            background: #d9f3ed;
            color: #087c65;
        }

        main {
            flex: 1;
            padding: 30px;
            max-width: 1100px;
        }

        .lesson {
            background: white;
            padding: 25px;
            margin-bottom: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #00000010;
        }

        h1, h2 {
            margin-bottom: 15px;
        }

        p {
            line-height: 1.7;
            margin-bottom: 12px;
        }

        pre {
            background: #172b4d;
            color: white;
            padding: 20px;
            border-radius: 7px;
            overflow-x: auto;
            margin: 15px 0;
        }

        .example {
            background: #e2f4f0;
            padding: 15px;
            border-left: 4px solid #159b7c;
            margin-top: 15px;
        }

        button {
            background: #159bce;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background: #087ca8;
        }

        .quiz-result {
            margin-top: 15px;
            font-weight: bold;
        }

        @media (max-width: 700px) {
            .layout {
                flex-direction: column;
            }

            aside {
                width: 100%;
                min-height: auto;
            }

            main {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>LearnHub</h2>
    <a href="index.php">Back to Home</a>
</header>

<div class="layout">

    <aside>
        <h3>Python Tutorial</h3>
        <a href="#intro">Introduction</a>
        <a href="#syntax">Python Syntax</a>
        <a href="#variables">Variables</a>
        <a href="#datatypes">Data Types</a>
        <a href="#operators">Operators</a>
        <a href="#conditions">Conditions</a>
        <a href="#loops">Loops</a>
        <a href="#functions">Functions</a>
        <a href="editor.php">Code Playground</a>
    </aside>

    <main>

        <section class="lesson" id="intro">
            <h1>Python Tutorial</h1>
            <p>Welcome to the LearnHub Python beginner course.</p>

            <h2>Introduction to Python</h2>
            <p>Python is a popular programming language used to build websites, software, automate tasks and work with data.</p>

            <div class="example">
                <strong>Why learn Python?</strong>
                <p>Python is beginner-friendly, easy to read and widely used in technology.</p>
            </div>
        </section>

        <section class="lesson" id="syntax">
            <h2>Python Syntax</h2>
            <p>Python syntax refers to the rules used when writing Python code.</p>

            <pre>print("Hello, World!")</pre>

            <p>The print() function displays information on the screen.</p>
        </section>

        <section class="lesson" id="variables">
            <h2>Python Variables</h2>
            <p>Variables are used to store information in a program.</p>

            <pre>name = "Simon"
age = 20

print(name)
print(age)</pre>

            <p>Here, name stores text while age stores a number.</p>
        </section>

        <section class="lesson" id="datatypes">
            <h2>Python Data Types</h2>
            <p>Data types describe the kind of information stored in a variable.</p>

            <pre>name = "John"       # String
age = 25             # Integer
price = 10.5         # Float
is_student = True    # Boolean</pre>
        </section>

        <section class="lesson" id="operators">
            <h2>Python Operators</h2>
            <p>Operators perform operations on values and variables.</p>

            <pre>a = 10
b = 5

print(a + b)  # Addition
print(a - b)  # Subtraction
print(a * b)  # Multiplication
print(a / b)  # Division</pre>
        </section>

        <section class="lesson" id="conditions">
            <h2>Python Conditions</h2>
            <p>Conditions allow a program to make decisions.</p>

            <pre>age = 18

if age >= 18:
    print("You are an adult")
else:
    print("You are underage")</pre>
        </section>

        <section class="lesson" id="loops">
            <h2>Python Loops</h2>
            <p>Loops allow you to repeat a block of code.</p>

            <pre>for number in range(1, 6):
    print(number)</pre>

            <p>This code prints numbers from 1 to 5.</p>
        </section>

        <section class="lesson" id="functions">
            <h2>Python Functions</h2>
            <p>A function is a reusable block of code designed to perform a task.</p>

            <pre>def greet():
    print("Welcome to LearnHub!")

greet()</pre>
        </section>

        <section class="lesson">
            <h2>Test Your Understanding</h2>
            <p><strong>1. Which function displays output in Python?</strong></p>

            <label><input type="radio" name="answer" value="wrong"> display()</label><br>
            <label><input type="radio" name="answer" value="correct"> print()</label><br>
            <label><input type="radio" name="answer" value="wrong"> show()</label><br>

            <button onclick="checkAnswer()">Submit Answer</button>

            <p class="quiz-result" id="result"></p>
        </section>

    </main>
</div>

<script>
    function checkAnswer() {
        const answer = document.querySelector(
            'input[name="answer"]:checked'
        );

        const result = document.getElementById("result");

        if (!answer) {
            result.textContent = "Please select an answer.";
        } else if (answer.value === "correct") {
            result.textContent = "Correct! Well done.";
        } else {
            result.textContent = "Incorrect. The correct answer is print().";
        }
    }
</script>

</body>
</html>