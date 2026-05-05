<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #f5f3f0 0%, #e8e4df 100%);
            color: #5d4037;
            padding: 40px 20px;
        }

        h1 {
            text-align: center;
            color: #6d4c41;
            font-size: 2.2em;
            margin-bottom: 20px;
        }

        .register-container {
            max-width: 500px;
            margin: 0 auto;
            background: linear-gradient(135deg, #f4e4bc 0%, #e8d5a3 100%);
            padding: 30px 35px;
            border-radius: 18px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #5d4037;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: none;
            border-radius: 10px;
            background: #fff8e1;
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);
        }

        input[type="submit"] {
            width: 100%;
            background: #6d4c41;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        input[type="submit"]:hover {
            background: #5d4037;
        }

        small {
            display: block;
            text-align: center;
            margin-top: 20px;
        }

        a {
            color: #6d4c41;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .register-container {
                padding: 20px;
            }

            h1 {
                font-size: 1.8em;
            }
        }
    </style>
</head>
<body>

<h1>Register</h1>

<div class="register-container">
    <form action="{{route('register_user')}}" method="post">
        @csrf
        <label for="Name">Name:</label>
        <input type="text" name="name" required>

        <label for="Email">Email:</label>
        <input type="email" name="email" required>

        <label for="Password">Password:</label>
        <input type="password" name="password" required>

        <label for="Role">Role:</label>
        <select name="role" required>
            <option value="" selected disabled>Select any option</option>
            @foreach($Role as $Role)
                <option value="{{$Role->id}}">
                    {{$Role->role_name}}
                </option>
            @endforeach
        </select>

        <input type="submit" value="Register">

        <small>
            <p>Already have an account?</p>
            <a href="{{route('login_page')}}">Login Here</a>
        </small>
    </form>
</div>

</body>
</html>
