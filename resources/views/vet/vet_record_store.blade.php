<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Vet</title>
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
            margin-bottom: 5px;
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
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #5d4037;
        }
    </style>
</head>
<body>
    <h2>Add Vet</h2>
    <form action="{{route('vet_record_store')}}" method="post">
        @csrf
        <label for="Name">Name:</label>
        <input type="text" name="name" required>

        <label for="Phone">Phone:</label>
        <input type="text" name="phone" required>

        <label for="Email">Email:</label>
        <input type="email" name="email" required>

        <label for="Specialization">Specialization:</label>
        <input type="text" name="specialization" required>

        <input type="submit" value="Save">
    </form>
</body>
</html>