
<?php

//"You can have if statements inside other if statements.
//  This is called a nested if statement."

$a = 13;

if ($a > 10) {
  echo "Above 10";
  if ($a > 20) {
    echo " and also above 20";
  } else {
    echo " but not above 20";
  }
}
?>