<?php include 'header.php'; ?>

<h2>Drinks menu</h2>

<?php
$drinks = [
    [
        "name" => "Coca Cola",
        "price" => 2.50,
        "image" => "images/CocaCola.png",
        "desc" => "Classic refreshing cola drink served chilled."
    ],
    [
        "name" => "Sprite",
        "price" => 2.20,
        "image" => "images/sprite.jpg",
        "desc" => "Lemon-lime soda with crisp, clean taste."
    ],
    [
        "name" => "Lemonade",
        "price" => 2.00,
        "image" => "images/lemonade.jpeg",
        "desc" => "Freshly squeezed lemons with sugar and ice."
    ],
    [
        "name" => "Iced Tea",
        "price" => 2.50,
        "image" => "images/iced_tea.png",
        "desc" => "Cool black tea with lemon and mint."
    ],
    [
        "name" => "Coffee",
        "price" => 2.50,
        "image" => "images/coffee.jpg",
        "desc" => "Rich and aromatic coffee served hot."
    ],
    [
        "name" => "Avocado Juice",
        "price" => 2.50,
        "image" => "images/avocado_juice.jpg",
        "desc" => "Creamy avocado blended with milk and sugar."
    ],
    [
        "name" => "Express Coffee",
        "price" => 2.50,
        "image" => "images/expresso.jpg",
        "desc" => "Rich and aromatic coffee served hot."
    ],
    [
        "name" => "Black Coffee",
        "price" => 2.50,
        "image" => "images/black_coffee.jpg",
        "desc" => "Rich and aromatic coffee served hot."
    ]
];

echo '<div class="menu-row">';
foreach($drinks as $drink){
    echo '<div class="menu-item">';
    echo '<img src="'.$drink["image"].'" alt="'.$drink["name"].'">';
    echo '<h3>'.$drink["name"].'</h3>';
    echo '<p class="price">'.number_format($drink["price"],2).' €</p>';
    echo '<p>'.$drink["desc"].'</p>';
    echo '</div>';
}
echo '</div>';
?>

<?php include 'footer.php'; ?>
