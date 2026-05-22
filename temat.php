<!-- add_topic.php -->
<?php
session_start();


?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Dodaj temat</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#4f46e5,#7c3aed);
        }

        .box{
            width:400px;
            background:white;
            padding:35px;
            border-radius:18px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        h2{
            text-align:center;
            margin-bottom:25px;
            color:#111827;
        }

        input{
            width:100%;
            padding:14px;
            border:1px solid #d1d5db;
            border-radius:10px;
            outline:none;
            font-size:16px;
            transition:0.2s;
        }

        input:focus{
            border-color:#7c3aed;
            box-shadow:0 0 0 4px rgba(124,58,237,0.15);
        }

        button{
            width:100%;
            margin-top:15px;
            padding:14px;
            border:none;
            border-radius:10px;
            background:#7c3aed;
            color:white;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            transition:0.2s;
        }

        button:hover{
            background:#6d28d9;
            transform:translateY(-2px);
        }

        .info{
            text-align:center;
            margin-top:15px;
            color:#6b7280;
            font-size:14px;
        }
    </style>
</head>
<body>

<div class="box">

    <h2>Dodaj nowy temat</h2>

    <form action="dodaj_temat.php" method="POST">

        <input
            type="text"
            name="name"
            placeholder="Wpisz nazwę tematu..."
            required
        >

        <button type="submit">
            Dodaj temat
        </button>

    </form>

    <div class="info">
        Forum system
    </div>

</div>

</body>
</html>