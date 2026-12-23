<?php

if ( ! defined('COOKIE_SESSION') ) {
    define('COOKIE_SESSION', true);
}

require_once "top.php";
require_once "nav.php";
?>
<style>
.pythonshell-launch {
    margin: 1.25rem 0 1.75rem;
}
.pythonshell-launch .btn {
    font-size: 1.15rem;
    padding: 0.6rem 1.15rem;
}
.pythonshell-doc h1 {
    margin-top: 0;
}
.pythonshell-doc code {
    font-size: 0.95em;
}
</style>
<main id="container" class="pythonshell-doc">
<h1>PythonShell</h1>
<p>
PythonShell is a place to write and run Python in your browser. You do not
install Python, and you do not log in. Open it, edit a file, and press Run.
</p>
<p class="pythonshell-launch">
<a class="btn btn-primary" href="https://shell.py4e.com/" target="_blank" rel="noopener noreferrer">Launch PythonShell</a>
</p>

<h2>What you will see</h2>
<p>
The page has three parts. Files are on the left. The editor is in the middle.
A small Linux-like shell is along the bottom, with a <code>$</code> prompt.
</p>
<p>
It starts with a few files, including <code>hello.py</code> and <code>main.py</code>.
The first time you open it, wait until the status says Ready. Python is loading
in your browser.
</p>

<h2>Run a program</h2>
<p>
Click a <code>.py</code> file, type your program, and press <strong>Run</strong>.
Output and errors show up in the shell. You can also run a file by typing this
at the <code>$</code> prompt:
</p>
<pre><code>python hello.py</code></pre>
<p>
The <code>$</code> prompt is a shell, not the Python <code>&gt;&gt;&gt;</code> prompt.
Type a command such as <code>python hello.py</code> or <code>ls</code>.
Type <code>help</code> to see the commands.
</p>
<p>
To make a new file, use the <strong>+</strong> button above the file list.
You can keep more than one version of a program. Give the new file its own
name, such as <code>hello-v2.py</code>, and paste a copy of the code into it.
The older file stays in the list while you keep working on the new one.
</p>

<h2>When the program asks for input</h2>
<p>
If your program calls <code>input()</code>, answer in the shell. The
<code>$</code> prompt changes so you can type the answer and press Enter.
The program keeps running after that. Press <code>Ctrl-D</code> to send
end of file, the same as on a terminal.
</p>
<p>
To stop a running program, press <strong>Stop</strong> or <code>Ctrl-C</code>.
If a program gets stuck, open the <strong>⋯</strong> menu and choose
<strong>Restart runtime</strong>. A loop that never ends is stopped for you.
</p>

<h2>Where your files are saved</h2>
<p>
Your files stay in this browser on this computer, in a safe browser area
called local storage. Come back in that same browser, on that same computer,
and they are still there. There is no account. The programs are not stored
on a server that follows you around.
</p>
<p>
If PythonShell asks permission to write to local storage when you launch it,
say yes. That permission is what lets it keep your files.
</p>
<p>
PythonShell is tied to one computer and one browser. Switch browsers, or
sit down at a different computer, and the files are gone. A private window
or clearing site data removes them too. Keep copies of most of your files
on your own computer so you still have them.
</p>
<ul>
<li><strong>Reset workspace</strong>, in the <strong>⋯</strong> menu, puts the starter files back and erases what you wrote in PythonShell. A file you already downloaded is still on your computer.</li>
</ul>

<h2>Keep a copy on your computer</h2>
<p>
Download stores a file on your own computer. Upload takes a file from your
computer and puts it into PythonShell. The buttons are above the file list,
next to <strong>+</strong>.
</p>
<p>
<strong>Download.</strong> Click the file you want so it is open, then press
the download button. Your browser saves that file onto your computer. Put it
in Documents, or in a folder for this course, somewhere you will find it
later. That copy is a normal file on your computer. It is still there if you
close the browser or clear the site data.
</p>
<p>
<strong>Upload.</strong> Press the upload button and choose one or more files
from your computer. Each one shows up in the file list. You can edit it and
run it like any other file. If PythonShell already has a file with the same
name, it asks before it replaces that file.
</p>
<p>
The shell can do the same thing. <code>download hello.py</code> saves that
file to your computer. <code>upload</code> opens the file picker.
</p>

<h2>Installing this software locally</h2>
<p>
If you need to handle larger files than PythonShell can handle in the browser,
you can install PythonShell on your computer. You can download this application
onto your computer using one of the following links:
</p>
<ul>
<li><a href="https://apps.microsoft.com/detail/9msr2dk58fw9" target="_blank" rel="noopener noreferrer">Windows App Store</a></li>
<li><a href="" target="_blank" rel="noopener noreferrer">Mac App Store (Coming Soon)</a></li>
</ul>

<h2>PythonShell and the autograder</h2>
<p>
You can copy and paste code back and forth between PythonShell and the
autograder. Write and try the program in PythonShell. When it works, select
the code, copy it, and paste it into the autograder to turn it in. When you
change the code in the autograder, copy it from the autograder back into
PythonShell and continue to edit there, or edit in the autograder. A program
in PythonShell is not turned in until you run it in the autograder and a
grade is awarded.
</p>
<p>
Use PythonShell to try ideas and to keep working copies, including more than
one version of a file.
</p>
<p class="pythonshell-launch">
<a class="btn btn-primary" href="https://shell.py4e.com/" target="_blank" rel="noopener noreferrer">Launch PythonShell</a>
</p>
</main>
<?php
require_once "footer.php";
