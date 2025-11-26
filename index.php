<?php $title = "Welcome to My Hero Academia";

?>

<?php
if (isset($_GET['query'])) {
    $search = strtolower(trim($_GET['query']));


    switch ($search) {
        case "home":
            header("Location: index.php");
            break;

        case "about":
            header("Location: about.php");
            break;

        case "shoto":
            header("Location: shoto.html");
            break;

        case "dabi":
            header("Location: dabi.html");
            break;

        case "deku":
            header("Location: deku.html");
            break;

        case "allmight":
            header("Location: allmight.html");
            break;

        default:
            echo "❌ Page not found. Please try: home, about, shoto, dabi, deku, anime, allmight.";
            exit;
    }

    exit;
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <title><?php echo $titile; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<form action="" method="GET" class="search-form">
    <input type="text" name="query" placeholder="Type to search..." required>
    <button type="submit">Search</button>
</form>

<body>
    <header>
        <h1><?php echo $title; ?></h1>
        <nav>
            <a href="index.php" class="btn">Home</a>
            <a href="about.php" class="btn">About</a>
        </nav>
    </header>
    <div>
        <div class="container">
            <div class="card">
                <h2>My Hero Academia</h2>
                <video controls style="width: 100%; border: radius 20px;px," autoplay loop muted playsinline>
                    <source src="images/intro.mp4">
                </video>
            </div>
        </div>

    </div>
</body>

</html>