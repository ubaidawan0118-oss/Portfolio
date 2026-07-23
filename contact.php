<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars(trim($_POST["name"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $message = htmlspecialchars(trim($_POST["message"]));

    // Change this to your email address
    $to = "your-email@example.com";

    $subject = "New Portfolio Contact Message";

    $body = "Name: $name\n";
    $body .= "Email: $email\n\n";
    $body .= "Message:\n$message";

    $headers = "From: $email";

    if (mail($to, $subject, $body, $headers)) {

        echo "<script>
                alert('Message sent successfully!');
                window.location.href='index.php';
              </script>";

    } else {

        echo "<script>
                alert('Sorry! Message could not be sent.');
                window.location.href='index.php';
              </script>";

    }

} else {

    header("Location: index.php");
    exit();

}

?>