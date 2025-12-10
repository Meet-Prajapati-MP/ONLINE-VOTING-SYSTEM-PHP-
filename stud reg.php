<?php include("srgdb.php")?>
<html>
    <head> <title>  Student Registration  </title></head>
    <body>
        <h1>  Student Registeration </h1>
        <form method="post" action="srgdb.php">
            <label> Student ID </label>
            <input type="text" name="sid" value=""> <br>
            <label> Student Name</label>
            <input type="text" name="sname" value=""><br>
            <label> Username </label>
            <input type="uname" name="suname" value=""> <br>
            <label> Password </label>
            <input type="password" name="password_1"> <br>
            <label> Confrim  Password </label>
            <input type="password" name="password_2"> <br>
            <button type="submit" class="btn" name="submit">Register</button>
            <p>
                Already a member ? <a href="login.php">Sign in</a>
            </p>



        </form>
    </body>
</html>