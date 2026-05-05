<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #f5f3f0 0%, #e8e4df 100%);
            color: #5d4037;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        form {
            background: linear-gradient(135deg, #f4e4bc 0%, #e8d5a3 100%);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            color: #5d4037;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            font-size: 1em;
            color: #5d4037;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 2px solid #d7ccc8;
            border-radius: 10px;
            font-size: 1em;
            background: rgba(255,255,255,0.7);
            color: #5d4037;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #6d4c41;
            background: rgba(255,255,255,0.9);
            box-shadow: 0 0 10px rgba(109, 76, 65, 0.2);
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            font-size: 1.1em;
            font-weight: bold;
            border: none;
            border-radius: 25px;
            background: linear-gradient(135deg, #8d6e63 0%, #6d4c41 100%);
            color: white;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            margin-bottom: 10px;
        }

        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.3);
        }

        small {
            display: block;
            text-align: center;
            font-size: 0.9em;
            color: #6d4c41;
        }

        a {
            text-decoration: none;
            font-weight: bold;
            color: #6d4c41;
            background: rgba(255,255,255,0.5);
            padding: 6px 14px;
            border-radius: 15px;
            display: inline-block;
            margin-top: 8px;
            transition: all 0.3s ease;
        }

        a:hover {
            background: linear-gradient(135deg, #8d6e63 0%, #6d4c41 100%);
            color: white;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <form action="{{route('login_user')}}" method="post">
        @csrf
        <h2>Login</h2>
        <label for="Email">Email:</label>
        <input type="email" name="email" required><br><br>

        <label for="Password">Password:</label>
        <input type="password" name="password" required><br><br>

        <input type="submit" value="Login">
        <br><br>

        <small>
            <p>Don't have an account?</p>
            <a href="{{route('register_page')}}">Signup Here</a>
        </small>
    </form>
</body>
</html>