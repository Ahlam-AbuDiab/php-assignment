<?php
//This solution was completely done by my own efforts. ِ
//creat 4 variables with different types, I ues $ to declare the variables :
 $name = "Ahlam Ragaa Abu Diab";
 $id = 220223260;
 $average = 89.60;
 $isGraduted = false;
 /*print the dataType of the variables we have two method to get it :
 1-gettype   حتى نطبعهاecho بترجع فقط نوع المتغير وبنستخدم معها جملة الطباعة 
 2-var_dump بترجع نوع المتغير بالاضافة الى قيمة المتغير واذا كان المتغير نص هترجع كمان الطول ويمكن استخدامها من دون جملة الطباعة 
 so I use gettype only one and then I use var_dump.
 */
 echo "The data type of the variable: "."<br>";
 echo ($name.": ".gettype ($name));
 echo "<br>";
 var_dump($name);
 echo "<br>";
 var_dump($id);
 echo "<br>";
 var_dump($average);
 echo "<br>";
 var_dump($isGraduted);
 echo "<br>"."<br>";
 //print all variables by using echo statment:(echo is incase-sensetive)
 echo "The variables"."<br>";
 echo $name."<br>";
 echo($id."<br>");
 EcHo $average."<br>";
 ECHO ($isGraduted?'true':'false'."<br>");
 echo "<br>"."<br>";
 /*Apply the local scope by using function 
  First I define the function by function keyword then I defined the local variable in the function block then complete the fuction.
 */
 function myFunction(){
    $colleage = "I am studying IT in IUG";
    echo $colleage;
 }
 //to call the fuction :
 echo "The function: "."<br>";
 myFunction();
 echo "<br>"."<br>";
 #create variable with string type I declare it with place.
 echo "The String variable: "."<br>";
 $place = "I,live,in,Palestine";
 echo $place."<br>";//I print the string variable.
 //to get the length of the variable I use strlen and store it in int variable then print it.
 $leng = strlen($place);
 echo "The length = ".$leng."<br>";
 //convert the string into the uppercase I use strtoupper and store the result in string variable then print it.
 $upper = strtoupper($place);
 echo "The variable with uppercase: ".$upper."<br>";
 #replace some characters with others I use str_ireplace to ignore the case sensetive then store the result in string variable and print it. 
 $newPlace = str_ireplace("Palestine","Gaza",$place);
 echo "The replac variable: ".$newPlace."<br>";
 //reverse the string by using strrev and store it in new string variable and print it.
 $reverse = strrev($place);
 echo "The reverse variable: ".$reverse."<br>";
 /* split the string into an array by using comma : 
 at first I use explode to split the string in the comma place then store the result in array variable then I use var_dump to get the type of array and print it.
 */
 echo "The array: "."<br>";
 $arr = explode(",",$place);
 var_dump ($arr);
 echo "<br>"."<br>";
 //Create variable from integer type then convert into float type by using casting: 
 echo "Casting the int value to the float variable: "."<br>";
 $myInt = 50;
 $myFloat = (float)$myInt;
 var_dump($myFloat);
 echo "<br>"."<br>";
 //Create variable from float type then convert into int by using casting:
 echo "Casting the float value to the int variable: "."<br>";
 $float = 30.4;
 $newInt = (int)$float;
 echo gettype($newInt)." ".$newInt;
 /* Create variable from string type then convert into bool type :You must the result after convert operation "false":
 I give null value to the string vatiable then casting it to convert it to the boolean then I use it ternary operator with give the false value if the condition is true.
 (the condition is exmaine if the variable is null or no?)
 */
 echo "<br>"."<br>";
 echo "Casting from string value to the boolean variable: "."<br>";
 $myString = " ";
 $myBool = (bool)$myString;
 echo ($myBool? 'false':'true');
 echo "<br>"."<br>";
 /*Create variable from int type then convert into bool type:You must the result after convert operation is bool(false):
 I give 0 value to the int vatiable then casting it to convert it to the boolean then I use var_dump to print the result.
 I initialize it by 0 to get the result is false any number except 0 give true result.
 */
 echo "Casting from int value to the boolean variable: "."<br>";
 $int = 0;
 $newBool = (bool)$int;
 var_dump($newBool);
 ?>