<?php
$title = "Boku no Hero Academia";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1><?php echo $title ?></h1>
        <nav>
            <a href="index.php" class="btn">Home</a>
            <a href="about.php" class="btn">About</a>
        </nav>
    </header>


    <div class="container">
        <div class="card">
            <h1>Shoto Todoroki</h1>
            <a href="shoto.html">
                <img src="images/shoto.webp" alt="Go to About Page" style="width:500px; border-radius:20px;">
            </a>
            <h1>Dabi (Toya Todoroki)</h1>
            <a href="dabi.html">

                <img src="images/dabi.webp" alt="Go to About Page" style="width:500px; border-radius:20px;">
            </a>
            <h1>Deku (Izuku Midoriya)</h1>
            <a href="deku.html">
                <img src="images/deku.webp" alt="Go to About Page" style="width:500px; border-radius:20px;">
            </a>
                </a>
            <h1>All Might (Toshinori Yagi)</h1>
            <a href="allmight.html">
                <img src="images/allmight.webp" alt="Go to About Page" style="width:500px; border-radius:20px;">
            </a>
                        <h1>Kachaan (Katsuki Bakugo)</h1>
            <a href="bakugo.html">
                <img src="images/bakugo.webp" alt="Go to About Page" style="width:500px; border-radius:20px;">
            </a>
        </div>
        
    </div>

</body>

</html>