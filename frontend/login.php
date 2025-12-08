<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=<<, initial-scale=1.0">
    <title>Document</title>

<style>
    .container{
        height:100vh;
        width:100vw;
       font-family:Arial, sans-serif;
        display:flex;
        justify-content:center;
        align-items:center;
        align-content:center;
    }
    .container-flex{
        height:350px;
        width:310px;
               display: flex;
        align-items:center;
        flex-direction:column;
        box-shadow:  0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    
    .subdiv{
        margin:10px;
        padding: 10px;
    }
    .login{
        width:100%;
    }
    </style>
</head>
<body>
    <div class="container">
        <div class="container-flex"
    <form>
        <div class="subdiv">Login to Colorlib</div>
        <div class="subdiv">
        Username
        <input type="text">
        </div>
        <div class="subdiv">
        PASSWORD
        <input type="text">
        </div>
        <div class="subdiv">
        <checkbox>Remember me
             Forget Password
        </div>
             <div  class="subdiv">   
             <button class="login" type="submit">
                login</button>

        </div> 
      <a href= "regi.php">  dont have account? Sign Up</a>
            </form>
</div>
</div>
</body>
</html>