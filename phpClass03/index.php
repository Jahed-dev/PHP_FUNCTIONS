
<!-- here used most useing popular function -->
<?php

$password ="1234";

print_r(password_hash($password,PASSWORD_BCRYPT));//this is useing for safest passoword store.
echo "<br>"."  ";
print_r(strlen(password_hash($password,PASSWORD_BCRYPT)));//this is useing for safest passoword store.
echo " "."this is password_hash function length"." ";
echo "<br>";
$jahed = "123";
var_dump(md5($jahed));// as usual not used md5, Because this is risky.
echo"<br>";
$anotherPass= "jahed";
var_dump(sha1($anotherPass));// also sha1 is risky
echo "<br>";
?>
<?php
 function test($fnName,$details){
    echo "hlw i am $fnName and my location is $details";
 }
  function onlyName($fnName){
    echo "hlw i am $fnName";
 }
 test("jahed","raozan");
 echo "<br>";
 onlyName("Niloy");
echo "<br>";
echo "<br>";
?>

<?php 
$name ="jahed";

echo ucfirst("$name");
echo "<br>";

echo strlen($name);
echo "<br>";

echo strrev($name);
echo "<br>";

$txt = "you are looking very bad. also you are narrow minded person also you are unlucky person";
print_r(str_replace(["bad","narrow","unlucky"],["good","borrowed","lucky"],$txt));//for useing replace perpose.
echo "<br>";

$number =12323;//reverse function.
echo strrev($number);
echo "<br>";

$location = "i am a web developer";//check string position. 
var_dump(strpos($location,"developer",15));
echo "<br>";


?>


