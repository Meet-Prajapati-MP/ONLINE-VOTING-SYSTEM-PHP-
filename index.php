<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <main class="container">
        <div class="left">
            <div id="typing_div">
                <h4 id="heading"><span class="auto-type"></span></h4>
            </div>

            <div id="para_div">
                <p>An online voting system is a digital platform that enables voters to cast
                their ballots remotely through the internet. This innovative approach aims
                to increase voter participation.</p>
                <div class="actions">
                    <button id="btn_login" onclick="login()">Login</button>
                    <button id="btn_signup" onclick="sign()">Sign Up</button>
                </div>
                <div class="socials">
                    <i class="fa-brands fa-square-whatsapp" id="whatsapp"></i>
                    <i class="fa-brands fa-square-instagram" id="insta"></i>
                    <i class="fa-brands fa-square-x-twitter" id="twitter"></i>
                    <i class="fa-brands fa-square-facebook" id="facebook"></i>
                </div>
            </div>
        </div>

        <aside class="right">
            <div id="img_div">
                <button id="btn_vote_fake">Vote</button>
                <img src="vote.png" alt="voting illustration">
            </div>
        </aside>
    </main>
    
    <!-- Typing effect start -->
    <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
    <script>
        var typed=new Typed(".auto-type",{
            strings :["Welcome to  Website","Vote  after  login","Check  candidate  detail"],
            typeSpeed:60,
            backSpeed:50,
            loop:true
        })
        // Typing effect end
        // Redirect Page after click on vote section start
        function login(){
            window.location="Login.php"
        }
        function sign(){
                    window.location="Voter_Candidate.php"
                }
        // Redirect Page after click on vote section end

    </script>
</body>
</html>