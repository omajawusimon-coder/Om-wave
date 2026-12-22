<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CSS Tutorial - LearnHub</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    background: #eef3f8;
    color: #263238;
}

header {
    background: #172b4d;
    color: white;
    padding: 18px 25px;
}

.header-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}

header h2 {
    color: white;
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
    color: #80e8d1;
}

.layout {
    display: flex;
}

aside {
    width: 220px;
    background: white;
    min-height: 100vh;
    padding: 25px 15px;
    flex-shrink: 0;
}

aside h3 {
    margin-bottom: 15px;
}

aside a {
    display: block;
    padding: 12px;
    text-decoration: none;
    color: #333;
    border-radius: 5px;
}

aside a:hover {
    background: #d9f3ed;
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

.demo {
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

.result {
    margin-top: 15px;
    font-weight: bold;
}

@media(max-width:700px) {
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

    .header-top {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
}
</style>
</head>

<body>

<header>
    <div class="header-top">
        <h2>LearnHub</h2>
        <a href="index.php" style="color:white;">Back to Home</a>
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
    </nav>
</header>

<div class="layout">

<aside>
    <h3>CSS Tutorial</h3>
    <a href="#intro">Introduction</a>
    <a href="#syntax">CSS Syntax</a>
    <a href="#selectors">Selectors</a>
    <a href="#colors">Colors</a>
    <a href="#backgrounds">Backgrounds</a>
    <a href="#text">Text and Fonts</a>
    <a href="#borders">Borders</a>
    <a href="#boxmodel">Box Model</a>
    <a href="#flexbox">Flexbox</a>
    <a href="#quiz">Take Quiz</a>
    <a href="editor.php">Code Playground</a>
</aside>

<main>

<section class="lesson" id="intro">
    <h1>CSS Tutorial</h1>
    <p>Welcome to the LearnHub CSS beginner course.</p>

    <h2>Introduction to CSS</h2>
    <p>CSS stands for Cascading Style Sheets. It is used to style and design HTML webpages.</p>

    <div class="demo">
        <strong>What can CSS do?</strong>
        <p>CSS can change colours, fonts, spacing, layouts and backgrounds.</p>
    </div>
</section>

<section class="lesson" id="syntax">
    <h2>CSS Syntax</h2>
    <p>CSS rules contain a selector and a declaration block.</p>

    <pre>h1 {
    color: blue;
    font-size: 30px;
}</pre>

    <p>Here, h1 is the selector. Color and font-size are properties.</p>
</section>

<section class="lesson" id="selectors">
    <h2>CSS Selectors</h2>
    <p>Selectors identify which HTML elements you want to style.</p>

    <pre>/* Element selector */
p {
    color: blue;
}

/* Class selector */
.heading {
    color: green;
}

/* ID selector */
#title {
    font-size: 30px;
}</pre>
</section>

<section class="lesson" id="colors">
    <h2>CSS Colors</h2>
    <p>CSS allows you to change the colour of text and other elements.</p>

    <pre>h1 {
    color: red;
}

p {
    color: #159bce;
}</pre>
</section>

<section class="lesson" id="backgrounds">
    <h2>CSS Backgrounds</h2>
    <p>Background properties control the background of an element.</p>

    <pre>body {
    background-color: lightblue;
}

div {
    background-color: white;
}</pre>
</section>

<section class="lesson" id="text">
    <h2>CSS Text and Fonts</h2>
    <p>You can control how text looks using CSS.</p>

    <pre>p {
    font-family: Arial;
    font-size: 18px;
    text-align: center;
    font-weight: bold;
}</pre>
</section>

<section class="lesson" id="borders">
    <h2>CSS Borders</h2>
    <p>Borders create outlines around HTML elements.</p>

    <pre>div {
    border: 2px solid blue;
    border-radius: 10px;
    padding: 20px;
}</pre>

    <div class="demo" style="border:2px solid blue;">
        This box has a blue border.
    </div>
</section>

<section class="lesson" id="boxmodel">
    <h2>CSS Box Model</h2>
    <p>Every HTML element can be understood as a box.</p>

    <pre>div {
    margin: 20px;
    border: 2px solid black;
    padding: 15px;
    width: 200px;
}</pre>

    <p><strong>Margin:</strong> Space outside the border.</p>
    <p><strong>Border:</strong> The outline around the element.</p>
    <p><strong>Padding:</strong> Space inside the border.</p>
    <p><strong>Content:</strong> The actual text or image.</p>
</section>

<section class="lesson" id="flexbox">
    <h2>CSS Flexbox</h2>
    <p>Flexbox helps arrange elements in rows or columns.</p>

    <pre>.container {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 20px;
}</pre>
</section>

<section class="lesson" id="quiz">
    <h2>Test Your Understanding</h2>

    <p><strong>1. What does CSS stand for?</strong></p>

    <label><input type="radio" name="q1" value="wrong"> Computer Style System</label><br>
    <label><input type="radio" name="q1" value="correct"> Cascading Style Sheets</label><br>
    <label><input type="radio" name="q1" value="wrong"> Creative Style Software</label><br>

    <p style="margin-top:20px;"><strong>2. Which property changes text colour?</strong></p>

    <label><input type="radio" name="q2" value="wrong"> background</label><br>
    <label><input type="radio" name="q2" value="correct"> color</label><br>
    <label><input type="radio" name="q2" value="wrong"> font-style</label><br>

    <button onclick="checkQuiz()">Submit Answers</button>

    <p class="result" id="result"></p>
</section>

</main>
</div>

<script>
function checkQuiz() {
    let score = 0;

    for (let i = 1; i <= 2; i++) {
        const answer = document.querySelector(
            'input[name="q' + i + '"]:checked'
        );

        if (!answer) {
            document.getElementById("result").textContent =
                "Please answer all questions.";
            return;
        }

        if (answer.value === "correct") {
            score++;
        }
    }

    document.getElementById("result").textContent =
        "You scored " + score + " out of 2!";
}
</script>

</body>
</html>