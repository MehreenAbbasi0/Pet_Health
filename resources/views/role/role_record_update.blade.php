<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role Record Update</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #f5f3f0, #e8e4df);
            padding: 40px;
            color: #4e342e;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #6d4c41;
        }

        form {
            max-width: 400px;
            margin: auto;
            background-color: #fff8f1;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            background-color: #8d6e63;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #5d4037;
        }
    </style>
</head>
<body>

    <h2>Update Role</h2>

    <form action="{{route('role_record_update')}}" method="post">
        @csrf
        <input type="hidden" name="id" value="{{$Edit->id}}">

        <label for="Role Name">Role Name:</label>
        <input type="text" name="role_name" value="{{$Edit->role_name}}" required>

        <input type="submit" value="Update">
    </form>

</body>
</html>