<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Homepage - Our Company</title>
    <style>
        /* Active link highlighting */
        nav ul li.active a {
            background-color: #007bff;
            color: white;
        }
        
      /* Add the rest of the formatting yourself here */
         /* Active link highlighting */
        nav ul li.active a {
            background-color: #007bff;
            color: white;
        }

        /* Add the rest of the formatting yourself here */

        /* Navigation bar container */
        nav ul {
            list-style: none;
            /* Remove bullets */
            padding: 0;
            margin: 0;
            display: flex;
            /* Arrange horizontally */
            background-color: #f2f2f2;
            /* Navbar background */
            border-radius: 8px;
            overflow: hidden;
        }

        /* Individual list items */
        nav ul li {
            margin: 0;
        }

        /* Links inside nav */
        nav ul li a {
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            color: #333;
            transition: background 0.3s, color 0.3s;
        }

        /* Hover effect */
        nav ul li a:hover {
            background-color: #007bff;
            color: white;
        }

        /* Active link highlighting */
        nav ul li.active a {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>
    <header>
        <!-- /* php include can be added here */  -->
        <?php include '8_navigation.php'; ?>
    </header>

    <main>
    <h1>
        Welcome to the product page!</h1>
        <p>This is the main page of our site with dynamic navigation.</p>
    </main>
</body>
</html>