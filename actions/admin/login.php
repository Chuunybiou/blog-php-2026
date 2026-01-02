<?php
session_start();
$message = '';
// Validation du formulaire
if(isset($_POST['validate'])){
    // Champs remplis
    $checkLogin = !empty($_POST['name']) && !empty($_POST['password']);
    if($checkLogin){
        // Identifiants admin
        $nameAdmin = 'admin';
        $passwordAdmin = 'admin';
        // Protection des injections et recuperation de la valeur des deux champs
        $checkAdmin = htmlspecialchars($_POST['name']) === $nameAdmin && htmlspecialchars($_POST['password']) === $passwordAdmin;
        if($checkAdmin){
            $message = 'Login OK';
            // Session admin et redirection
            $_SESSION['admin'] = true;
            header('Location: admin-interface.php');
        }else{
            $message = 'Login KO';
        }
        
    }else{
        $message = 'Champs KO';
    }   
}