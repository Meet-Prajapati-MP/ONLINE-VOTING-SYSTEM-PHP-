<?php include("crgdb.php")?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTP-8">
        <title>My Login</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <style>
            *
{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family:'poppins',sans-serif;
}
body
{
    display: flex;
    /* justify-content: center;
    align-items: center; */
    min-height: 100vh;
    background-image: url("polygon-scatter-haikei.png");
    background-size: cover;
    height: 2000px;
}

.borderline
{
    position: absolute;
    top: 0;
    inset: 0;
}

#form
{
    margin-top: 50px;
    margin-left: 330px;
    height: 1100px;
    width: 400px;
    inset: 4px;
    backdrop-filter: blur(5px) saturate(180%);
    -webkit-backdrop-filter: blur(16px) saturate(180%);
    background-color: rgba(44, 46, 50, 0.75);
    padding: 50px 40px;
    border-radius: 8px;
    z-index: 2;
    display: flex;
    flex-direction: column; 
}
h2
{
    color: #fff;
    font-weight: 500;
    text-align: center;
    letter-spacing: 0.1em;
}

#form .inputbox
{
    position: relative;
    width: 300px;
    margin-top: 35px;
}
#form .inputbox input
{
    position: relative;
    width: 100%;
    padding: 20px 10px 10px;
    background: transparent;
    outline: none;
    border: none;
    box-shadow: none;
    color: #23242a;
    font-size: 1em;
    letter-spacing: 0.05em;
    transition: 0.5s;
    z-index: 10;
}
#form .inputbox span
{
    position: absolute;
    left: 0;
    padding: 20px 0px 10px;
    pointer-events: none;
    color: #8f8f8f;
    font-size: 1em;
    letter-spacing: 0.05em;
    transition: 0.5s;
}
#form .inputbox input:focus ~ span,
#form .inputbox input:valid ~ span
{
    color: #fff;
    font-size: 0.75em;
    transform: translateY(-34px);
}
#form .inputbox i
{
    position: absolute;
    left: 0;
    bottom: 0;
    width: 100%;
    height: 2px;
    background: #fff;
    border-radius: 4px;
    overflow: hidden;
    transition: 0.5s;
    pointer-events: none;
}
#form .inputbox input:focus ~ i,
#form .inputbox input:valid ~ i
{
    height: 44px;
}
#form .link
{
    display: flex;
    justify-content: space-between;
}
#form .links a
{
    margin: 10px 0;
    font-size: 0.75em;
    color: #8f8f8f;
    text-decoration: none;

    &:hover{
        color: white;
        transition: .3s;
    }
}

#rem_Label{
    color: #8f8f8f;
    font-size: 12px;
    &:hover{
        color: white;
        transition: .3s;
    }
}
#btn_back{
    position: absolute;
    z-index: 10;
    margin-top: 42px;
    margin-left: 712px;
    height: 35px;
    width: 35px;
    border: none;
    background-color: white;
    color:rgb(8, 8, 34) ;
    border-radius: 50%;
    &:hover{
        scale: 1.1;
        transition: .5s;
    }
    &:active{
        scale: 1;
        transition: .5s;
    }
}
#cancel{
    font-size: 18px;
    color: black;
    margin-top: 0px;
}

#btn_S
{
    border: none;
    outline: none;
    margin-left: 5px;
    background: #fff;
    cursor: pointer;
    font-size: 0.9em;
    border-radius: 4px;
    font-weight: 600;
    width: 300px;
    height: 40px;
    margin-top: 30px;

    &:hover{
        scale: 1.1;
        transition: .5s;
    }
    &:active{
        scale: 1;
        transition: .5s;
    }

}

#signup{
    text-decoration: underline;
}
#image{
    margin-top: 40px;
    
}
#img_inp{
    color: rgba(0, 170, 255, 0.637);
    
}
#des{
    margin-top: 50px;
}
#desc_text{
    height: 100px;
    width: 300px;
    border-radius: 5px;
    border: none;
}
#department{
    height: 35px;
    width: 300px;
    border-radius: 5px;
}
#label_dep{
    margin-top: 50px;
}
#login{
    padding-left: 240px;
}
        </style>
    </head>
    <body>
            
            <span class="borderline"></span>
            <div id="form" method="POST" action="crgdb.php">
                <h2>Sign Up</h2>
                <div class="inputbox">
                    <input type="text" required="required">
                    <span>Student ID</span>
                    <i></i>
                </div>
                <div class="inputbox">
                    <input type="text" required="required">
                    <span>Name</span>
                    <i></i>
                </div>
                <div id="image">
                    <label style="color: rgba(255, 255, 255, 0.5);">Passport Size Photo</label>
                    <input type="file" required="required" id="img_inp">
                    <i></i>
                </div>
                <div id="des">
                    <label style="color: rgba(255, 255, 255, 0.612);">What you do after winning election.</label>
                    <textarea id="desc_text"></textarea>
                </div>
                <div><br><br><br>
                    <label style="color:rgba(255, 255, 255, 0.612);" id="label_dep">Select your department</label>
                <select id="department">
                    <option>MCA</option>
                    <option>MBA</option>
                    <option>BBA</option>
                    <option>BCA</option>
                    <option>B.COM</option>
                    <option>Bachlore of Engineeing</option>
                </select>
            </div>
            <div class="inputbox">
                <input type="text" required="required">
                <span>User ID</span>   
                <i></i>
            </div>
                <div class="inputbox">
                    <input type="password" required="required">
                    <span>Password</span>   
                    <i></i>
                </div>
                <div class="inputbox">
                    <input type="text" required="required">
                    <span>Confirm Password</span>
                    <i></i>
                </div><br>
                <div class="links">&nbsp;
                   <a href="Login.html" id="login" style="color: white;">Login</a>
                </div>
                <button id="btn_S" onclick="Mainweb()">
                    Sign Up
                </button>
            </div>
            <button id="btn_back" onclick="index()">
                <i class="fa-solid fa-xmark" id="cancel"></i>
                
            </button>
            <script>
                function Mainweb(){
                    window.location="MainWeb.php"
                }
                function index(){
                    window.location="index.php"
                }
            </script>
    </body>
</html>