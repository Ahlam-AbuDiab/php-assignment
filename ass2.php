<?php
  echo "Solution of assignment2: "."<br>";
  echo "1- Applying math function: "."<br>";
  $xabs = -4;
  echo "abs function: " . abs($xabs)."<br>";  
  $xround = 5.8;
  echo "round function: " . round($xround)."<br>";
  echo "pi function: " . pi()."<br>";
  echo "round function with pi: " . round(pi(),2)."<br>";
  echo "min function: " . min(50,60,40)."<br>";
  echo "______________________________________"."<br>";
  echo "2- Create a constant: "."<br>";
  echo "I use two ways to creat the constant by 'const' or by 'define': "."<br>";
  const MESSAGE = "Hello World";
  echo "value of the constant: " . MESSAGE . "<br>";
  define("MESSAGES","Hello World");
  echo MESSAGES ."<br>";
  echo "______________________________________"."<br>";
  echo "3- Print the directory and file name with file path: "."<br>";
  echo  __FILE__ ."<br>";
  echo "______________________________________"."<br>";
  echo "4- Create two variable with int type: "."<br>";
  $x = 30;
  $y = 20;
  echo "a- Apply arthmetic operations: "."<br>";
  echo $x + $y ."<br>";
  echo $x - $y ."<br>";
  echo $x * $y ."<br>";
  echo $x / $y ."<br>";
  echo $x % $y ."<br>";
  echo "b- apply comparison operators: "."<br>";
  var_dump($x < $y);
  echo "<br>";
  var_dump($x == $y);
  echo "<br>";
  var_dump($x > $y);
  echo "<br>";
  var_dump($x != $y);
  echo "<br>";
  echo "c- Apply increment/decrement operators: "."<br>";
  echo ++$x."<br>";
  echo --$y."<br>";
  echo "I declared the variable again because its affect with incremant and decremant: "."<br>";
  $y = 20;
  $x = 30;
  echo $x++."<br>";
  echo $y--."<br>";
  echo "______________________________________"."<br>";
  echo "5- Create string value: "."<br>";
  $strVariable = "Ahlam Diab";
  echo $strVariable."<br>";
  if(strlen($strVariable)>=7){
    echo "The length= ".strlen($strVariable)." so it is "."accepted value" . "<br>";
  }else{
    echo "The length= ".strlen($strVariable)." so it is "."rejected value" . "<br>";
  }
  echo "______________________________________"."<br>";
  echo "6- Create indexed array:  " . "<br>";
  $number =  array(20,15,34,6);
  for($i = 0 ; $i< count($number);$i++){
    echo $number[$i].",  ";
  }
  echo "<br>";
  echo "Sort Array: "."<br>";
  sort($number);
  var_dump($number);
  echo "<br>";
  echo "______________________________________"."<br>";
  echo "7- Creating associative array: "."<br>";
  $info = array("name"=>"Ahlam Abu Diab","stdID"=>"220223260","major"=>"SD","Year"=>"3");
  var_dump($info);
  echo "<br>";
  echo "a- Print values: "."<br>";
  echo "my name: ".$info["name"]."<br>";
  echo "my stdID: ".$info["stdID"]."<br>";
  echo "my major: ".$info["major"]."<br>";
  echo "Year: ".$info["Year"]."<br>";
  echo "b- Print keys and values: "."<br>";
  foreach ($info as $key => $value) {
    echo $key . " => " . $value ."<br>";
  }
  echo "______________________________________"."<br>";
  echo "8- Creating function: "."<br>";
  $c= 67;
  function isEven(int $c){
    if($c%2 == 0){
      echo "is even "."<br>";
    }else{
      echo "is odd "."<br>";
    }
  }
  isEven($c);
?>