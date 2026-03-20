
    <?php
    $serverName = 'localhost';
    $userName = 'root';
    $userPassword = '';
    $dbname = '026-udsanee';

    try {
        $conn = new PDO("mysql:host=$serverName;dbname=$dbname", $userName, $userPassword);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo 'You are now connecting to database!';
    } catch (PDOException $e) {
        echo 'Sorry! You cannot connect to database: ' . $e->getMessage();
    }
