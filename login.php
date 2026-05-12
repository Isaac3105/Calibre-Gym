<?php
session_start();

if (isset($_SESSION["user_id"])) {    
    header('Location: ./index.php');
    exit();
}

$profilePicture = "";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="./css/reset.css">
    <link rel="stylesheet" href="./css/base.css">
    <link rel="stylesheet" href="./css/components.css">
    <link rel="stylesheet" href="./css/pages/homepage.css">
    <link rel="stylesheet" href="./css/responsive.css">

    <script src="./js/components.js" defer></script>
    
    
    <title>Calibre Gymnasium</title>
</head>

<body>
    <c-header profilePhoto="<?=$profilePicture?>"></c-header>

    <main>
        <form action="./php/login_action.php" method="POST">
            <input type="text" name="username">
            <input type="password" name="password">
            <button type="submit">Submit</button>
        </form>
        
    </main>

    <c-footer> </c-footer>
</body>
</html>