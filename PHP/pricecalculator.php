<!DOCTYPE html>
<html lang="fi">

<head>
    <meta charset="UTF-8">
    <title>Price Calculator</title>
</head>

<body>
    <h1>Product Price information</h1>
    <?php
    // 1. Defining variables
    $product_name = "Electric Scooter";
    $price_per_piece = 349.90; // (floating number, price per piece)
    $number_of_pieces = 2; // (integer)
    $discount_percentage = 15; // (integer)
    
    // 2. Calculations
    $total_price = $price_per_piece * $number_of_pieces;
    $discount_eur = $total_price * ($discount_percentage / 100);
    $final_price = $total_price - $discount_eur;

    // 3. Printing data to the browser
    echo "Product name: ", $product_name, "<br>";
    echo "Price per piece: ", number_format($price_per_piece, 2, ",", "."), " €<br>";
    echo "Number of pieces: ", $number_of_pieces, " kpl<br>";
    echo "------------------------------------<br>";
    echo " Total price: ", number_format($total_price, 2, ",", "."), " €<br>";
    echo "Discount (", $discount_percentage, "%): ", number_format($discount_eur, 2, ",", "."), " €<br>";
    echo "------------------------------------<br>";
    echo " <b>Final price: ", number_format($final_price, 2, ",", "."), " €</b><br>";
    // number_format() formats a number. For example: number_format(number, number_of_decimals, decimal separator, thousand separator)
    ?>
</body>

</html>