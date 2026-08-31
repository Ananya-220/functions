<?php
$students = [
    [
        "name" => "Rahul",
        "marks" => [78, 85, 92]
    ],
    [
        "name" => "Priya",
        "marks" => [65, 72, 80]
    ],
    [
        "name" => "Amit",
        "marks" => [90, 88, 95]
    ],
    [
        "name" => "Neha",
        "marks" => [45, 55, 60]
    ],
    [
        "name" => "Ravi",
        "marks" => [30, 40, 35]
    ]
];

$total = 0;
$avg = 0;
$pass_count = 0;
$fail_count = 0;
$avg_array = [];
$pass_array = [];
$total_students = 0;
$total_subjects = 0;

foreach ($students as $std) {

    //Sum of total marks
    $total = array_sum($std["marks"]);

    //Round of average marks 
    $avg = round($total / count($std["marks"]));
    $avg_array[] = $avg;

    echo "<pre>";
    echo "Total marks of " . $std["name"] . " is : $total" . "<br>";
    echo "Average marks of " . $std["name"] . " is : " . round($avg, 2) . "<br>";

    //Pass or Fail
    if ($avg >= 60) {
        echo "Congratulations " . $std["name"] . ", You have passed the exam!" . "<br><br>";
        $pass_count++;

        //Array of students who are passed in exam
        $pass_array[] = $std["name"];
    } else {
        echo "Unfortunately " . $std["name"] . ", You have failed the exam!" . "<br><br>";
        $fail_count++;
    }

    //Convert Name to uppercase 
    $name = strtoupper($std["name"]);
    echo "Name after Uppercase function : $name" . "<br><br>";

    //Students with highest/lowest average 
    $highest_avg = max($avg_array);
    $lowest_avg = min($avg_array);

    //Total number of students 
    $total_students += 1;

    //Total number of subjects/marks
    $total_subjects = count($std["marks"]);
}
//Count of total passed and failed students
echo "Total number of students who passed the exam are : $pass_count" . "<br>";
echo "Total number of students who failed the exam are : $fail_count" . "<br><br>";

echo "Highest average is : $highest_avg" . "<br>";
echo "Lowest average is : $lowest_avg" . "<br><br>";

echo "Students who have passed the exam are : " . implode(" , ", $pass_array) . "<br><br>";

//To check any student name exists using in_array()
$find_name = "Neha";
if (in_array($find_name , array_column($students , "name"))) {
    echo "$find_name : Name found!" . "<br><br>";
} else {
    echo "Name not found!" . "<br><br>";
}

echo "Total number of students : $total_students" . "<br>";
echo "Total number of subjects/marks : $total_subjects" . "<br><br>";


//Use atleast 3 string functions
$func = "Hello Guyzz!";
echo strlen($func) . "<br>";
echo strtoupper($func) . "<br>";
echo strtolower($func) . "<br>";
echo str_word_count($func) . "<br>";



?>