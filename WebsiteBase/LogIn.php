<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Everhome Realty</title>
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/StyleForm.css">
</head>
<body>
    <div class="hero">
        <header>
            <?php include 'FragmentPage/header.php' ?>
        </header>

        <form action="database_php/findUser.php" method="POST" class="FormRegis">
            <h2>Вход</h2>
             <?php
            if (isset($_SESSION['login_error'])): ?>
                <div style="color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 15px; border-radius: 4px; text-align: center;">
                    <?php 
                        echo $_SESSION['login_error'];
                        unset($_SESSION['login_error']); 
                    ?>
                </div>
            <?php endif; ?>
            <div class="GroupLogin">
                <input type="text" id="Login" placeholder="Логин" name="LogIn_login_user" required>
            </div>
            <div class="GroupLogin">
                <input type="password" id="Password" placeholder="Пароль" name="LogIn_pass_user" required>
            </div>
            <button type="submit" class="BtnRegis">Вход</button>
        </form>
    </div>
</body>
</html>
<?php
    if (isset($_SESSION['reg_success'])): ?>
    <script>
        alert("<?php echo $_SESSION['reg_success']; ?>");
    </script>
<?php 
    unset($_SESSION['reg_success']); 
    endif; 
?>