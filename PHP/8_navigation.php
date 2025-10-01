<?php
// Define pages in a table, finish creating the table below
$pages = [
    'Homepage' => '8_homepage.php',
    'Products' => '8_products.php',
    'Contact' => '8_contact.php'
];

// Get the file name of the current page
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav>
    <ul>
       <!-- // Step through the pages with a foreach statement. Set the class="active" to the <li> element of the current page. Create href links in a loop.  -->
        <?php foreach ($pages as $name => $url): ?>
            <li class="<?php if ($current_page == $url) echo 'active'; ?>">
                <a href="<?php echo $url; ?>"><?php echo $name; ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
