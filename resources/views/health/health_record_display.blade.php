<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display of Health Record</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('External CSS/font-awesome.min.css') }}">

    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('External CSS/jquery.datatable.min.css') }}">

    <!-- jQuery -->
    <script src="{{ asset('JS/jquery.js') }}"></script>

    <!-- DataTables JS -->
    <script src="{{ asset('JS/jquery.datatables.min.js') }}"></script>

    <!-- Styling -->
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
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fffefb;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        table th, table td {
            border: 1px solid #d7ccc8;
            padding: 12px 15px;
            text-align: center;
        }

        table th {
            background: #6d4c41;
            color: white;
            font-weight: bold;
        }

        table tr:nth-child(even) {
            background-color: #f9f5f2;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #8d6e63 0%, #6d4c41 100%);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            margin: 3px 0;
        }

        input[type="submit"]:hover {
            background: #5d4037;
            transform: translateY(-1px);
        }

        form {
            margin: 0;
        }

        @media (max-width: 768px) {
            table th, table td {
                font-size: 0.9em;
                padding: 10px;
            }

            h1 {
                font-size: 1.7em;
            }
        }
    </style>
</head>
<body>

    <h1>Health Records</h1>

    <table id="HealthRecord_table">
        <tr>
            <th>Id</th>
            <th>Pet Name</th>
            <th>Symptoms</th>
            <th>Diagnosis</th>
            <th>Treatment</th>
            <th>Created at</th>
            <th>Updated at</th>
            <th>Button</th>
        </tr>
        @foreach($Show as $Show)
        <tr>
            <td>{{$Show->id}}</td>
            <td>{{$Show->pet_name}}</td>
            <td>{{$Show->symptoms}}</td>
            <td>{{$Show->diagnosis}}</td>
            <td>{{$Show->treatment}}</td>
            <td>{{$Show->created_at}}</td>
            <td>{{$Show->updated_at}}</td>
            <td>
                <form action="{{route('health_record_edit')}}" method="post">
                    @csrf
                    <input type="hidden" name="id" value="{{$Show->id}}">
                    <input type="submit" value="Edit">
                </form>
                <form action="{{route('health_record_delete')}}" method="post">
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
            $('#HealthRecord_table').DataTable({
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