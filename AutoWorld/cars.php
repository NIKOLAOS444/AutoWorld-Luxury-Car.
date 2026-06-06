<?php
$lang = $_GET['lang'] ?? 'gr';
?>
<!DOCTYPE html>
<html lang="el">
<head>
<meta charset="UTF-8">
<title>AutoWorld - Αυτοκίνητα</title>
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

<section class="cars-section">
<h2>Luxury Car Rentals</h2>
<p>Πάτησε πάνω σε ένα αυτοκίνητο για λεπτομέρειες και κράτηση.</p>

<div class="cars-container">

<a href="/AutoWorld/details.php?car=huracan" class="car-link">
<div class="car-card">
<img src="/AutoWorld/image/huracan.jpg">
<h3>Lamborghini Huracán</h3>
<p>950€ / ημέρα</p>
</div>
</a>

<a href="/AutoWorld/details.php?car=aventador" class="car-link">
<div class="car-card">
<img src="/AutoWorld/image/aventador.jpg">
<h3>Lamborghini Aventador</h3>
<p>1200€ / ημέρα</p>
</div>
</a>

<a href="/AutoWorld/details.php?car=f8" class="car-link">
<div class="car-card">
<img src="/AutoWorld/image/f8.jpg">
<h3>Ferrari F8 Tributo</h3>
<p>1100€ / ημέρα</p>
</div>
</a>

<a href="/AutoWorld/details.php?car=roma" class="car-link">
<div class="car-card">
<img src="/AutoWorld/image/roma.jpg">
<h3>Ferrari Roma</h3>
<p>850€ / ημέρα</p>
</div>
</a>

<a href="/AutoWorld/details.php?car=m4" class="car-link">
<div class="car-card">
<img src="/AutoWorld/image/m4.jpg">
<h3>BMW M4 Competition</h3>
<p>450€ / ημέρα</p>
</div>
</a>

<a href="/AutoWorld/details.php?car=amggt" class="car-link">
<div class="car-card">
<img src="/AutoWorld/image/amggt.jpg">
<h3>Mercedes AMG GT</h3>
<p>700€ / ημέρα</p>
</div>
</a>

<a href="/AutoWorld/details.php?car=gclass" class="car-link">
<div class="car-card">
<img src="/AutoWorld/image/gclass.jpg">
<h3>Mercedes G63 AMG</h3>
<p>800€ / ημέρα</p>
</div>
</a>

<a href="/AutoWorld/details.php?car=turbos" class="car-link">
<div class="car-card">
<img src="/AutoWorld/image/turbos.jpg">
<h3>Porsche 911 Turbo S</h3>
<p>750€ / ημέρα</p>
</div>
</a>

<a href="/AutoWorld/details.php?car=cayenne" class="car-link">
<div class="car-card">
<img src="/AutoWorld/image/cayenne.jpg">
<h3>Porsche Cayenne Turbo GT</h3>
<p>650€ / ημέρα</p>
</div>
</a>

</div>
</section>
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