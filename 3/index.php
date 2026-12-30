<?php
$grades = array(18, 15, 20, 17, 19);

$students = array(
    "Ali" => 20,
    "Reza" => 18,
    "Sara" => 19
);

$departments = array(
    "Computer" => array("Ali", "Reza", "Sara"),
    "Electrical" => array("Amir", "Nima"),
    "Civil" => array("Mina", "Zahra", "Hamed")
);

$courses = array("PHP", "Python", "Java", "C++");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Arrays Project</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h1>Student Information</h1>
        <p class="subtitle">Learning Numeric, Associative and Multidimensional Arrays</p>

        <section>
            <h2>1. Student Grades</h2>
            <div class="items">
                <?php foreach ($grades as $grade): ?>
                    <span><?= $grade ?></span>
                <?php endforeach; ?>
            </div>
        </section>

        <section>
            <h2>2. Students and Their Ages</h2>
            <?php foreach ($students as $student => $age): ?>
                <p><strong><?= $student ?>:</strong> <?= $age ?> years old</p>
            <?php endforeach; ?>
        </section>

        <section>
            <h2>3. University Departments</h2>
            <?php foreach ($departments as $department => $members): ?>
                <h3><?= $department ?></h3>
                <ul>
                    <?php foreach ($members as $member): ?>
                        <li><?= $member ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endforeach; ?>
        </section>

        <section>
            <h2>4. Courses Array with foreach</h2>
            <?php foreach ($courses as $course): ?>
                <p><?= $course ?></p>
            <?php endforeach; ?>
        </section>
    </div>

</body>

</html>