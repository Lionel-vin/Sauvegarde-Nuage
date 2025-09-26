



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <h2>Login</h2>
    <form action="traitement.php" method="post">
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" value="
<?php if (!empty($_POST['username'])) {
     echo htmlspecialchars($_POST['username'], ENT_QUOTES);
} ?>" /><br>
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password"><br><br>
        <input type="submit" value="Login">
    </form>
</body>

</html>