<!DOCTYPE html>
<html>
<head>
    <title>Activity 11 - Web Design</title>
    <style>

        * { font-family: "Plus Jakarta Sans", sans-serif; }

        body {  
            margin: 0; 
            background: #2a2a2a; 
            color: white; 
            text-align: center;
        }

        nav { 
            background: #131313; 
            padding: 20px;
            display: flex;
        }

        nav a {
            flex: 1;
            text-align: center;
            color: white;
            margin-right: 15px;
            text-decoration: none;
            background: rgb(31, 30, 30);
            border-radius: 8px;
            padding: 10px;
            transition: 0.2s ease-in-out;
        }

        nav a:hover
        {
           background: rgb(81, 4, 4); 
           transform: scale(1.05);
        }

        nav a:active
        {
            background: rgb(31, 30, 30);
            transform: scale(0.90);
        }

        .active {
            font-weight: bolder;
            background: rgb(157, 16, 16); 
        }

        footer {
            background: #131313;
            padding: 40px;
            text-align: center;
            margin-top: 20px;
        }

    </style>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Asap+Condensed&family=Plus+Jakarta+Sans&display=swap" rel="stylesheet">

    <link rel="shortcut icon" href="https://cdn-icons-png.flaticon.com/512/561/561184.png" type="image/x-icon">
</head>
<body>

<nav>
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
    <a href="{{ route('photos') }}" class="{{ request()->routeIs('photos') ? 'active' : '' }}">Photos</a>
    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
</nav>

<div class="content">
    @yield('content')
</div>

<footer>
    Created by SRG Development Team - Laravel Activity 11
</footer>

</body>
</html>