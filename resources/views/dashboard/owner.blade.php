<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #f5f3f0 0%, #e8e4df 100%);
            color: #5d4037;
            padding: 40px 20px;
        }

        h1, h3 {
            text-align: center;
            color: #6d4c41;
        }

        h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        h3 {
            font-size: 1.3em;
            margin-bottom: 30px;
        }

        .dashboard-container {
            max-width: 500px;
            margin: 0 auto;
            background: linear-gradient(135deg, #f4e4bc 0%, #e8d5a3 100%);
            padding: 30px 40px;
            border-radius: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        .dashboard-container a {
            display: block;
            background: rgba(255,255,255,0.5);
            color: #6d4c41;
            text-decoration: none;
            font-weight: bold;
            padding: 12px 20px;
            margin: 10px 0;
            border-radius: 12px;
            transition: all 0.3s ease;
            text-align: center;
        }

        .dashboard-container a:hover {
            background: linear-gradient(135deg, #8d6e63 0%, #6d4c41 100%);
            color: white;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 20px;
            }

            h1 {
                font-size: 2em;
            }

            h3 {
                font-size: 1.1em;
            }
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <h1>Owner Tasks</h1>
        <h3>Welcome, Pet Owner</h3>

        <a href="{{ route('appointment_record_index') }}">Book Appointment</a>
        <a href="{{ route('appointment_record_display') }}">View Your Appointments</a>
        <a href="{{ route('login_page') }}">Logout</a>
    </div>

</body>
</html>