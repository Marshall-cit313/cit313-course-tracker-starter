<?php
// Course Tracker - CIT 313 PHP Homework 2
// One page. Every form on it posts back here with a hidden "action" field.
session_start();

// Your list of courses lives in ONE session array. Each course is an associative array:
//   ['code' => 'CIT 313', 'title' => 'Web Programming II', 'grade' => null]   (grade is null until completed)
if (!isset($_SESSION['courses'])) {
    $_SESSION['courses'] = [];
}

const GRADE_POINTS = ['A' => 4, 'B' => 3, 'C' => 2, 'D' => 1, 'F' => 0];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // TODO 1: action "add": trim code and title; both required; no duplicate course codes.
    //         Add the course to $_SESSION['courses'] with grade null.

    // TODO 2: action "complete": find the course by its index, check the grade is a key of GRADE_POINTS,
    //         store the grade, then calculate the GPA of all completed courses and save it in a cookie
    //         named "gpa" for 30 days with setcookie().

    // TODO 3: action "clear": empty the course list and delete the gpa cookie.

    // TODO 4: if there was no error, redirect back to this page (Post/Redirect/Get):
    //         header('Location: index.php'); exit;
}

// The GPA to show comes from the cookie, not from a new calculation.
$gpa = $_COOKIE['gpa'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Course Tracker</title>
  <!-- Replace with your chosen template's CSS (a template you have not used before). -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* TODO 5: a .completed class: italic, gray text */
  </style>
</head>
<body>
  <div class="container py-4">
    <h1>Course Tracker</h1>

    <!-- TODO 6: show $error in a Bootstrap alert if it is not empty -->

    <!-- TODO 7: show the GPA from the cookie (or "No completed courses yet") -->

    <!-- TODO 8: the "add a course" form: course code, course title, Add button, hidden action=add -->

    <!-- TODO 9: loop through $_SESSION['courses'] and list each course.
         Not completed: a grade select (A-F) and a "Mark completed" button (hidden action=complete and the index).
         Completed: show the grade, and give the row the "completed" class. -->

    <!-- TODO 10: a "Clear list" form (hidden action=clear) -->
  </div>
</body>
</html>
