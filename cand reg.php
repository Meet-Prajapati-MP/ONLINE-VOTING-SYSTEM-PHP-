<?php include("crgdb.php")?>
<html>
    <head> <title>  Candidate Student Registration  </title></head>
    <body>
        <h1>  Candidate Student Registeration </h1>
        <form method="post" action="crgdb.php">
            <label>Candidate  Student ID </label>
            <input type="text" name="cid" value=""> <br>
            <label>Candidate  Name </label>
            <input type="text" name="cname" value=""> <br>
            <label> Candidate  Image</label>
            <input type="file" name="cimage" value=""><br>
            <label> Description of candidate</label>
            <input type="text" name="cdesc" value=""> <br>
            <label> Candidate Department</label>
            <select name="cdept"> <option> MCA </option>
                    <option> Computer Science</option>
                    <option> Computer Engineering</option>
                    <option> Electrical Engineering</option></select> <br>
           <label> Candidate Username</label>
            <input type="text" name="cuname" value=""> <br>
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