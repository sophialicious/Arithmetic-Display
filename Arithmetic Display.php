<!DOCTYPE html>
<html>
<head>
    <title>Arithmetic Calculator</title>
    <style>
        body { font-family: Arial; max-width: 500px; margin: 50px auto; padding: 20px; }
        input[type=number], input[type=submit] { width: 100%; padding: 10px; margin: 5px 0; }
        input[type=submit] { background: #4CAF50; color: white; border: none; cursor: pointer; }
        .results { background: #e8f5e8; padding: 15px; margin-top: 20px; border-radius: 5px; }
        .result { margin: 8px 0; font-weight: bold; }
        .error { background: #ffebee; color: #c62828; padding: 15px; margin-top: 20px; }
    </style>
</head>
<body>
    <h2>Arithmetic Operations</h2>
    <form method="POST" action="">
        <input type="number" name="num1" step="any" placeholder="First number" required><br>
        <input type="number" name="num2" step="any" placeholder="Second number" required><br>
        <input type="submit" value="Calculate">
    </form>

    <?php
    if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $n1 = $_POST['num1'];
        $n2 = $_POST['num2'];
        
        if (is_numeric($n1) && is_numeric($n2)) {
            if ($n2 != 0) {
                echo '<div class="results">';
                echo '<div class="result">Sum: ' . ($n1 + $n2) . '</div>';
                echo '<div class="result">Difference: ' . ($n1 - $n2) . '</div>';
                echo '<div class="result">Product: ' . ($n1 * $n2) . '</div>';
                echo '<div class="result">Quotient: ' . ($n1 / $n2) . '</div>';
                echo '</div>';
            } else {
                echo '<div class="error">Division by zero not allowed!</div>';
            }
        } else {
            echo '<div class="error">Please enter valid numbers!</div>';
        }
    }
    ?>
</body>
</html>