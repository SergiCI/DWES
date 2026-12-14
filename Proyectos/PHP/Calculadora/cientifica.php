<?php
  //crear variables
    $a= 4;
    $b= 2;
    //suma
    echo"$a + $b =".  $a + $b. "<br>";
     //resta
     echo"$a - $b =". $a - $b. "<br>";
     //multiplicación
     echo"$a * $b =". $a * $b. "<br>";
     //división
     echo"$a / $b =". $a / $b. "<br>";
     //modulo
     echo "$a % $b = ". $a % $b. "<br>";
     //exponencial
     echo "$a ** $b =". $a**$b. "<br>";
     //contrario
     echo "Contrario de ". $a. "= ". -$a. "<br>";
     //preincremento
     echo "Preincremento de ". $a. ": ". ++$a. "<br>";
     //postincremento
      echo "Postincremento de ". $a. ": ". $a++. "<br>";
     //predecremento
     echo "Predecremento de ". $a. ": ". --$a. "<br>";
     //postdecremento
     echo "Postdecremento de ". $a. ": ". $a--. "<br>";
     //comparacion
     echo "Comparación de datos: ". $a == $b. "<br>";
     echo "Comparación de datos y tipo: ". $a === $b. "<br>";
     //diferencia
      echo "Diferencia de datos: ". $a != $b. "<br>";
     echo "Diferencia de datos y tipo: ". $a !== $b. "<br>";
     // mayor/menor
     echo "$a menor que $b?: ". $a < $b. "<br>";
     echo "$a menor o igual que $b?: ". $a <= $b. "<br>";
     echo "$a mayor que $b?: ". $a > $b. "<br>";
     echo "$a mayor o igual que $b?: ". $a >= $b. "<br>";
     //and or xor not
     echo "And: ". $a && $b. "<br>";
     echo "Or: ". $a || $b. "<br>";
     echo "Not $a: ". !$a. "<br>";
     echo "Xor: ". $a xor $b. "<br>";
     ?>