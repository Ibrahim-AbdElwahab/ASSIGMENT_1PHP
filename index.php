<?php


$age = 20;

if ($age > 18) {
    echo "Welcome! Login approved.";
} else {
    echo "Sorry, login denied. You must be over 18 years old.";
}

function calculateNumbers($num1, $num2)
{
    echo "Product: " . ($num1 * $num2) . "\n";
    echo "Difference: " . ($num1 - $num2) . "\n";

    if ($num2 != 0) {
        echo "Quotient: " . ($num1 / $num2) . "\n";
    } else {
        echo "Quotient: Cannot divide by zero\n";
    }
}

calculateNumbers(10, 5);


function sumArray($numbers)
{
    $sum = 0;
    foreach ($numbers as $num) {
        $sum += $num;
    }
    return $sum;
}

echo sumArray([1, 2, 3, 4, 5]);


$films = array("Fast", "Predestination", "Persuit", "Prestige");
$keyword = "avatar";
$result = "no";

foreach ($films as $film) {
    if ($film == $keyword) {
        $result = "yes";
        break;
    }
}

echo $result;


function RouteBubble($arr)
{
    $n = count($arr);
    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] > $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }
    return $arr;
}

print_r(RouteBubble([5, 2, 8, 1, 3]));


$tests = array(5, 4, 9, 3, 1, 7, 5, 8, 6);
$max = $tests[0];

foreach ($tests as $num) {
    if ($num > $max) {
        $max = $num;
    }
}

echo $max;


$films = array("avatar", "Prestige", "avatar", "Prestige");
$keyword = "avatar";
$count = 0;

foreach ($films as $film) {
    if ($film == $keyword) {
        $count++;
    }
}

echo $count;


function RouteRandomPass($length)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    $maxIndex = strlen($characters) - 1;

    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $maxIndex)];
    }

    return $randomString;
}

echo RouteRandomPass(8);


$tests = array(1, "tariq", 1.5, true, 7, 's', false);
$length = count($tests);

for ($i = 0; $i < $length; $i++) {
    if (is_bool($tests[$i])) {
        echo $tests[$i] ? "Yes\n" : "NO\n";
    } else {
        echo $tests[$i] . "\n";
    }
}

echo "------\n";

$j = 0;
while ($j < $length) {
    if (is_bool($tests[$j])) {
        echo $tests[$j] ? "Yes\n" : "NO\n";
    } else {
        echo $tests[$j] . "\n";
    }
    $j++;
}


$tests = array(6, 4, 9, 3, 12, 8, 7);
sort($tests);

echo implode(" ", $tests);


$arr1 = array('a', 'b', 'c', 'd');
$arr2 = array('c', 'd', 'e', 'f');

$commonValues = array_intersect($arr1, $arr2);

echo implode(" - ", $commonValues);


// <!DOCTYPE html>
// <html>
// <head>
//     <title>E-commerce Calculator</title>
// </head>
// <body>

// <form method="POST" action="">
//     <input type="text" name="price" placeholder="Product Price" required>
//     <input type="text" name="quantity" placeholder="Quantity" required>
//     <button type="submit">Calculate</button>
// </form>

// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     $price = $_POST['price'];
//     $quantity = $_POST['quantity'];

//     if (!is_numeric($price) || !is_numeric($quantity)) {
//         echo "<p>Error: You must enter numbers only.</p>";
//     } elseif ($price < 0 || $quantity < 0) {
//         echo "<p>Error: Negative numbers are not allowed.</p>";
//     } else {
//         $totalPrice = $price * $quantity;
        
//         if ($totalPrice < 1000) {
//             $discount = 0.10; 
//         } else {
//             $discount = 0.15; 
//         }

//         $discountAmount = $totalPrice * $discount;
//         $finalPrice = $totalPrice - $discountAmount;

//         echo "<p>Total price before discount: " . $totalPrice . " EGP</p>";
//         echo "<p>Total price after discount: " . $finalPrice . " EGP</p>";
//     }
// }


// </body>
// </html>