<!DOCTYPE html>
<head>
<title>PHP Tutorial</title>

</head>

<body>

    <?php

    echo "PHP Tutorial<br>"; //To show output: Used <br> for line break

    #Declaring Variable:   (Varaibles are case sensitive) 
    $a = 10;
    echo "$a<br>";

    $str = "Afnan";
    echo "$str<br>";

    echo gettype($a)."<br>";


    #Array
    #Indexed Array
    $arr = array(10, "Afnan");
    print_r($arr);
    echo "<br>";
    echo "<br>";

    echo "$arr[1]<br>";

    #Associative Array: (Key: Valyu)
    $arr2 = array("Name"=>"Jaime", "Role"=>"Kingsguard");

    echo $arr2["Role"];
    echo "<br>";
    echo "<br>";



   #File handling
   $fileH = fopen("test.txt", "w");
   fwrite($fileH, "Will be written after Reloading the page!.");
   fclose($fileH);



    #Conditionals
   $marks = 78;
   if ($marks> 80) {
    echo "CG 4!";} 
    else {
    echo "Ayhay";
    }
    
    echo "<br>";
    echo "test";
    echo "<br>";
    echo "<br>";


    #Switch
    $Grade = 'A+';

    switch ($Grade) {
        case "A+":
            echo "Dyamn!<br>";
            break;
        case "A":
            echo "So close!<br>";
            break;
        case "A-":
            echo "Not bad!<br>";
            break;
        default:
            echo "Keep trying!<br>";
}


    #Loops: while
    echo "<br>";
    $n = 1;

    while ($n<11){
        echo "$n<br>";
        $n++;
    }

    #for
    for ($i=1; $i<=10; $i++){
        echo "This is the $i th value!<br>";
    }

    echo "<br>";

    #Functions
    echo "Functions:";
    echo "<br>";
    function greet($name) {
    return "Hello, $name!";
    }
    echo greet("Afnan");
    echo "<br>";
    echo "<br>";

    #Arithmetics
    echo "Arithmetic";
    echo "<br>";
    

    $a = 10;
    $b = 20;
    $x = 2;
    

    $c = $a + $b;
    echo "Addition is: ".$c;
    echo "<br>";

    $c = $a * $b;
    echo "Multiplication is: ".$c;
    echo "<br>";

    $c = $a ** $x;
    echo "Square of $a is: $c";
    echo "<br>";


    #Collecting Data from HTML Form
        echo "<br>";
        echo "<br>";
        echo "Username that you have entered is: ";
        echo "<br>";
        echo $_GET["username"];


    ?>

</body>
</html>