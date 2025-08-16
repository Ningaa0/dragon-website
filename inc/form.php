<?php
$firstname = '';
$lastname  = '';
$password  = '';
$email     = '';

$errors = [
    'firstnameError' => '',
    'lastnameError'  => '',
    'passwordError'  => '',
    'emailError'     => '',
];

// الاتصال بقاعدة البيانات
$conn = mysqli_connect("localhost", "root", "", "fsoocty");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {

    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $password  = $_POST['password'];
    $email     = $_POST['email'];

    // التحقق من الحقول الفارغة
    if (empty($firstname)) {
        $errors['firstnameError'] = 'First name empty';
    }
    if (empty($lastname)) {
        $errors['lastnameError'] = 'Last name empty';
    }
    if (empty($password)) {
        $errors['passwordError'] = 'Password empty';
    }
    if (empty($email)) {
        $errors['emailError'] = 'Email is empty';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['emailError'] = 'Invalid email format';
    }

    // تحقق لا يوجد أخطاء
    if (!array_filter($errors)) {
        // SQL Injection تحوّل مدخلات المستخدم لنص آمن
        $firstname = mysqli_real_escape_string($conn, $firstname);
        $lastname  = mysqli_real_escape_string($conn, $lastname);
        $password  = mysqli_real_escape_string($conn, $password);
        $email     = mysqli_real_escape_string($conn, $email);

        // استعلام إدخال البيانات
        $sql = "INSERT INTO users (firstname, lastname, `password`, email) 
                VALUES ('$firstname', '$lastname', '$password', '$email')";

        if (mysqli_query($conn, $sql)) {
            header('Location:' . $_SERVER['PHP_SELF']);
            exit();
        } else {
            echo 'Error: ' . mysqli_error($conn);
        }
    }
}
?>
