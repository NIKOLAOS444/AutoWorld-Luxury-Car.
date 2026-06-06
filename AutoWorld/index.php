<?php
$lang = $_GET['lang'] ?? 'gr';
?>
<!DOCTYPE html>
<html lang="el">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AutoWorld</title>

<link rel="stylesheet" href="/AutoWorld/css/style.css">

</head>

<body>

<nav>

<div class="logo">
AUTO<span>WORLD</span>
</div>

<ul>
<li><a href="/AutoWorld/index.php?lang=<?php echo $lang; ?>">
<?php echo ($lang == 'en') ? 'Home' : 'Αρχική'; ?>
</a></li>

<li><a href="/AutoWorld/cars.php?lang=<?php echo $lang; ?>">
<?php echo ($lang == 'en') ? 'Cars' : 'Αυτοκίνητα'; ?>
</a></li>

<li><a href="/AutoWorld/contact.php?lang=<?php echo $lang; ?>">
<?php echo ($lang == 'en') ? 'Contact' : 'Επικοινωνία'; ?>
</a></li>
</ul>

<div class="language">
<a href="?lang=gr">GR</a>
<a href="?lang=en">EN</a>
</div>

</nav>

<header class="hero">

    <h2>Καλωσήρθατε στην AutoWorld</h2>

    <p>
        Ενοικίαση πολυτελών αυτοκινήτων υψηλών επιδόσεων.
    </p>

    <div class="stats">
    <div>
        <h2>9+</h2>
        <p>Luxury Cars</p>
    </div>

    <div>
        <h2>500+</h2>
        <p>Happy Customers</p>
    </div>

    <div>
        <h2>24/7</h2>
        <p>Support</p>
    </div>
</div>

</header>

<section class="about">

    <h2>Σχετικά με εμάς</h2>

    <p>
        Η AutoWorld προσφέρει Lamborghini, Ferrari, Porsche,
        BMW και Mercedes για ενοικίαση σε όλη την Ελλάδα.
    </p>

</section>

<footer>

</footer>
<section class="about">
</section>

<footer>



<p>
📍 26ης Οκτωβρίου 90, Θεσσαλονίκη |
📞 +30 2310 123456 |
✉ info@autoworld.gr
</p>

</footer>

</body>
</html>
</body>
</html>