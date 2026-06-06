<?php
$lang = $_GET['lang'] ?? 'gr';
?>

<!DOCTYPE html>
<html lang="el">
<head>
<meta charset="UTF-8">
<title>Contact</title>
<link rel="stylesheet" href="css/style.css">
</head>
<meta charset="UTF-8">
<title>Contact</title>
<link rel="stylesheet" href="css/style.css">
</head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Επικοινωνία - AutoWorld</title>

<link rel="stylesheet" href="/AutoWorld/css/style.css">

<style>

.contact-section{
padding:80px 20px;
display:flex;
justify-content:center;
align-items:center;
}

.contact-box{
background:#222;
padding:40px;
border-radius:20px;
border:2px solid red;
width:700px;
max-width:90%;
text-align:center;
box-shadow:0 0 20px rgba(255,0,0,0.3);
}

.contact-box h1{
color:red;
margin-bottom:25px;
}

.contact-info{
margin-top:20px;
font-size:20px;
line-height:2;
}

.contact-info p{
margin:10px 0;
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

<section class="contact-section">

<div class="contact-box">

<h1>Επικοινωνήστε Μαζί Μας</h1>

<p>
Η ομάδα της AutoWorld είναι πάντα διαθέσιμη για πληροφορίες,
κρατήσεις και ειδικά αιτήματα.
</p>

<div class="contact-info">

<p>📍 26ης Οκτωβρίου 90, Θεσσαλονίκη, Τ.Κ. 54627</p>

<p>📞 +30 2310 123456</p>

<p>📱 +30 697 1234567</p>

<p>✉ info@autoworld.gr</p>

<p>🕒 Δευτέρα - Σάββατο: 09:00 - 21:00</p>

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