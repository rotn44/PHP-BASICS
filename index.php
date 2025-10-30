<?php 

// 1)  *************variable************

/* Q: PHP-তে variable বলতে কী বোঝায়?

* Variable define করার সময় কোন symbol ব্যবহার করা হয়?

Task: $name, $age, $country নামে ৩টি variable বানাও এবং echo করে output দেখাও।

Ans: PHP-তে variable হলো data store করার জন্য ব্যবহৃত জয়গা। PHP-তে variable $ দিয়ে শুরু হয়।  

*/

$name = "Meheraj";
$age = 19;
$country = "Bangladesh";

echo $name;
echo "<br>";
echo $age;
echo "<br>";
echo "<b>";
echo $country;
echo "<br>";
echo "<b>";



// 2)  *************PHP Data Type************

/*  Q: PHP-এর ৫টি data type লিখো এবং প্রতিটির ছোট উদাহরণ দেখাও (variable সহ)।


    Ans: PHP-এর ৫টি data type হলো { 
                                    1. String ("",'');
                                    2. Integer (123);
                                    3. Boolean (true , false);
                                    4. Array (name, age, country),
                                    5. Object
                                    };
*/

//  🧩 1. String

# String মানে টেক্সট বা অক্ষরের ধারাবাহিকতা।


$name = "Meheraj Hossain";

echo $name; // Output: Meheraj Hossain

echo "<br>";
echo "<b>";


//🔢 2. Integer

# Integer মানে পূর্ণ সংখ্যা (ধনাত্মক বা ঋণাত্মক)।

$age = 19;
echo $age; // Output: 19

echo "<br>";
echo "<b>";


//✅ 3. Boolean

# Boolean-এর মান হয় true বা false (সত্য বা মিথ্যা)।

$isStudent = true;
echo $isStudent; // Output: 1 (true মানে 1, false মানে কিছুই দেখাবে না)

echo "<br>";
echo "<b>";

//📦 4. Array

# Array হলো একাধিক মান এক ভ্যারিয়েবলে রাখার উপায়। 

$fruits = array("Apple", "Banana", "Mango");
echo $fruits[0]; // Output: Banana

echo "<br>";

// 🧱 5. Object

# Object হলো class-এর instance, যা properties এবং methods ধারণ করে।

class car {
  public $brand;
  public function __construct($brand) {
    $this->brand = $brand;
  }
  public function showBrand() {
    return $this->brand;
  }
}

$myCar =new  car("Toyota","BMW","M4","M2");
echo $myCar->showBrand(3); // Output: Toyota
echo "<br>";


// 3)  ************* Arithmetic operator ************

/* 
Q: Arithmetic operator কি?

Ans: Arithmetic operator (অ্যারিথমেটিক অপারেটর) হলো এমন সব চিহ্ন বা প্রতীক যা গাণিতিক হিসাব–নিকাশ করার জন্য ব্যবহৃত হয়।

*/

//💡 PHP Arithmetic Operators তালিকা ও উদাহরণসহ 👇

// যোগ (Addition)

$num_1 = 18;
$num_2 = 8;
$sum = $num_1 + $num_2;
echo $sum;
echo "<br>";

// বিয়োগ (Subtraction)

$sub = $num_1 - $num_2;
echo $sub;
echo "<br>";

// গুণ (Multiplication)

$mult = $num_1 * $num_2;
echo $mult;
echo "<br>";

// ভাগ (Division)

$div = $num_1 / $num_2;
echo $div;
echo "<br>";



// 4)  ************* Modulus operator ************

/*  Q: Modulus (%) operator কী কাজ করে?
 
    Ans: Modulus (%) operator ব্যবহার করা হয় দুটি সংখ্যাকে ভাগ করার পর ভাগশেষ (remainder) বের করতে।

    🔹 সহজভাবে বলা যায়:

        যখন তুমি কোনো সংখ্যা দিয়ে আরেকটা সংখ্যা ভাগ করো, তখন ভাগশেষটা দেয় % অপারেটর।

*/
    
// 💡 উদাহরণ:

$x = 10;
$y = 4;
echo $x % $y; // Output: 1
echo "<br>";


// 4)  ************* if else ************
 
/*  Q: যদি user-এর age >= 18 হয় তাহলে "You are adult" নাহয় "You are child" print করবে—এমন একটি if-else code লেখো।
*/

$age = 18;

if($age == 18){
    echo "Your Adult";
}
else{
    echo "You are child";
}
echo '<br>';


// nested-if-else

$num = 50;

if($num == 80){
    echo "A+";
}
elseif($num == 70){
    echo "A";
}
elseif($num == 60){
    echo "A-";
}
elseif($num == 50){
    echo "Passed";
}
else{
    echo "Fail";
}
echo '<br>';
echo '<br>';
echo '<br>';



// 5)  ************* Concatenation ************

/*
Q: Concatenation কি? কোন operator ব্যবহৃত হয়?
Task: $firstName = "Sohag"; এবং $lastName = "Hosen"; কে concatenate করে full name print করো।

Ans: Concatenation বলতে বোঝায় —
👉 দুটি বা তার বেশি string (টেক্সট) কে একসাথে যুক্ত করা বা জোড়া লাগানো।

🧩 PHP-তে Concatenation Operator:

PHP-তে ডট ( . ) অপারেটর ব্যবহার করা হয় string concatenate করার জন্য।
 */

// 🔹 উদাহরণ:

$firstName = "Meheraj";
$lastName = "Hossain";

$fullName = $firstName . " " . $lastName;
echo $fullName;
echo '<br>';

$num1 = 10;

$num1 .= 10;

echo $num1;
echo '<br>';




// 6)  ************* variable $marks ************

/* 
Q: একটি variable $marks = 75;

marks >= 80 → "Excellent"

marks >= 60 → "Good"

marks >= 40 → "Pass"

else → "Fail"


Concatenation করে print করবে:
"Your result is: Good"

*/

$marks = 40;

if($marks >= 80){
    $result = "Excellent";
}
elseif($marks >= 60){
    $result = "Good";
}
elseif($marks >= 40){
    $result = "Passed";
}
else{
    $result = "Fail";
}

echo "Your result is: " . $result;










?>