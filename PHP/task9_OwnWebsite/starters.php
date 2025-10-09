<?php include 'header.php'; ?>

<h2>Starters menu</h2>

<?php
$starters = [
    [
        "name" => "Spring Rolls",
        "price" => 7.50,
        "image" => "images/spring_roll.jpg",
        "desc" => "Crispy spring rolls filled with vegetables."
    ],
    [
        "name" => "Garlic Bread",
        "price" => 6.20,
        "image" => "images/garlic_bread.jpg",
        "desc" => "Toasted bread with garlic and herbs."
    ],
    [
        "name" => "Hamburger",
        "price" => 8.00,
        "image" => "images/hamburger.jpg",
        "desc" => "Juicy hamburger with lettuce and tomato."
    ],
    [
        "name" => "French Fries",
        "price" => 8.50,
        "image" => "images/french_fries.jpg",
        "desc" => "Crispy French fries served with ketchup."
    ],
    [
        "name" => "Mushroom salad",
        "price" => 8.50,
        "image" => "images/mushroom_salad.jpg",
        "desc" => "Fresh salad with mushrooms and herbs."
    ],
    [
        "name" => "Tea leaf salad",
        "price" => 9.50,
        "image" => "images/tea_leaf_salad.jpg",
        "desc" => "Fresh salad with tea leaves and herbs."
    ]
];

echo '<div class="menu-row">';
foreach($starters as $starter){
    echo '<div class="menu-item">';
    echo '<img src="'.$starter["image"].'" alt="'.$starter["name"].'">';
    echo '<h3>'.$starter["name"].'</h3>';
    echo '<p class="price">'.number_format($starter["price"],2).' €</p>';
    echo '<p>'.$starter["desc"].'</p>';
    echo '</div>';
}
echo '</div>';
?>

<?php include 'footer.php'; ?>
