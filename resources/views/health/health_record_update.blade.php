<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Record Update</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #f5f3f0 0%, #e8e4df 100%);
            color: #5d4037;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px;
        }

        form {
            background: linear-gradient(135deg, #f4e4bc 0%, #e8d5a3 100%);
            padding: 30px 40px;
            border-radius: 20px;
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #6d4c41;
        }

        label {
            font-weight: bold;
            font-size: 1.1em;
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 2px solid #d7ccc8;
            border-radius: 10px;
            background: rgba(255,255,255,0.8);
            color: #5d4037;
            font-size: 1em;
        }

        input[type="submit"] {
            width: 100%;
            background: linear-gradient(135deg, #8d6e63 0%, #6d4c41 100%);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 25px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        input[type="submit"]:hover {
            background: #5d4037;
        }

        @media (max-width: 480px) {
            form {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <form action="{{route('health_record_update')}}" method="post">
        @csrf
        <h2>Update Health Record</h2>
        <input type="hidden" name="id" value="{{$Edit->id}}">

        <label for="pet_name">Pet Name:</label>
        <input type="text" name="pet_name" value="{{$Edit->pet_name}}">

        <label for="symptoms">Symptoms:</label>
        <input type="text" name="symptoms" value="{{$Edit->symptoms}}">

        <label for="diagnosis">Diagnosis:</label>
        <input type="text" name="diagnosis" value="{{$Edit->diagnosis}}">

        <label for="treatment">Treatment:</label>
        <input type="text" name="treatment" value="{{$Edit->treatment}}">

        <input type="submit" value="Update Record">
    </form>
</body>
</html>