<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Compiled Exercises Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f4f7f6;
            color: #333;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        header {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: center;
        }
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        @media (max-width: 768px) {
            .grid { grid-template-columns: 1fr; }
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .card-full {
            grid-column: 1 / -1;
        }
        h2 {
            color: #2c3e50;
            margin-top: 0;
            border-bottom: 2px solid #f4f7f6;
            padding-bottom: 10px;
        }
        .quiz-qa {
            background: #eef2f7;
            padding: 10px 15px;
            border-left: 4px solid #3498db;
            margin-bottom: 10px;
            border-radius: 0 4px 4px 0;
        }
        .question { font-weight: bold; color: #34495e; }
        .answer { color: #27ae60; font-family: monospace; }
        .output-box {
            background: #2c3e50;
            color: #fff;
            padding: 15px;
            border-radius: 6px;
            font-family: 'Courier New', Courier, monospace;
            overflow-x: auto;
        }
        /* Calculator Form Styling */
        form {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        input[type="number"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            flex: 1;
        }
        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover { background-color: #2980b9; }
        .results-box {
            background-color: #ebf5fb;
            border: 1px solid #d4e6f1;
            padding: 15px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>PHP Programming Workbook</h1>
        <p>Compiled Lab Submissions & Exercises</p>
    </header>

    <div class="grid">

        <div class="card">
            <h2>Exercise 1 & 3: Student Profile Data</h2>
            <div class="output-box">
                <?php
                $name = "Clarence P. Bretaña";
                $age = 20;
                $course = "BSIT";
                $section = "1X";

                echo "Name: " . $name . "<br>";
                echo "Age: " . $age . "<br>";
                echo "Course: " . $course . "<br>";
                echo "Section: " . $section . "<br>";
                ?>
            </div>
        </div>

        <div class="card">
            <h2>Questions</h2>
            
            <div class="quiz-qa">
                <div class="question">What symbol is used to end a PHP statement?</div>
                <div class="answer">Semicolon ( ; )</div>
            </div>

            <div class="quiz-qa">
                <div class="question">Which is faster: echo or print?</div>
                <div class="answer">echo</div>
            </div>

            <div class="quiz-qa">
                <div class="question">What is the output of ($x = 5; $x += 3; echo $x;)?</div>
                <div class="answer">
                    Output: <?php $x = 5; $x += 3; echo $x; ?>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Exercise 2 & 4: Output & Case Sensitivity</h2>
            <div class="output-box">
                <?php
                echo "Henlo<br>";
                echo "conspiracy<br>";
                echo "Henlo World!<br><br>";

                $nameAna = "Ana";
                $Age = 18;
                echo "Ana's Age variable status: " . $Age;
                ?>
            </div>
        </div>

        <div class="card">
            <h2>Exercise 5 & 6: Math & Comparison Operators</h2>
            <div class="output-box">
                <?php
                $num1 = 25;
                $num2 = 16;
                echo "--- Arithmetic Operations (25 & 16) ---<br>";
                echo "Addition: " . ($num1 + $num2) . "<br>";
                echo "Subtraction: " . ($num1 - $num2) . "<br>";
                echo "Multiplication: " . ($num1 * $num2) . "<br>";
                echo "Division: " . ($num1 / $num2) . "<br><br>";

                $a = 10;
                $b = 5;
                echo "--- Boolean Comparisons (10 vs 5) ---<br>";
                echo "Is a greater than b? "; 
                var_dump($a > $b);
                echo "<br>Is a equal to b? "; 
                var_dump($a == $b);
                ?>
            </div>
        </div>

        <div class="card card-full">
            <h2>Interactive Simple Calculator</h2>
            
            <form method="post" action="#calculator-target" id="calculator-target">
                <input type="number" name="num1" placeholder="Enter first number" value="<?php echo isset($_POST['num1']) ? htmlspecialchars($_POST['num1']) : ''; ?>" required>
                <input type="number" name="num2" placeholder="Enter second number" value="<?php echo isset($_POST['num2']) ? htmlspecialchars($_POST['num2']) : ''; ?>" required>
                <button type="submit" name="calculate">Calculate</button>
            </form>

            <?php
            if (isset($_POST['calculate'])) {
                $calcNum1 = $_POST['num1'];
                $calcNum2 = $_POST['num2'];

                echo "<div class='results-box'>";
                echo "<h3>Results:</h3>";
                echo "<strong>Sum:</strong> " . ($calcNum1 + $calcNum2) . "<br>";
                echo "<strong>Difference:</strong> " . ($calcNum1 - $calcNum2) . "<br>";
                echo "<strong>Product:</strong> " . ($calcNum1 * $calcNum2) . "<br>";

                if ($calcNum2 != 0) {
                    echo "<strong>Quotient:</strong> " . ($calcNum1 / $calcNum2) . "<br>";
                    echo "<strong>Remainder (Modulus):</strong> " . ($calcNum1 % $calcNum2);
                } else {
                    echo "<strong>Quotient:</strong> Cannot divide by zero calculation index error.";
                }
                echo "</div>";
            }
            ?>
        </div>

    </div>
</div>

</body>
</html>