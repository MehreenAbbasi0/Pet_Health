<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments Update</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #f5f3f0, #e8e4df);
            color: #5d4037;
            padding: 40px 20px;
        }

        h2 {
            text-align: center;
            color: #6d4c41;
            margin-bottom: 20px;
        }

        form {
            max-width: 500px;
            margin: 0 auto;
            background: linear-gradient(135deg, #f4e4bc, #e8d5a3);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
            color: #4e342e;
        }

        input[type="text"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #d7ccc8;
            background-color: #fff8e1;
            font-size: 1em;
        }

        textarea {
            resize: vertical;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #8d6e63, #6d4c41);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
        }

        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

    <h2>Update Appointment</h2>

    <form action="{{route('appointment_record_update')}}" method="post">
        @csrf
        <input type="hidden" name="id" value="{{$Edit->id}}">

        <label for="Owner Name">Owner Name:</label>
        <input type="text" name="owner_name" value="{{$Edit->owner_name}}" required>

        <label for="Pet Name">Pet Name:</label>
        <input type="text" name="pet_name" value="{{$Edit->pet_name}}" required>

        <label for="Time Slot">Time Slot:</label>
        <select name="time_slot" required>
            <option value="" disabled>Select Time</option>
            <option value="10:00 AM" >10:00 AM</option>
            <option value="12:00 PM" >12:00 PM</option>
            <option value="03:00 PM" >03:00 PM</option>
        </select>

        <label for="Reason">Reason:</label>
        <textarea name="reason" rows="6" cols="12"required>{{$Edit->reason}}</textarea>

        <input type="submit" value="Update">
    </form>

</body>
</html>