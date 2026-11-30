<?php 

function validateUserName($UserName)
{
    if($UserName == "")
        {
            return "Username is Required";
        }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
        {
            return "Username Must be 4-20 characters (Letters, Numbers, Underscore)";
        }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
        {
            return "Password is Required";
        }
    if(strlen($Password) < 8)
        {
            return "Password must be at least 8 characters";
        }

    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
        {
            return "Please follow the rules";
        }
    return "";
}

$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        
        $UserName = trim($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);

        if($UserNameError == "" && $PasswordError == "")
            {
                header("Location: Dashboard.php");
                exit();
            }
    }
?>