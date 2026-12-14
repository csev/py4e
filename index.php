<?php

if ( ! defined('COOKIE_SESSION') ) {
    define('COOKIE_SESSION', true);
}

use \Tsugi\Core\LTIX;
use \Tsugi\UI\Output;
use \Tsugi\UI\Pages;

require_once "sanity.php";
require_once "top.php";

require_once "nav.php";
?>
<style>
.py4e-evolving {
    margin: 0 0 1.35rem;
    padding: 0.85rem 1.15rem 1rem;
    background: color-mix(in srgb, var(--primary, #0D47A1) 9%, var(--background-color, #fff));
    border: 1px solid color-mix(in srgb, var(--primary, #0D47A1) 28%, var(--background-color, #fff));
    border-left: 4px solid var(--primary, #0D47A1);
    border-radius: 4px;
}
.py4e-evolving p {
    margin: 0.4rem 0 0;
    line-height: 1.5;
}
.py4e-evolving-kicker {
    margin: 0;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--primary, #0D47A1);
}
.py4e-evolving-link {
    margin-top: 0.65rem;
}
.py4e-evolving-link a {
    font-weight: 700;
}
</style>
<main id="container">
<aside class="py4e-evolving" aria-labelledby="py4e-evolving-title">
<p class="py4e-evolving-kicker" id="py4e-evolving-title">Starting January 15, 2027</p>
<p>
The content on this site will be evolving. I am re-recording the lectures and
replacing them with versions brought up to date with Python, and adding
supplementary materials about AI on
<a href="https://python.dr-chuck.com/" target="_blank" rel="noopener noreferrer">PY4E-AI</a>.
</p>
<p>
The course is not going to become an AI Python course.
It is Python first and AI second.
</p>
<p class="py4e-evolving-link"><a href="with-ai.php">Python for Everybody with AI</a></p>
</aside>
<div style="margin-left: 10px; float:right">
<iframe width="400" height="225" src="https://www.youtube.com/embed/UjeNA_JtXME?list=PLlRFEj9H3Oj7Bp8-DfGpfAfDBiblRfl5p&rel=0" frameborder="0" allowfullscreen title="Python for Everybody course introduction video"></iframe>
</div>
<h1>Python for Everybody</h1>
<?php
$front_page_text = null;
if ( isset($_SESSION['id']) && isset($_SESSION['context_id']) ) $front_page_text = Pages::getFrontPageText($_SESSION['context_id']);
if ( $front_page_text ) {
    echo $front_page_text;
} else {
?> 
<?php if ( isset($_SESSION['id']) ) { ?>
<p>
Welcome to my free web site for Python for Everybody.
Now that you have logged in, you have access to course-style features of this web site.
<ul>
<li>
As you go through the <a href="lessons">Lessons</a> in the course you now will see additional
links to the autograders in the class.  You can attempt the autograders and get a score.</li>
<li>
You can track your progress through the course using the <a href="assignments">Assignments</a>
tool and when you complete a group of assignments, you can earn a <a href="badges">Badge</a>.
You can download these badges and host them on your web site or refer the badge URLs on this site.</li>
<li>
If you want to use these Creative Commons Licensed materials
in your own classes you can
<a href="materials.php">download or link</a> to the artifacts on this site,
<a href="tsugi/cc/">export the course material</a> as an
IMS Common Cartridge®, or apply for
an IMS Learning Tools Interoperability® (LTI®)
<a href="tsugi/admin/key/index.php">key and secret</a>
 to launch the autograders from your LMS.
</li>
</ul>
<?php } else { ?>
<p>
This web site is building a set of free 
<a href="lessons">materials</a>, 
<a href="https://www.youtube.com/watch?v=UjeNA_JtXME&list=PLlRFEj9H3Oj7Bp8-DfGpfAfDBiblRfl5p&index=1" target="_blank" rel="noopener noreferrer">lectures</a>, 
<a href="book.php">book</a>
and assignments to help students
learn how to program in Python.
You can also take this course at:
<ul>
<li><a href="https://www.coursera.org/specializations/python" target="_blank" rel="noopener noreferrer">Coursera: Python for Everybody Specialization</a> </li>
<li><a href="https://www.edx.org/bio/charles-severance" target="_blank" rel="noopener noreferrer">edX: Python for Everybody</a></li>
<li><a href="https://www.youtube.com/watch?v=8DvywoWv6fI" target="_blank" rel="noopener noreferrer">FreeCodeCamp</a></li>
<li><a href="https://online.umich.edu/series/python-for-everybody/" target="_blank" rel="noopener noreferrer">Free certificates for University of Michigan students and staff</a></li>
</ul>
<p>
If you <a href="login">log in</a> to this site
you have joined a free, global
open and online course.  You have a grade book, autograded assignments, discussion forums, and can earn
badges for your efforts.</p>
<p>
We take your privacy seriously on this site, you can review our
<a href="privacy">Privacy Policy</a> for more details.
</p>
<p>
If you want to use these materials
in your own classes you can download or link to the artifacts on this site,
<a href="tsugi/cc/">export the course material</a> as an
IMS Common Cartridge®, or apply for
an IMS Learning Tools Interoperability® (LTI®)
<a href="tsugi/admin/key/index.php">key and secret</a>
 to launch the autograders from your LMS.
</p>
<p>
The code for this site including the autograders, slides, and course content is all available on
<a href="https://github.com/csev/py4e" target="_blank" rel="noopener noreferrer">GitHub</a>.  That means you could make your own
copy of the course site, publish it and remix it any way you like.  Even more exciting, you could translate
the entire site (course) into your own language and publish it.  I have provided
some <a href="https://github.com/csev/py4e/blob/master/TRANSLATION.md" target="_blank" rel="noopener noreferrer">
instructions on how to translate this course</a> in my GitHub repository.
</p>
<?php } ?>
This site uses <a href="http://www.tsugi.org" target="_blank" rel="noopener noreferrer">Tsugi</a>
framework to embed a learning management system into this site and
provide the autograders.
If you are interested in collaborating
to build these kinds of sites for yourself, please see the
<a href="http://www.tsugi.org" target="_blank" rel="noopener noreferrer">tsugi.org</a> website and/or
contact me.
</p>
<p>
And yes, Dr. Chuck actually has a race car - it is called the
<a href="https://www.sakaiger.com/sakaicar/" target="_blank" rel="noopener noreferrer">SakaiCar</a>.
He races in a series called
<a href="https://www.24hoursoflemons.com" target="_blank" rel="noopener noreferrer">24 Hours of Lemons</a>.
</p>
<?php } /* End of there is a front page */ ?>
<!--
<?php
echo(Output::safe_var_dump($_SESSION));
var_dump($USER);
?>
-->
</main>
<?php
require_once "footer.php"; 
