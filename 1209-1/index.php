<html>
<body bgcolor="pink" text="brown">
<marquee><h1>R11213001 阮氏秋草</h1></marquee>

<form action="" method="post">   
    <p>1 cac mat hang dau gia<br>
        hoa 1 (10000) <input type="checkbox" name="hoa_1" value="1"> 
        <img src="1.jpg" width="250">
        
        hoa 2 (12000) <input type="checkbox" name="hoa_2" value="1"> 
        <img src="2.jpg" width="250">
    </p>

    <p>2, Phu kien: do trang tri (200)<br>
        <input type="radio" name="a" value="0"> <label>0</label>
        <input type="radio" name="a" value="1"> <label>1</label>
        <input type="radio" name="a" value="2"> <label>2</label>
        <input type="radio" name="a" value="3"> <label>3</label>
    </p>
    
    <p><input type="submit" value="submit"></p>
</form>

<?php
    error_reporting(0);
    $giay_1 = $_POST['hoa_1'];
    $giay_2 = $_POST['hoa_2'];
    $a = $_POST['a'];
    $sum = 0;

    if ($hoa_1) {
        echo "You have bought a pair of shoes number 1 , congratulations!<br>";
        $sum += 10000;
    }
    if ($hoa_2) {
        echo "You have bought a pair of shoes number 2 , congratulations!<br>";
        $sum += 12000;
    }

    if ($hoa_1 || $hoa_2) {
        $sum += $a * 200;
        echo "Total price = $sum, deducted from your account, thank you for your patronage.";
    } else {
        echo "You must buy at least one pair of shoes.";
    }
?>

</body>
</html>