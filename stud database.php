<?php
    include("server.php");
    if(isset($_POST['submit'])){
        $sid=$_POST['sid'];
        $sname=$_POST['sname'];
        $uname=$_POST['suname'];
        $password=$_POST['password_1'];
        $cpassword=$_POST['password_2'];

        $sql="select * from stud where sid='$sid'";
        $result=mysqli_query($conn,$sql);
        $count_user=mysqli_num_rows($result);

        $sql="select * from stud where uname='$uname'";
        $result=mysqli_query($conn,$sql);
        $count_email=mysqli_num_rows($result);

        if($count_sid == 0 & $count_uname == 0){
            if($password==$cpassword){
                
                $sql="INSERT INTO stud(sid,sname,uname,psw) VALUES('$sid','$sname','$uname','$cpassword')";
                $result = mysqli_query($conn,$sql);
                if($result){
                    header("location: home.php");
                }

            }

        }
        else{
            if($count_sid>0){
                echo'<script>
                window.location.href="studreg.php"; 
                alert("Student ID already exist");
                </script>';
            }
            if($count_uname>0){
                echo'<script>
                window.location.href="studreg.php"; 
                alert("Username already exist");
                </script>';
            }
        }

    }

   

?>