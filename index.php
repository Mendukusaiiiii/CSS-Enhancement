<?php
date_default_timezone_set('Asia/Manila');


$pageTitle = "Module 5 Enhanced PHP Activity";



function greetUser($name) {
    if (empty($name)) {
        return "Hello, Guest!";
    }
    return "Hello, " . htmlspecialchars($name) . "!";
}

function classifyScore($score) {
    if ($score >= 90) {
        return "Excellent";
    } elseif ($score >= 75) {
        return "Passed";
    } else {
        return "Needs Improvement";
    }
}


$name = "";
$course = "";
$score = "";
$message = "";
$result = "";
$today = date("l, F d, Y");


$topics = array(
    "PHP Variables",
    "PHP Strings",
    "PHP Functions",
    "PHP Date Function",
    "If Else Statements",
    "Loops"
);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $course = trim($_POST["course"]);
    $score = (int) $_POST["score"];

    $message = greetUser($name);
    $result = classifyScore($score);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1><?php echo $pageTitle; ?></h1>
    <p class="subtitle">Module 5 - PHP</p>

    <div class="card">
        <h2>Current Date</h2>
        <p><?php echo $today; ?></p>
    </div>

    


    <div class="card">
        <h2>Student Information Form</h2>
        <form method="POST" action="">
            <label>Enter Name:</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

            <label>Enter Course/Section:</label>
            <input type="text" name="course" value="<?php echo htmlspecialchars($course); ?>" required>

            <label>Enter Score:</label>
            <input type="number" name="score" min="0" max="100" value="<?php echo htmlspecialchars($score); ?>" required>

            <button type="submit">Submit</button>
        </form>
    </div>

    <div class="card">
        <h2>Score Legend</h2>
        <p>95 - 100 = Excellent</p>
        <p>80 - 94  = Passed</p>
        <p>10 - 79  = Needs Improvement</p>
    </div>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <div class="card result">
            <h2>Result</h2>
            <p><strong><?php echo $message; ?></strong></p>
            <p>Course/Section: <?php echo htmlspecialchars($course); ?></p>
            <p>Your score is: <?php echo $score; ?></p>
            <p>Status: <span class="badge"><?php echo $result; ?></span></p>

            <?php

            $nameLength = strlen($name);
            ?>
            <p>Name Length: <?php echo $nameLength; ?> characters</p>

            <?php if (strpos(strtolower($course), "it") !== false): ?>
                <p>You are enrolled in a course related to IT.</p>
            <?php else: ?>
                <p>Your course does not contain "IT".</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2>Topics Covered in This Project</h2>
        <ul>
            <?php foreach ($topics as $topic): ?>
                <li><?php echo $topic; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="card">
        <h2>Loop Example</h2>
        <p>Numbers from 1 to 5:</p>
        <div class="numbers">
            <?php
            for ($i = 1; $i <= 5; $i++) {
                echo "<span>$i</span>";
            }
            ?>
        </div>
    </div>

    <div class="card">
        <h2>While Loop Example</h2>
        <?php
        $x = 1;
        while ($x <= 3) {
            echo "<p>Welcome message $x</p>";
            $x++;
        }
        ?>
    </div>

    
</div>

</body>
</html>