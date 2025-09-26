
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Shipping Cost Calculator</title>
</head>
<body>
    <h1>Laske toimituskulut</h1>
    <?php
    // 1. Defining a function containing the switch statement
    function calculateShippingCosts($delivery_method)
    {
        $price = -1;
        switch ($delivery_method) {
            case "Pickup":
                $price = 0.0;
                break;
            case "Postal Package":
                $price = 6.90;
                break;
            case "Home Delivery":
                $price = 12.50;
                break;
            default:
                $price = -1;
        }
        return $price;
    }

    // 2. Calling the function and processing the results
    $selected_method = "Postal Package"; // Change this value to test different delivery methods
    $price = calculateShippingCosts($selected_method);
    echo "<p>Valittu toimitustapa: $selected_method</p>";

    // if statement to print the result (if the price variable is not -1)
    if ($price > -1) {
        echo "<p>Toimituskulut: " . number_format($price, 2, ",", ".") . " €.</p>";
    } else {
        echo "<p>Virheellinen toimitustapa.</p>";
    }
    ?>
</body>
</html>


