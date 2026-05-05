<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vet Record Update</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #f5f3f0, #e8e4df);
            padding: 50px;
            color: #4e342e;
        }

        h2 {
            text-align: center;
            color: #6d4c41;
            margin-bottom: 30px;
        }

        form {
            max-width: 500px;
            margin: auto;
            background: #fff8f1;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background-color: #fefefe;
        }

        input[type="submit"] {
            background-color: #8d6e63;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 6px;
            width: 100%;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #5d4037;
        }
    </style>
</head>
<body>
    <h2>Update Vet Record</h2>
    <form action="{{route('vet_record_update')}}" method="post">
        @csrf
        <input type="hidden" name="id" value="{{$Edit->id}}">

        <label for="Name">Name:</label>
        <input type="text" name="name" value="{{$Edit->name}}" required>

        <label for="Phone">Phone:</label>
        <input type="text" name="phone" value="{{$Edit->phone}}" required>

        <label for="Email">Email:</label>
        <input type="email" name="email" value="{{$Edit->email}}" required>

        <label for="Specialization">Specialization:</label>
        <input type="text" name="specialization" value="{{$Edit->specialization}}" required>

        <input type="submit" value="Update">
    </form>
</body>
</html>