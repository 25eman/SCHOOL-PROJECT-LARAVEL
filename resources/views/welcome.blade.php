<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('style/welcome.css')}}">
</head>
<body>
    <div class="box1">
        <h1 style=" font-size: 50px; position:relative;  top:100px; left:120px; color:darkred;
">Welcome Page</h1>
 
 <a href="{{ route('registerpage') }}" style="background-color: orange; text-decoration: none;
  color:black; border:2px solid orange; padding: 5px; position:relative;
  top:120px; left:200px;">Register</a>
 
 <a href="{{ route('loginpage') }}" style="background-color: rgba(255, 81, 0, 0.986); text-decoration: none;
  color:black; border:2px solid rgba(255, 81, 0, 0.986); padding: 5px; position:relative;
  top:120px; left:200px;">Login</a>
 
</div>
</body>
</html>