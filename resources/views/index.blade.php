<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>School Management</title>
        <style>
           h1{
             font-size:38pt;
             color:darkslategray;
             margin:0;
             font-family:'Franklin Gothic Medium';
             text-align:center;
           }    

           ul{
            display:flex;
            justify-content: center;
            padding:0;
            list-style: none;
           }

           li{ margin:5px 20px; }

           a{
            font-size:14pt;
            font-family:calibri;
            text-decoration: none;
            color:darkblue;
           }

           a:hover{ color:red; }
        </style>
    </head>
    <body>
    <h1>School System</h1>

    <ul>
        <li><a href="{{ url('/admin/login') }}">Admin</a></li>
        <li><a href="{{ url('/teacher') }}">Teacher</a></li>
        <li><a href="{{ url('/student') }}">Student</a></li>
    </ul>

    </body>
</html>
