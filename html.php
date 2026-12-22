<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML Tutorial - LearnHub</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: white;
            padding: 18px 30px;
            box-shadow: 0 2px 5px #ddd;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 18px;
        }

        header h2 {
            color: #087f5b;
            margin: 0;
        }

        nav {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
        }

        nav a {
            text-decoration: none;
            color: #333;
            font-size: 14px;
        }

        nav a:hover {
            color: #087f5b;
        }

        .container {
            display: flex;
            min-height: calc(100vh - 110px);
        }

        aside {
            width: 250px;
            background: white;
            padding: 25px 15px;
            flex-shrink: 0;
        }

        aside h3 {
            margin-top: 0;
        }

        aside a {
            display: block;
            padding: 12px;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
        }

        aside a:hover,
        aside a.active {
            background: #d1fae5;
            color: #087f5b;
        }

        main {
            flex: 1;
            padding: 35px;
            max-width: 1000px;
        }

        .lesson {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        h1 {
            color: #087f5b;
        }

        .code {
            background: #1e293b;
            color: white;
            padding: 20px;
            border-radius: 7px;
            overflow-x: auto;
            line-height: 1.7;
        }

        textarea {
            width: 100%;
            min-height: 190px;
            padding: 15px;
            font-family: monospace;
            font-size: 15px;
            border: 1px solid #bbb;
            border-radius: 7px;
            resize: vertical;
        }

        button {
            background: #087f5b;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 12px;
        }

        button:hover {
            background: #066647;
        }

        iframe {
            width: 100%;
            height: 220px;
            background: white;
            border: 1px solid #bbb;
            border-radius: 7px;
            margin-top: 15px;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: white;
        }

        @media (max-width: 700px) {
            .container {
                flex-direction: column;
            }

            aside {
                width: 100%;
            }

            main {
                padding: 18px;
            }

            header {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<header>

    <div class="top">
        <h2>LearnHub</h2>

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
    </div>

</header>

<div class="container">

    <aside>
        <h3>HTML Tutorial</h3>
        <a href="#introduction" class="active">Introduction</a>
        <a href="#elements">HTML Elements</a>
        <a href="#headings">HTML Headings</a>
        <a href="#paragraphs">HTML Paragraphs</a>
        <a href="#editor">Try It Yourself</a>
    </aside>

    <main>

        <section class="lesson" id="introduction">
            <h1>Introduction to HTML</h1>

            <p>
                HTML stands for HyperText Markup Language.
                It is used to create the structure of webpages.
            </p>

            <h2>Your First HTML Code</h2>

            <pre class="code">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
    &lt;title&gt;My First Website&lt;/title&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;h1&gt;Hello World!&lt;/h1&gt;
    &lt;p&gt;Welcome to my website.&lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</pre>
        </section>

        <section class="lesson" id="elements">
            <h2>HTML Elements</h2>

            <p>
                HTML elements are the building blocks of a webpage.
                Most elements have an opening tag and a closing tag.
            </p>

            <pre class="code">&lt;p&gt;This is a paragraph.&lt;/p&gt;</pre>

            <p>The <code>p</code> tag creates a paragraph.</p>
        </section>

        <section class="lesson" id="headings">
            <h2>HTML Headings</h2>

            <p>
                Headings are used to give titles and subtitles
                to different parts of a webpage.
            </p>

            <pre class="code">&lt;h1&gt;Main Heading&lt;/h1&gt;
&lt;h2&gt;Subheading&lt;/h2&gt;
&lt;h3&gt;Smaller Heading&lt;/h3&gt;</pre>
        </section>

        <section class="lesson" id="paragraphs">
            <h2>HTML Paragraphs</h2>

            <p>
                The paragraph tag is used to write ordinary text
                on a webpage.
            </p>

            <pre class="code">&lt;p&gt;I am learning HTML on LearnHub.&lt;/p&gt;</pre>
        </section>

        <section class="lesson" id="editor">
            <h2>Try It Yourself</h2>

            <p>
                Write your HTML code in the editor below.
                Click Run Code to see what your code produces.
            </p>

            <textarea id="codeEditor"><h1>Hello LearnHub!</h1>
<p>I am learning how to build websites.</p></textarea>

            <br>

            <button onclick="runCode()">Run Code</button>

            <h3>Output:</h3>

            <iframe id="output" title="Your HTML output"></iframe>
        </section>

    </main>

</div>

<footer>
    <p>&copy; 2026 LearnHub. All rights reserved.</p>
</footer>

<script>
    function runCode() {
        let code = document.getElementById("codeEditor").value;

        let output = document.getElementById("output");

        output.srcdoc = code;
    }

    runCode();
</script>

</body>
</html>