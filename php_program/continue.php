<?php

//"The PHP continue statement skips the current iteration of a loop and continues with the next one."


for ($x = 0; $x < 10; $x++) {
  if ($x == 4) {
    continue;
  }
  echo "The number is: $x <br>";
}