<!DOCTYPE html>
<html>
<head>
    <title>LearnMate</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f6fa;
            margin: 0;
        }
        .navbar {
            background: #6c5ce7;
            padding: 15px;
            color: white;
        }
        .container {
            padding: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            margin: 10px 0;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .btn {
            background: #6c5ce7;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
        }
        input, select {
            padding: 10px;
            width: 100%;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="navbar">
    LearnMate - Pembelajaran Cerdas
</div>

<div class="container">
    @yield('content')
</div>

</body>
</html>