<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Facebook.com</title>
</head>

<body>
    <div class="container">
        <img src="images/fb.png" alt="">
        <h1>Explore<br>the<br>things<br><span>You Love</span>.</h1>

    </div>
    
    <div class="header">
        <div class="line">
            <h3>Log in to Facebook</h3>
        </div>
        <form method="post" action="./database/request.php">

        <div class="link">
            <input type="email" name="mail" id="email" placeholder="Enter Email or Phone Number"><br>
            <input type="password" name="pass" id="password" placeholder="Enter Password"><br>
        </div>
        
        <div class="log">
            <button name="log" type="submit" href="?log=true">Log in </button>
        </div>
          </form>
        <div class="logic">
            <a href="">Forgotton Password?</a>
        </div>
        <div class="account">
            <button>Creat A New Account</button>

        </div>
        <div class="icon">
            <img src="images/images.png" alt="">
        </div>



    </div>



</body>

</html>