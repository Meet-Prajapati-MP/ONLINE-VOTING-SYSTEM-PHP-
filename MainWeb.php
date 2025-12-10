<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Voting System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body{
    background-color: rgb(8, 8, 34);
    position: relative;
    height: 700px;
}

#heading{
    text-align: center;
    font-size: 4em;
    color: yellow;
}

#typing_div{
    width: 100%;
    height: 200px;
}

#nav{
    content: '';
    background-color: rgb(255, 0, 191);
    height: 50px;
    width: 100%;
    border-radius: 5px;
}


button{
    margin-top: 15px;
    width: 120px;
    height: 25px;
}

#home{
    margin-left: 100px;
    background-color: transparent;
    color: white;
    border:none;

    &:hover{
        background-color: rgb(238, 255, 0);
        color: rgb(255, 0, 191);
        border-radius: 5px;
        border-color: white;
    }
}
#user{
    margin-left: 20px;
    background-color: transparent;
    color: white;
    border:none;

    &:hover{
        background-color: rgb(238, 255, 0);
        color: rgb(255, 0, 191);
        border-radius: 5px;
        border-color: white;
    }
}

#Comp1{
    position: absolute;
    content: '';
    height: 140px;
    width: 270px;
    margin-top: 40px;
    margin-left: 40px;
    background-image: linear-gradient(210deg,rgb(249, 16, 218),rgb(251, 36, 90));
    border-radius: 6px;
    cursor: pointer;

    &:hover{
        scale: 1.1;
        transition: .5s;
    }
    &:active{
        scale: 1;
        transition: .5s;
    }
}
#Comp2{
    position: absolute;
    content: '';
    height: 140px;
    width: 270px;
    margin-top: 40px;
    margin-left: 370px;
    background-image: linear-gradient(210deg,rgb(116, 40, 178),rgb(255, 23, 228));
    border-radius: 6px;
    cursor: pointer;

    &:hover{
        scale: 1.1;
        transition: .5s;
    }
    &:active{
        scale: 1;
        transition: .5s;
    }
}
#Comp3{
    position: absolute;
    content: '';
    height: 140px;
    width: 270px;
    margin-top: 40px;
    margin-left: 700px;
    background-image: linear-gradient(210deg,rgb(22, 176, 247),rgb(8, 255, 214));
    border-radius: 6px;
    cursor: pointer;

    &:hover{
        scale: 1.1;
        transition: .5s;
    }
    &:active{
        scale: 1;
        transition: .5s;
    }
}
#Comp4{
    position: absolute;
    content: '';
    height: 140px;
    width: 270px;
    margin-top: 230px;
    margin-left:40px ;
    background-image: linear-gradient(210deg,rgb(249, 140, 16),rgb(251, 226, 36));
    border-radius: 6px;
    cursor: pointer;

    &:hover{
        scale: 1.1;
        transition: .5s;
    }
    &:active{
        scale: 1;
        transition: .5s;
    }
}
#Comp5{
    position: absolute;
    content: '';
    height: 140px;
    width: 270px;
    margin-top: 230px;
    margin-left: 370px;
    background-image: linear-gradient(210deg,rgb(249, 16, 144),rgb(251, 50, 36));
    border-radius: 6px;
    cursor: pointer;

    &:hover{
        scale: 1.1;
        transition: .5s;
    }
    &:active{
        scale: 1;
        transition: .5s;
    }
}
#Comp6{
    position: absolute;
    content: '';
    height: 140px;
    width: 270px;
    margin-top: 230px;
    margin-left: 700px;
    background-image: linear-gradient(210deg,rgb(39, 108, 205),rgb(36, 251, 247));
    border-radius: 6px;
    cursor: pointer;

    &:hover{
        scale: 1.1;
        transition: .5s;
    }
    &:active{
        scale: 1;
        transition: .5s;
    }
}

#Com_icon_house{
    font-size: 24px;
    color: yellow;
    padding-left: 120px;
    padding-top: 20px;
}
#Com_para_house{
    padding-top: 13px;
    padding-left: 20px;
    padding-right: 20px;
    color: rgb(8, 8, 34);
}
    </style>
</head>
<body>
    
    <div id="nav">
        <button id="home">Home</button>
        <button id="Vote">Vote</button>
        <button id="Candidates">Candidates</button>
        <button id="Results">Results</button>
        <button id="About_Us">About Us</button>
    </div>
    <div id="Comp1" onclick="vote()">
        <i class="fa-solid fa-person-booth" id="Com_icon_house"></i>
        <p id="Com_para_house">
            Name:
            Class:
        </p>
    </div>
    <div id="Comp2">
        <i class="fa-solid fa-circle-user" id="Com_icon_house"></i>
        <p id="Com_para_house">Choose your candidate from using your vote</p>
    </div>
    <div id="Comp3">
        <i class="fa-solid fa-bolt" id="Com_icon_house"></i>
        <p id="Com_para_house">Choose your candidate from using your vote</p>
    </div>
    <div id="Comp4">
        <i class="fa-solid fa-check-to-slot" id="Com_icon_house"></i>
        <p id="Com_para_house">Choose your candidate from using your vote</p>
    </div>
    <div id="Comp5">
        <i class="fa-solid fa-arrow-left" id="Com_icon_house"></i>
        <p id="Com_para_house">Choose your candidate from using your vote</p>
    </div>
    <div id="Comp6">
        <i class="fa-solid fa-square-poll-vertical" id="Com_icon_house"></i>
        <p id="Com_para_house">Choose your candidate from using your vote</p>
    </div>
    <!-- Typing effect start -->
    <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
    <script>
        // Redirect Page after click on vote section start
        function vote(){
            window.location="#"
        }
        // Redirect Page after click on vote section end
    </script>
</body>
</html>