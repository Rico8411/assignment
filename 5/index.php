
<?php
define("SITE_NAME", "PHP Final Project");

$countries = ["Iran", "Germany", "Japan", "Canada", "Brazil"];

$string1 = "Web";
$string2 = "Development";

$number = 5;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1><?php echo SITE_NAME; ?></h1>
        <p>Constants, Arrays and String Concatenation</p>
    </header>

    <main>
        <section class="card">
            <h2>1. PHP Constant</h2>
            <p>Constant value:</p>
            <strong><?php echo SITE_NAME; ?></strong>
        </section>

        <section class="card">
            <h2>2. All Countries Using foreach</h2>
            <ul>
                <?php foreach ($countries as $index => $country): ?>
                    <li>
                        Index <?php echo $index; ?>:
                        <?php echo htmlspecialchars($country); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="card">
            <h2>3. String Concatenation</h2>
            <p>
                <?php echo $string1 . " " . $string2 . " is full of enjoyment."; ?>
            </p>
            <p>
                <?php echo "Test" . $number; ?>
            </p>
        </section>

        <section class="card">
            <h2>4. Array with var_dump()</h2>
            <pre><?php var_dump($countries); ?></pre>
        </section>

        <section class="card">
            <h2>5. PHP Error Examples</h2>
            <p class="error">Notice: Accessing an undefined variable.</p>
            <p class="error">Warning: Including a missing file.</p>
            <p class="error">Fatal Error: Calling an undefined function.</p>
            <p class="error">Parse Error: Missing semicolon.</p>
            <small>These are educational examples; they are displayed as text and do not execute.</small>
        </section>

        <section class="card">
            <h2>6. Countries at Index 0 and 3</h2>
            <p>Index 0: <strong><?php echo $countries[0]; ?></strong></p>
            <p>Index 3: <strong><?php echo $countries[3]; ?></strong></p>
        </section>
    </main>


</body>

</html>