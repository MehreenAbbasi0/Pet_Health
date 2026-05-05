<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Record Update</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #f5f3f0, #e8e4df);
            color: #5d4037;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px;
        }

        h2 {
            color: #6d4c41;
            margin-bottom: 30px;
        }

        form {
            background: #fff8f1;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #5d4037;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #c8b7a6;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 1em;
            background-color: #fefefe;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #8d6e63, #6d4c41);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1em;
            font-weight: bold;
            width: 100%;
            transition: background 0.3s ease;
        }

        input[type="submit"]:hover {
            background: #5d4037;
        }
    </style>
</head>
<body>
    <h2>Update Owner Record</h2>
    <form action="{{route('owner_record_update')}}" method="post">
        @csrf
        <input type="hidden" name="phonenumber" value="{{$Edit->phone}}">

        <label for="Name">Name:</label>
        <input type="text" name="name" value="{{$Edit->name}}" required>

        <label for="Phone">Phone:</label>
        <input type="text" name="phone" value="{{$Edit->phone}}" required>

        <label for="Address">Address:</label>
        <input type="text" name="address" value="{{$Edit->address}}" required>

        <input type="submit" value="Update">
    </form>
</body>
</html>