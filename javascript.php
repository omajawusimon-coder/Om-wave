<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JavaScript Tutorial - LearnHub</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #172554;
            color: white;
            padding: 20px 35px;
            font-size: 23px;
            font-weight: bold;
        }

        .layout { display: flex; min-height: 100vh; }

        aside {
            width: 230px;
            background: white;
            padding: 25px 15px;
        }

        aside a {
            display: block;
            padding: 13px;
            margin-bottom: 7px;
            color: #334155;
            text-decoration: none;
            border-radius: 5px;
        }

        aside a:hover {
            background: #fef3c7;
            color: #92400e;
        }

        main {
            flex: 1;
            padding: 35px;
            max-width: 1000px;
        }

        .lesson {
            background: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #00000010;
        }

        h1 { color: #1e3a8a; }
        h2 { color: #b45309; }

        pre {
            background: #172554;
            color: white;
            padding: 20px;
            border-radius: 7px;
            overflow-x: auto;
        }

        button {
            background: #d97706;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover { background: #92400e; }

        .example {
            background: #fef3c7;
            padding: 18px;
            border-radius: 5px;
            margin-top: 15px;
        }

        @media(max-width: 650px) {
            .layout { flex-direction: column; }
            aside { width: 100%; }
            main { padding: 18px; }
        }
    </style>
</head>

<body>

<header>LearnHub</header>

<div class="layout">

<aside>
    <h3>JavaScript Tutorial</h3>
    <a href="#intro">Introduction</a>
    <a href="#variables">Variables</a>
    <a href="#functions">Functions</a>
    <a href="#events">Events</a>
    <a href="#conditions">Conditions</a>
    <a href="#loops">Loops</a>
    <a href="html.php">HTML Tutorial</a>
    <a href="css.php">CSS Tutorial</a>
    <a href="editor.php">Code Editor</a>
</aside>

<main>

<section class="lesson" id="intro">
    <h1>JavaScript Tutorial</h1>
    <p>Welcome to the JavaScript beginner course.</p>

    <h2>Introduction to JavaScript</h2>
    <p>
        JavaScript is a programming language used to make
        websites interactive and dynamic.
    </p>

    <div class="example">
        <p id="welcome">Welcome to LearnHub!</p>
        <button onclick="changeWelcome()">Click Me</button>
    </div>
</section>

<section class="lesson" id="variables">
    <h2>JavaScript Variables</h2>
    <p>Variables are used to store information.</p>

    <pre>
let name = "John";
let age = 20;

document.write(name);
    </pre>
</section>

<section class="lesson" id="functions">
    <h2>JavaScript Functions</h2>
    <p>A function is a block of code designed to perform a task.</p>

    <pre>
function greet() {
    alert("Hello, welcome!");
}

greet();
    </pre>

    <button onclick="greet()">Try Function</button>
</section>

<section class="lesson" id="events">
    <h2>JavaScript Events</h2>
    <p>Events allow JavaScript to respond to user actions.</p>

    <pre>
<button onclick="alert('Hello!')">
    Click Me
</button>
    </pre>

    <button onclick="alert('You clicked the button!')">
        Try Event
    </button>
</section>

<section class="lesson" id="conditions">
    <h2>JavaScript Conditions</h2>
    <p>Conditions allow a program to make decisions.</p>

    <pre>
let age = 18;

if (age >= 18) {
    console.log("You are an adult");
} else {
    console.log("You are underage");
}
    </pre>
</section>

<section class="lesson" id="loops">
    <h2>JavaScript Loops</h2>
    <p>Loops allow you to repeat a block of code.</p>

    <pre>
for (let i = 1; i <= 5; i++) {
    console.log(i);
}
    </pre>
</section>

<section class="lesson">
    <h2>Ready to Practise?</h2>
    <p>Open the code editor and experiment with JavaScript.</p>
    <a href="editor.php">
        <button>Open Code Editor</button>
    </a>
</section>

</main>
</div>

<script>
function changeWelcome() {
    document.getElementById("welcome").innerHTML =
        "You are learning JavaScript on LearnHub!";
}

function greet() {
    alert("Hello! Welcome to JavaScript.");
}
</script>

</body>
</html>