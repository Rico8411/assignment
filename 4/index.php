<?php
$name = "ali";
$price = 149.99;


$students = [
  ["name" => "Arman", "age" => 23, "score" => 17.5],
  ["name" => "Nima", "age" => 20, "score" => 18],
  ["name" => "Sina", "age" => 22, "score" => 16.25],
  ["name" => "Negar", "age" => 19, "score" => 19.5]
];

$total = 0;

foreach ($students as $student) {
  $total += $student["score"];
}

$average = $total / count($students);




$errorTypes = [
  "Notice",
  "Warning",
  "Fatal Error",
  "Parse Error"
  ];
$cars = ["Folex", "BMW", "Ford", "BYD"];
  
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Matinox - PHP Project 04</title>
  <link rel="stylesheet" href="style.css" />
</head>

<body>
  <header>
    <h1>PHP Learning Center</h1>
    <p>Project 04 - PHP Functions, Arrays & Errors</p>
  </header>

  <main>
    <section>
      <h2>1. PHP printf() Function</h2>
      <p><?php printf("Welcome to %s", $name); ?></p>
      <p><?php printf("Product Price: %.2f $", $price); ?></p>
    </section>

    <section>
      <h2>2. Students Array - Table</h2>

      <table>
        <tr>
          <th>Name</th>
          <th>Age</th>
          <th>Score</th>
        </tr>

        <?php foreach ($students as $student): ?>
          <tr>
            <td><?= $student["name"] ?></td>
            <td><?= $student["age"] ?></td>
            <td><?= $student["score"] ?></td>
          </tr>
        <?php endforeach; ?>
      </table>

      <h3>Average Score: <?php printf("%.2f", $average); ?></h3>
    </section>

    <section>
      <h2>3. Cars Array with foreach</h2>

      <div class="items">
        <?php foreach ($cars as $car): ?>
          <span><?= $car ?></span>
        <?php endforeach; ?>
      </div>
    </section>

    <section>
      <h2>4. PHP Error Types</h2>

      <?php foreach ($errorTypes as $error): ?>
        <div class="error"><?= $error ?></div>
      <?php endforeach; ?>
    </section>
  </main>


</body>

</html>