<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $password = isset($_POST['pass']) ? $_POST['pass'] : '';
    $address = isset($_POST['address']) ? $_POST['address'] : '';
    $state = isset($_POST['state']) ? $_POST['state'] : '';
    $country = isset($_POST['country']) ? $_POST['country'] : '';
    $sex = isset($_POST['sex']) ? $_POST['sex'] : '';
    $vegetarian = isset($_POST['vegetarian']) ? 'Yes' : 'No';


    echo '<h2>Data yang diteriama :</h2>';
    echo "Username: $username <br>";
    echo "Email: $email <br>";
    echo "Password: $password <br>";
    echo "Address: $address <br>";
    echo "State: $state <br>";
    echo "Country: $country <br>";
    echo "Gender: $sex <br>";
    echo "Vegetarian: $vegetarian <br>";
} else {
    echo "Form belum disubmit!";
}

?>