<?php
// PHP task 7: Order form prototype



// Copy the function from task 6
function calculateShippingCosts($delivery_method)
{
    $price = -1;
    switch ($delivery_method) {
        case "Nouto":
            $price = 0.0;
            break;
        case "Postipaketti":
            $price = 6.90;
            break;
        case "Kotiinkuljetus":
            $price = 12.50;
            break;
        default:
            $price = -1;
    }
    return $price;
}

// Initialize the variables so that they exist even if the form has not been submitted
$summary = null;

// Get submitted values or set defaults
$product_quantity = $_POST["number"] ?? 1;
$delivery_method = $_POST["delivery-method"] ?? "Nouto";

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve data from the form

    // Product information
    $product_name = "Electric scooter";
    $product_price = 349.90;
    $product_quantity = $_POST["number"] ?? 1;

    // Calculations
    $subtotal = $product_price * $product_quantity;
    $shipping_cost = calculateShippingCosts($_POST["delivery-method"] ?? "Nouto");
    $total = $subtotal + $shipping_cost;

    // Build a summary variable for printing
    $summary = "<h3>Tialauksen yhteenveto</h3>";
    //$summary .= "<p>Product: $product_name</p>";
    $summary .= "<p>Määrä: $product_quantity kpl</p>";
    $summary .= "<p>Valisumma: " . number_format($subtotal, 2, ",", ".") . " €</p>";
    $summary .= "<p>Toimitustapa: " . htmlspecialchars($_POST["delivery-method"] ?? "Nouto") . "</p>";
    $summary .= "<p>Toimituskulut: " . number_format($shipping_cost, 2, ",", ".") . " €</p>";
    $summary .= "<p>Yhteensä: " . number_format($total, 2, ",", ".") . " €</p>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            margin: 0;
            padding: 0;
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            width: 420px;
            text-align: left;
            /* 🔹 Left align text */
            transition: transform 0.3s ease;
        }

        .container:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.25);
        }

        h1 {
            margin-bottom: 20px;
            color: #333;
            text-align: center;
            /* Keep main heading centered */
        }

        h3 {
            margin-top: 10px;
            margin-bottom: 10px;
            color: #222;
        }

        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
            color: #444;
        }

        input[type="number"],
        select {
            width: 100%;
            /* same width */
            padding: 10px;
            /* same padding */
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            /* 🔹 ensures equal width */
            font-size: 14px;
        }

        .btn-calculate {
            margin-top: 20px;
            padding: 12px;
            width: 100%;
            /* 🔹 Full width button */
            background: #4c6fafff;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-calculate:hover {
            background: #456fa0ff;
        }


        .line {
            margin: 20px 0;
            border: none;
            border-top: 2px solid #ddd;
            /* 🔹 line under submit */
        }


        .summary {
            margin-top: 25px;
            padding: 15px;
            border-radius: 12px;
            background: #f9fafc;
            box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Tilaa tuote</h1>

        <form action="" method="post">
            <h3>Tuote: Sähköpotkulauta (349,90 €/kpl)</h3>
            <label for="number">Määrä:</label>
            <input type="number" name="number" min="1" value="<?php echo htmlspecialchars($product_quantity); ?>">

            <label for="delivery-method">Toimitustapa:</label>
            <select id="delivery-method" name="delivery-method">
                <option value="Nouto" <?php if ($delivery_method == "Nouto")
                    echo "selected"; ?>>Nouto (0,00 €)</option>
                <option value="Postipaketti" <?php if ($delivery_method == "Postipaketti")
                    echo "selected"; ?>>Postipaketti (6,90 €)   
                </option>
                <option value="Kotiinkuljetus" <?php if ($delivery_method == "Kotiinkuljetus")
                    echo "selected"; ?>>
                    Kotiinkuljetus (12,50 €)</option>
            </select><br>
            <button type="submit" class="btn-calculate">Laske hinta</button>
        </form>

        <!-- Line under button -->
        <hr class="line">

        <?php
        // Print the summary if it has been calculated
        echo $summary;
        ?>
    </div>
</body>

</html>