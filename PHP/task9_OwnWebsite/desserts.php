
<?php include 'header.php'; ?>

<h2>Desserts menu</h2>

<?php
$desserts = [
    [
        "name" => "Ice cream",
        "price" => 2.50,
        "image" => "images/ice_cream.jpg",
        "desc" => "Classic refreshing ice cream served chilled."
    ],
    [
        "name" => "Pancakes",
        "price" => 2.20,
        "image" => "images/pancake.jpg",
        "desc" => "Fluffy pancakes served with syrup."
    ],
    [
        "name" => "Chocolate Cake",
        "price" => 2.00,
        "image" => "images/chocolate_cake.jpg",
        "desc" => "Rich chocolate cake with creamy frosting."
    ],
    [
        "name" => "Strawberry Shortcake",
        "price" => 2.50,
        "image" => "images/strawberry_shortcake.jpg",
        "desc" => "Layers of strawberries and cream on a light sponge."
    ],
    [
        "name" => "Pudding",
        "price" => 2.50,
        "image" => "images/pudding.jpg",
        "desc" => "Rich and creamy pudding served chilled."
    ],
    [
        "name" => "Chocolate hazelnut",
        "price" => 2.00,
        "image" => "images/chocolate_hazelnut.jpg",
        "desc" => "Rich chocolate cake with creamy frosting."
    ],
    [
        "name" => "Layered chocolate",
        "price" => 2.50,
        "image" => "images/layered_chocolate.jpeg",
        "desc" => "Rich chocolate cake with layers of creamy frosting."
    ],
    [
        "name" => "Fried ice cream",
        "price" => 2.50,
        "image" => "images/fried_ice_cream.jpg",
        "desc" => "Crispy on the outside, creamy on the inside."
    ]
];

echo '<div class="menu-row">';
foreach($desserts as $dessert){
    echo '<div class="menu-item">';
    echo '<img src="'.$dessert["image"].'" alt="'.$dessert["name"].'">';
    echo '<h3>'.$dessert["name"].'</h3>';
    echo '<p class="price">'.number_format($dessert["price"],2).' €</p>';
    echo '<p>'.$dessert["desc"].'</p>';
    echo '</div>';
}
echo '</div>';
?>

<?php include 'footer.php'; ?>
