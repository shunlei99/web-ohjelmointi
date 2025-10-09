<?php include 'header.php'; ?>

<h2>Main course menu</h2>

<?php
$main_courses = [
    [
        "name" => "Fried noodle",
        "price" => 15.50,
        "image" => "images/fried_noodle.jpg",
        "desc" => "Delicious fried noodles with vegetables."
    ],
    [
        "name" => "Fish and chip",
        "price" => 17.20,
        "image" => "images/fish_and_chip.jpg",
        "desc" => "Crispy fish served with golden fries."
    ],
    [
        "name" => "Smoked salmon",
        "price" => 22.00,
        "image" => "images/smoked_salmon.jpg",
        "desc" => "Delicious smoked salmon with cream cheese."
    ],
    [
        "name" => "Grilled chicken",
        "price" => 15.50,
        "image" => "images/grilled_chicken.jpg",
        "desc" => "Juicy grilled chicken served with vegetables."
    ],
    [
        "name" => "Shan noodle",
        "price" => 13.50,
        "image" => "images/shan_noodle.jpg",
        "desc" => "A simple yet flavourful dish made with rice noodles, a spiced tomato based sauce, and a choice of protein, usually chicken or pork. They can be served either dry or as a soup."
    ],
    [
        "name" => "Prawn curry",
        "price" => 15.50,
        "image" => "images/prawn_curry.jpg",
        "desc" => "Succulent prawns cooked in a rich curry sauce."
    ],
    [
        "name" => "Rice with curry",
        "price" => 16.50,
        "image" => "images/rice_with_curry.jpg",
        "desc" => "Fragrant rice served with a rich curry sauce."
    ],
    [
        "name" => "Steak",
        "price" => 16.50,
        "image" => "images/steak.jpg",
        "desc" => "Juicy grilled steak served with vegetables."
    ]
];

echo '<div class="menu-row">';
foreach($main_courses as $course){
    echo '<div class="menu-item">';
    echo '<img src="'.$course["image"].'" alt="'.$course["name"].'">';
    echo '<h3>'.$course["name"].'</h3>';
    echo '<p class="price">'.number_format($course["price"],2).' €</p>';
    echo '<p>'.$course["desc"].'</p>';
    echo '</div>';
}
echo '</div>';
?>

<?php include 'footer.php'; ?>
