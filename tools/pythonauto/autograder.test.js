#!/usr/bin/env node
'use strict';

// Grade every exercise in exercises3.php with the JavaScript in index.php and
// the copy of Skulpt that it loads. The sample solution (xcode) must be
// accepted, and the starter code (code) must not be.
//
//     node autograder.test.js
//
// This needs the php command, to read exercises3.php.

var assert = require('assert');
var childProcess = require('child_process');
var fs = require('fs');
var path = require('path');
var vm = require('vm');

var passed = 0;
var failed = 0;

function test(name, fn) {
    try {
        fn();
        passed++;
        console.log('ok - ' + name);
    } catch (err) {
        failed++;
        console.error('FAIL - ' + name);
        console.error(err.message);
    }
}

function read(name) {
    return fs.readFileSync(path.join(__dirname, name), 'utf8');
}

var exercises = JSON.parse(childProcess.execFileSync('php', ['-r',
    'require "exercises3.php"; echo json_encode($EXERCISES);'], { cwd: __dirname }));

// Remove the PHP and keep the JavaScript around it, including both branches
// of an if. A value that PHP would echo becomes 0.
var html = read('index.php')
    .replace(/<\?php echo.*?\?>/g, '0')
    .replace(/<\?php[\s\S]*?(\?>|$)/g, '')
    .replace(/<!--[\s\S]*?-->/g, '');

var scripts = [];
for ( var tag of html.matchAll(/<script([^>]*)>([\s\S]*?)<\/script>/g) ) {
    var src = /src="([^"?]*)/.exec(tag[1]);
    if ( !src ) scripts.push(new vm.Script(tag[2], { filename: 'script in index.php' }));
    else if ( src[1].includes('skulpt') ) scripts.push(new vm.Script(read(src[1]), { filename: src[1] }));
}

// The page compares innerHTML, which a browser returns with &, < and >
// escaped. The only tag it writes is <span>.
function element(text) {
    var html;
    var el = {
        get innerHTML() { return html; },
        set innerHTML(value) {
            html = value.replace(/&(?!\w+;)/g, '&amp;').replace(/<\/?span[^>]*>|[<>]/g, function (found) {
                return { '<': '&lt;', '>': '&gt;' }[found] || found;
            });
        },
        setAttribute: function () {},
        removeAttribute: function () {}
    };
    el.innerHTML = text;
    return el;
}

// Run code the way the Check Code button does. Returns null if the page would
// send the grade, or else what it told the student.
function grade(exercise, code) {
    var elements = {
        code: { value: code },
        output: element(''),
        desired: element(exercise.desired.trimEnd() + '\n'),
        desired2: element((exercise.desired2 || '').trimEnd() + '\n')
    };
    if ( 'stdin' in exercise ) elements.stdin = { value: exercise.stdin };
    ['mbox-short.txt', 'romeo.txt', 'words.txt'].forEach(function (name) {
        elements[name] = { nodeName: 'DIV', textContent: read('static/files/' + name) };
    });

    // jQuery calls do nothing here, apart from $.trim
    var jquery = function () { return jquery; };
    ['ready', 'show', 'hide', 'ajax', 'done', 'error'].forEach(function (name) { jquery[name] = jquery; });
    jquery.trim = function (text) { return text.trim(); };

    var alerts = [];
    var timers = [];
    function clearTimer(id) { timers[id - 1] = null; }

    var page = vm.createContext({
        $: jquery,
        alert: function (message) { alerts.push(String(message)); },
        prompt: function () { throw new Error('input() was called, but the exercise has no stdin'); },
        console: { log: function () {} },
        document: { getElementById: function (id) { return elements[id] || null; } },
        setTimeout: function (run, ms) { return timers.push({ run: run, ms: ms }); },
        clearTimeout: clearTimer,
        clearInterval: clearTimer,
        setImmediate: setImmediate  // without this, Skulpt tries to create a script element
    });
    page.window = page;
    scripts.forEach(function (script) { script.runInContext(page); });

    var accepted = false;
    page.gradeit = function () { accepted = true; };
    page.CHECKS = exercise.checks || false;

    vm.runInContext('runit();', page, { timeout: 10000 });
    timers.filter(Boolean).sort(function (a, b) { return a.ms - b.ms; }).forEach(function (timer) {
        if ( typeof timer.run === 'string' ) vm.runInContext(timer.run, page);
        else timer.run();
    });
    if ( accepted ) return null;
    return alerts.join('\n') || elements.output.innerHTML.replace(/<[^>]*>/g, '').replace('&larr;', '<-');
}

function mustAccept(exercise, code) {
    var problem = grade(exercise, code);
    assert(problem === null, problem);
}

function mustReject(exercise, code) {
    assert(grade(exercise, code) !== null, 'The page accepted it');
}

Object.keys(exercises).forEach(function (name) {
    var exercise = exercises[name];
    test(name + ' accepts the sample solution', function () {
        mustAccept(exercise, exercise.xcode || '');
    });
    // The starter code for fopen is already the solution
    if ( name === 'fopen' ) return;
    test(name + ' rejects the starter code', function () {
        mustReject(exercise, exercise.code || '');
    });
});

// These print the right answer, so only the code checks can reject them
test('2.2 rejects code without input()', function () {
    mustReject(exercises['2.2'], 'print("Hello Sar" + "ah")');
});
test('2.2 rejects code with the name typed in', function () {
    mustReject(exercises['2.2'], 'name = input()\nprint("Hello Sarah")');
});

console.log('\n' + passed + ' passed, ' + failed + ' failed');
process.exit(failed ? 1 : 0);
