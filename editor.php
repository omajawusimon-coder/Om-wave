<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LearnHub - Code Playground</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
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

header h2 {
    color: white;
}

nav {
    display: flex;
    gap: 18px;
    flex-wrap: wrap;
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
    padding: 30px 5%;
}

h1 {
    margin-bottom: 10px;
}

.description {
    margin-bottom: 25px;
    color: #64748b;
}

.workspace {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.editor-panel, .preview-panel {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 3px 12px #00000010;
}

.tabs {
    display: flex;
    gap: 8px;
    margin: 15px 0;
    flex-wrap: wrap;
}

.tabs button {
    border: none;
    padding: 10px 18px;
    background: #e2e8f0;
    cursor: pointer;
    border-radius: 5px;
}

.tabs button.active {
    background: #2563eb;
    color: white;
}

textarea {
    width: 100%;
    height: 380px;
    padding: 18px;
    background: #172554;
    color: #f8fafc;
    border: none;
    border-radius: 7px;
    resize: vertical;
    font-family: Consolas, monospace;
    font-size: 14px;
    line-height: 1.6;
}

textarea:focus {
    outline: 2px solid #3b82f6;
}

.actions {
    display: flex;
    gap: 10px;
    margin-top: 15px;
    flex-wrap: wrap;
}

.actions button {
    border: none;
    padding: 12px 20px;
    border-radius: 5px;
    cursor: pointer;
    color: white;
    background: #2563eb;
}

.actions .reset {
    background: #64748b;
}

#preview {
    width: 100%;
    height: 480px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    background: white;
}

.preview-title {
    margin-bottom: 15px;
}

footer {
    text-align: center;
    padding: 25px;
    color: #64748b;
}

@media(max-width: 850px) {
    .workspace {
        grid-template-columns: 1fr;
    }
}

</style>
</head>

<body>

<header>
    <h2>LearnHub</h2>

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

<div class="container">

    <h1>HTML, CSS & JavaScript Playground</h1>

    <p class="description">
        Write your code, run it and see the result instantly.
    </p>

    <div class="workspace">

        <div class="editor-panel">

            <h2>Write Your Code</h2>

            <div class="tabs">
                <button class="active" onclick="showEditor('html', this)">HTML</button>
                <button onclick="showEditor('css', this)">CSS</button>
                <button onclick="showEditor('js', this)">JavaScript</button>
            </div>

            <textarea id="htmlCode" spellcheck="false"><h1>Hello World!</h1>
<p>Welcome to LearnHub.</p>
<button onclick="greet()">Click Me</button></textarea>

            <textarea id="cssCode" spellcheck="false" hidden>body {
    font-family: Arial;
    padding: 20px;
    background: #f1f5f9;
}

h1 {
    color: blue;
}

button {
    background: blue;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 5px;
}</textarea>

            <textarea id="jsCode" spellcheck="false" hidden>function greet() {
    alert("Hello! Welcome to LearnHub.");
}</textarea>

            <div class="actions">
                <button onclick="runCode()">▶ Run Code</button>
                <button class="reset" onclick="resetCode()">Reset</button>
            </div>

        </div>

        <div class="preview-panel">

            <h2 class="preview-title">Live Output</h2>

            <iframe
                id="preview"
                title="Code output"
                sandbox="allow-scripts">
            </iframe>

        </div>

    </div>

</div>

<footer>
    © 2026 LearnHub. All Rights Reserved.
</footer>

<script>

const defaultHTML = `<h1>Hello World!</h1>
<p>Welcome to LearnHub.</p>
<button onclick="greet()">Click Me</button>`;

const defaultCSS = `body {
    font-family: Arial;
    padding: 20px;
    background: #f1f5f9;
}

h1 {
    color: blue;
}

button {
    background: blue;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 5px;
}`;

const defaultJS = `function greet() {
    alert("Hello! Welcome to LearnHub.");
}`;

function showEditor(type, button) {

    document.getElementById("htmlCode").hidden = true;
    document.getElementById("cssCode").hidden = true;
    document.getElementById("jsCode").hidden = true;

    document.getElementById(type + "Code").hidden = false;

    document.querySelectorAll(".tabs button").forEach(btn => {
        btn.classList.remove("active");
    });

    button.classList.add("active");
}

function runCode() {

    const html = document.getElementById("htmlCode").value;
    const css = document.getElementById("cssCode").value;
    const js = document.getElementById("jsCode").value;

    const output = `
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>${css}</style>
</head>
<body>
${html}
<script>
${js.replace(/<\/script/gi, "<\\/script")}
<\/script>
</body>
</html>`;

    document.getElementById("preview").srcdoc = output;
}

function resetCode() {

    document.getElementById("htmlCode").value = defaultHTML;
    document.getElementById("cssCode").value = defaultCSS;
    document.getElementById("jsCode").value = defaultJS;

    runCode();
}

runCode();

</script>

</body>
</html>