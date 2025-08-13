<?php
    function calculate($a, $b, $command): mixed {
        switch($command){
            default:
            case 'add':
                return $a + $b;
            case 'subtract':
                return $a - $b;
            case 'muliply':
                return $a * $b;
            case 'divide':
                if ($b==0) {
                    return "cannot divided to zero";
                }
                

        }
    }

    echo calculate(a: 10, b: 5, command: 'add' ). "/n <br>";
    echo calculate(a: 20, b: 10, command: 'subtract' ). "\n <br>";
    echo calculate(a: 5, b: 2, command: 'subtract' ). "\n <br>";
    echo "\n <br>";
    echo calculate(a: 7, b: 2, command: 'divide' ). "/n <br>";
    echo "\n <br>";

    $str= "hello, websys";
    echo strlen($str);
?>