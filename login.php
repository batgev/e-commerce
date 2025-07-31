<?php
    session_start();

    $host = 'localhost';
    $dbname = "electromart";
    $username = 'root';
    $password = '';

    try{
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username,$password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }catch(PDOException $e){
        die("Databse connection failed: " . $e->getMessage()());
    }

    if($_SERVER['REQUEST_METHOD']=='POST'){
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $remember = isset($_POST['remember']) ? true : false;

        if(empty($email) || empty($password)){
            die("Email and Password are required");
        }

        $stmt = $pdo->prepare("SELECT * FROM electromart WHERE email = :email LIMIT 1");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password,$user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['name'];

            if ($remember){
                $cookie_value = base64_encode($user['email'] . ':' .$password);
                setcookie('remember_me',$cookie_value, time() + (86400 *30), "/");
            }
            header("Location: dashboard.php");
            exit();
        }else{
            die("Invalid email or password");
        }
    }else{
        header("Location: login.html");
        exit();
    }

?>