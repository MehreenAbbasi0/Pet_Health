<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Details</title>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="{{ asset('External CSS/font-awesome.min.css') }}">

    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('External CSS/jquery.datatable.min.css') }}">

    <!-- jQuery -->
    <script src="{{ asset('JS/jquery.js') }}"></script>

    <!-- DataTables JS -->
    <script src="{{ asset('JS/jquery.datatables.min.js') }}"></script>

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
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: linear-gradient(135deg, #f4e4bc, #e8d5a3);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 12px rgba(0,0,0,0.15);
        }

        th, td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #d7ccc8;
        }

        th {
            background-color: #8d6e63;
            color: #fff;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.6);
        }

        tr:hover {
            background-color: rgba(255, 255, 255, 0.8);
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #8d6e63, #6d4c41);
            color: white;
            border: none;
            padding: 8px 14px;
            font-size: 0.85em;
            font-weight: bold;
            border-radius: 6px;
            margin: 2px 0;
            cursor: pointer;
            transition: 0.2s ease-in-out;
        }

        input[type="submit"]:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        form {
            display: inline-block;
        }

        @media (max-width: 768px) {
            table {
                font-size: 0.85em;
            }

            th, td {
                padding: 10px;
            }

            input[type="submit"] {
                width: 100%;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>

<h2>Appointment Details</h2>

<table id="Appointment_table">
    <tr>
        <th>Id</th>
        <th>Owner Name</th>
        <th>Pet Name</th>
        <th>Time Slot</th>
        <th>Reason</th>
        <th>Created at</th>
        <th>Updated at</th>
        <th>Button</th>
    </tr>
    @foreach($Show as $Show)
    <tr>
        <td>{{$Show->id}}</td>
        <td>{{$Show->owner_name}}</td>
        <td>{{$Show->pet_name}}</td>
        <td>{{$Show->time_slot}}</td>
        <td>{{$Show->reason}}</td>
        <td>{{$Show->created_at}}</td>
        <td>{{$Show->updated_at}}</td>
        <td>
            <form action="{{ route('appointment_record_edit') }}" method="post">
                @csrf
                <input type="hidden" name="id" value="{{$Show->id}}">
                <input type="submit" value="Edit">
            </form>
            <form action="{{ route('appointment_record_delete') }}" method="post">
                @csrf
                <input type="hidden" name="id" value="{{$Show->id}}">
                <input type="submit" value="Delete">
            </form>
        </td>
    </tr>
    @endforeach
</table>

<!-- DataTables Initialization -->
<script>
    $(document).ready(function() {
        $('#Appointment_table').DataTable({
            pagingType: "full_numbers",
            language: {
                paginate: {
                    first: '«',
                    last: '»',
                    next: '›',
                    previous: '‹'
                }
            },
            lengthMenu: [10, 25, 50, 100],
            pageLength: 10,
            order: [[1, 'desc']],
            searching: true
        });
    });
</script>

</body>
</html>