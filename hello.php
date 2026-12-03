<?php
/*
Full Stack Web Development
Nur Syahirah Afrina Binti Sahril

Activity : My First PHP project
*/

//This line prints a messsage to the browser
 echo "Hello World!";

# You can also include HTML tags inside echo
 echo "<h1>Welcome to PHP Programming</h1>";
 echo "<br>";
 echo "<h2>Selamat Datang</h2>";
?>

<?php
 $nama ="Afrina";
 $umur = 19;
 $berat = 50;
 $isStudent = false;

 //Display output
   echo $nama . "<br>";
   echo $umur ."<br>";
   echo $isStudent;
?>

<?php
 $nama = "Afrina";

 echo "Name $nama"; // produces -- Name Afrina
 echo "<br>";
 echo 'Name $nama'; //produces -- Name $nama
?>

<?php
// 1. Defining constant
 define("TAX_RATE", 0.20); //6% Sales Tax

// 2.Declaring Variables
 $itemName = "keyboard";
 $price = 2500;

// 3. Calculation
 $totalTax = $price * TAX_RATE;
 $totalPrice = $price + $totalTax;

// 4. Output
 echo "Item:" .$itemName . "<br>";
 echo "Base Price: RM" .$totalPrice;