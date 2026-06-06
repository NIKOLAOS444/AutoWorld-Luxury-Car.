<?php
$lang = $_GET['lang'] ?? 'gr';

$car = $_GET['car'] ?? 'Unknown Car';
?>

<!DOCTYPE html>
<html lang="el">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Κράτηση Αυτοκινήτου</title>

<link rel="stylesheet" href="/AutoWorld/css/style.css">

<style>

.booking-section{
padding:60px;
text-align:center;
}

.booking-section h1{
color:red;
margin-bottom:20px;
}

.booking-form{
width:400px;
max-width:90%;
margin:auto;
display:flex;
flex-direction:column;
gap:15px;
}

.booking-form input{
padding:15px;
border:none;
border-radius:8px;
font-size:16px;
}

.booking-form button{
padding:15px;
background:red;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
font-size:18px;
}

.booking-form button:hover{
background:#cc0000;
}

</style>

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

<section class="booking-section">

<h1>Κράτηση Αυτοκινήτου</h1>

<h2><?php echo $car; ?></h2>

<form class="booking-form">

<input
type="text"
placeholder="Ονοματεπώνυμο"
required>

<input
type="email"
placeholder="Email"
required>

<input
type="text"
placeholder="Τηλέφωνο"
required>

<label>Ημερομηνία Παραλαβής</label>

<input
type="date"
required>

<label>Ημερομηνία Επιστροφής</label>

<input
type="date"
required>

<button type="submit">

Ολοκλήρωση Κράτησης

</button>

</form>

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