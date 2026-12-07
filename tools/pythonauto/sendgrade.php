<?php
require_once "../config.php";

use \Tsugi\Grades\GradeUtil;
use \Tsugi\Core\LTIX;
use \Tsugi\UI\SettingsForm;

// Sanity checks
$LAUNCH = LTIX::requireData();

// A correct run is full credit, then the same due-date rule as
// Result::gradeSendDueDate. Do not trust a grade posted by the browser.
// The high score is kept: a late run never lowers a better earlier score.
$dueDate = SettingsForm::getDueDate();
$penalty = ($dueDate && $dueDate->penalty > 0) ? (float) $dueDate->penalty : 0.0;
$earned = 1.0;
if ( $penalty > 0 ) {
    $earned = 1.0 * (1.0 - $penalty);
}

$row = GradeUtil::gradeLoad();
$oldgrade = ($row && isset($row['grade']) && is_numeric($row['grade'])) ? (float) $row['grade'] : 0.0;
$grade = $earned;
$kept = false;
if ( $oldgrade > $grade ) {
    $grade = $oldgrade;
    $kept = true;
}

$code = $_POST['code'];
GradeUtil::gradeUpdateJson(array("code" => $code));
$_SESSION['pythonauto_lastcode'] = $code;

$debug_log = array();
$retval = LTIX::gradeSend($grade, false, $debug_log);
if ( is_string($retval) ) {
    echo json_encode(Array("status" => "failure", "detail" => $retval, "debug_log" => $debug_log));
    return;
}

$retval = Array(
    "status" => "success",
    "grade" => $grade,
    "earned" => $earned,
    "penalty" => $penalty,
    "kept" => $kept,
    "debug_log" => $debug_log
);
echo json_encode($retval);
