<?php
$car = $_GET['car'] ?? '';

$cars = [
"huracan" => ["name"=>"Lamborghini Huracán","image"=>"huracan.jpg","hp"=>"640 HP","price"=>"950€ / ημέρα","engine"=>"5.2L V10","speed"=>"325 km/h","desc"=>"Ιδανική επιλογή για μοναδική εμπειρία οδήγησης."],
"aventador" => ["name"=>"Lamborghini Aventador","image"=>"aventador.jpg","hp"=>"740 HP","price"=>"1200€ / ημέρα","engine"=>"6.5L V12","speed"=>"350 km/h","desc"=>"Ένα εντυπωσιακό supercar με απίστευτη δύναμη."],
"f8" => ["name"=>"Ferrari F8 Tributo","image"=>"f8.jpg","hp"=>"720 HP","price"=>"1100€ / ημέρα","engine"=>"3.9L V8 Twin Turbo","speed"=>"340 km/h","desc"=>"Ιταλική πολυτέλεια και κορυφαίες επιδόσεις."],
"roma" => ["name"=>"Ferrari Roma","image"=>"roma.jpg","hp"=>"620 HP","price"=>"850€ / ημέρα","engine"=>"3.9L V8","speed"=>"320 km/h","desc"=>"Κομψό και γρήγορο αυτοκίνητο για πολυτελείς μετακινήσεις."],
"m4" => ["name"=>"BMW M4 Competition","image"=>"m4.jpg","hp"=>"510 HP","price"=>"450€ / ημέρα","engine"=>"3.0L Twin Turbo","speed"=>"290 km/h","desc"=>"Σπορ χαρακτήρας με καθημερινή άνεση."],
"amggt" => ["name"=>"Mercedes AMG GT","image"=>"amggt.jpg","hp"=>"585 HP","price"=>"700€ / ημέρα","engine"=>"4.0L V8","speed"=>"318 km/h","desc"=>"Πολυτελές γερμανικό sportscar."],
"gclass" => ["name"=>"Mercedes G63 AMG","image"=>"gclass.jpg","hp"=>"585 HP","price"=>"800€ / ημέρα","engine"=>"4.0L V8","speed"=>"240 km/h","desc"=>"Πολυτελές SUV με δυναμική εμφάνιση."],
"turbos" => ["name"=>"Porsche 911 Turbo S","image"=>"turbos.jpg","hp"=>"650 HP","price"=>"750€ / ημέρα","engine"=>"3.8L Boxer","speed"=>"330 km/h","desc"=>"Κορυφαία Porsche για απόλυτη οδηγική εμπειρία."],
"cayenne" => ["name"=>"Porsche Cayenne Turbo GT","image"=>"cayenne.jpg","hp"=>"640 HP","price"=>"650€ / ημέρα","engine"=>"4.0L Twin Turbo","speed"=>"300 km/h","desc"=>"Γρήγορο πολυτελές SUV για κάθε διαδρομή."]
];

if(!isset($cars[$car])){
die("Το αυτοκίνητο δεν βρέθηκε.");
}

$data = $cars[$car];
?>

<!DOCTYPE html>
<html lang="el">
<head>
<meta charset="UTF-8">
<title><?php echo $data['name']; ?></title>
<link rel="stylesheet" href="/AutoWorld/css/style.css">
</head>
<body>

<nav>

<div class="logo">
AUTO<span>WORLD</span>
</div>

<ul>
<li><a href="/AutoWorld/index.php">Αρχική</a></li>
<li><a href="/AutoWorld/cars.php">Αυτοκίνητα</a></li>
<li><a href="/AutoWorld/contact.php">Επικοινωνία</a></li>
</ul>

<div class="language">
<a href="#">GR</a>
<a href="#">EN</a>
</div>

</nav>

<section class="details-section">


</form>

<br>
<a href="/AutoWorld/cars.php" class="btn">Πίσω στα Αυτοκίνητα</a>

</section>

</body>
</html>
<div style="padding:50px;text-align:center;">

<img src="/AutoWorld/image/<?php echo $data['image']; ?>" class="details-img">

<h1><?php echo $data['name']; ?></h1>

<h2><?php echo $data['price']; ?></h2>

<p><b>Ιπποδύναμη:</b> <?php echo $data['hp']; ?></p>

<p><b>Κινητήρας:</b> <?php echo $data['engine']; ?></p>

<p><b>Τελική Ταχύτητα:</b> <?php echo $data['speed']; ?></p>

<p><?php echo $data['desc']; ?></p>

<br><br>

<a href="/AutoWorld/booking.php?car=<?php echo urlencode($data['name']); ?>" class="btn">
Κάντε Κράτηση
</a>

<br><br>

<a href="/AutoWorld/cars.php" class="btn">
Πίσω στα Αυτοκίνητα
</a>

</div>