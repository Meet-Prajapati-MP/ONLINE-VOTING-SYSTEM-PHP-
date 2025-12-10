<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
            margin: 0px;
            padding: 0px;
        }
        body{
            background-color: rgb(8,8,34);
            position: relative;
        }
        h1{
            padding-top: 30px;
            font-size: 27px;
            padding-bottom: 20px;
            color: yellow;
        }
        #voter{
            width: 220px;
            height: 60px;
            background-image: linear-gradient(210deg,rgb(213, 22, 111),rgb(216, 29, 197));        
            border-radius: 8px;
            border: none;
            font-size: 22px;
            margin-top: 150px;
            &:hover{
        scale: 1.1;
        transition: .5s;
    }
    &:active{
        scale: 1;
        transition: .5s;
    }
        }
        #candidate{
            width: 220px;
            height: 60px;
            border: none;
            font-size: 22px;
            background-image: linear-gradient(210deg,rgb(213, 22, 111),rgb(216, 29, 197));
            border-radius: 8px;
            margin-top: 10px;
            &:hover{
        scale: 1.1;
        transition: .5s;
    }
    &:active{
        scale: 1;
        transition: .5s;
    }
        }
    </style>
</head>
<body>
    <div><center>
        <button id="voter" onclick="sign()">Voter</button>
        <h1>Or</h1>
        <button id="candidate" onclick="sign_can()">Candidate</button></center>
    </div>
    <script>
        function sign(){
            window.location="Signup.php"
        }
        function sign_can(){
            window.location="Signup.php"
        }
    </script>
</body>
</html>