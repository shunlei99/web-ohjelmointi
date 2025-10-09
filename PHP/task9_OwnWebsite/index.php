<?php include 'header.php'; ?>

<h1>Welcome to Shun Restaurant</h1>
<p>Check out our delicious menu below!</p>

<?php
// Sample data arrays for each category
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
    ]
];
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
    ]
];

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
    ]
];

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
    ]
];

// Function to display first 4-5 items
function display_home_items($items, $limit=4){
    echo '<div class="menu-row">';
    for($i=0; $i<min($limit, count($items)); $i++){
        $item = $items[$i];
        echo '<div class="menu-item">';
        echo '<img src="'.$item["image"].'" alt="'.$item["name"].'">';
        echo '<h3>'.$item["name"].'</h3>';
        echo '<p class="price">'.number_format($item["price"],2).' €</p>';
        echo '</div>';
    }
    echo '</div>';
}
?>

<!-- Starters -->
<h2>Starters</h2>
<?php display_home_items($starters, 5); ?>
<a href="starters.php" class="view-all-btn">View All</a>

<!-- Main Courses -->
<h2>Main Courses</h2>
<?php display_home_items($main_courses, 5); ?>
<a href="main_courses.php" class="view-all-btn">View All</a>

<!-- Desserts -->
<h2>Desserts</h2>
<?php display_home_items($desserts, 5); ?>
<a href="desserts.php" class="view-all-btn">View All</a>

<!-- Drinks -->
<h2>Drinks</h2>
<?php display_home_items($drinks, 5); ?>
<a href="drinks.php" class="view-all-btn">View All</a>

<?php include 'footer.php'; ?>
