<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
        <label for="studentGrade">Student Grade:</label>
        <input type="text" name="studentGrade" id="studentGrade">
        <input type="submit" value="Submit" name="submit">
    </form>
</body>
</html>

<?php

$studentGrade = filter_input(INPUT_POST, "studentGrade", FILTER_SANITIZE_NUMBER_INT);

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(!empty($_POST["studentGrade"])){
        if ($studentGrade >= 90 && $studentGrade <= 100){
            echo "With Honors - CONGRATULATIONS! <br>";
        } elseif ($studentGrade >= 75){
            echo "Your Grade is at Passed - CONGRATULATIONS! <br>";
        } else {
            echo "Your Grade is at Failed - BETTER LUCK NEXT TIME! <br>";
        }
    } else {
        echo "Please fill up the prompt box first <br>";
    }
}

?>