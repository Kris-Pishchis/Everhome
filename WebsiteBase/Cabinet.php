<?php 
    include 'database_php/db.php';
    if (session_status() === PHP_SESSION_NONE) {
        session_start(); 
    }
    
    $userInfo = [];

    if (isset($_SESSION['user_role'])) {

        if ($_SESSION['user_role'] === 'admin') {
            $sql = 'SELECT * FROM staff WHERE id = ?';
            $query = $pdo->prepare($sql);
            $query->execute([$_SESSION['user_id']]);
            $userInfo = $query->fetch();
        } elseif ($_SESSION['user_role'] === 'staff') {
            $sql = 'SELECT * FROM staff WHERE id = ?';
            $query = $pdo->prepare($sql);
            $query->execute([$_SESSION['user_id']]);
            $userInfo = $query->fetch();
        } else {
            $sql = 'SELECT * FROM client WHERE id = ? ';
            $query = $pdo->prepare($sql);
            $query->execute([$_SESSION['user_id']]);
            $userInfo = $query->fetch();
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Everhome Realty</title>
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/styleCab.css">
</head>
<body>
    <div class="hero">
        <header>
            <?php include 'FragmentPage/header.php' ?>
        </header>
        <div class="LichCab">
            <aside class="NavCab">
                <?php include 'FragmentPage/NavCab.php' ?>
            </aside>

            <section class="MainContentCab">
                <div class="ContentCard">
                    <h1>Добро пожаловать в личный кабинет</h1>
                    <p>Выберите нужный раздел</p>
                </div>
            </section>
        </div>
    </div>
    <script src="scripts/ScriptNavUser.js"></script>
</body>
</html>
<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (isset($_SESSION['login_success'])): ?>
    <script>
        alert("<?php echo $_SESSION['login_success']; ?>");
    </script>
<?php 
    unset($_SESSION['login_success']); 
endif; ?>