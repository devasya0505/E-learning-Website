<?php 

session_start();
$con=mysqli_connect('localhost','root');
if (!$con) 
  {
		die('could not connected');
  }
 
  if(isset($_POST['change'])){
 mysqli_select_db($con,'e-learning website');
 $name=$_POST['name'];
 $pass=$_POST['password'];
 $email=$_POST['email'];

 $q="select * from login where username='$name' && password='$pass'";

 $result=mysqli_query($con,$q);
 $num=mysqli_fetch_array($result);
 if($num>0){
     mysqli_query($con,"update login set password='$pass'where email='$email' AND name='$name'");
     $_SESSION['email']=$email;
     header('location:login.php');
 }else{
     echo"<script>alert('something wrong try again')";
 }
}
?>

<form method = "post" action="">
    name
    <input type="text" name = "name"><p>
        Email 
        <input type= "email" name="email"><p>
            new password
            <input type="password" name="password"><p>

            <input type="submit" name="change" value="Reset">

</form>
