<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display of Role Record</title>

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
            padding: 40px;
            color: #4e342e;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #6d4c41;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff8f1;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 16px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #6d4c41;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        input[type="submit"] {
            background-color: #8d6e63;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            margin: 2px;
            font-size: 0.9em;
        }

        input[type="submit"]:hover {
            background-color: #5d4037;
        }

        form {
            display: inline;
        }
    </style>
</head>
<body>

    <h2>Display of Role Record</h2>

    <table id="Role_table">
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Created at</th>
                <th>Updated at</th>
                <th>Button</th>
            </tr>
        </thead>
        <tbody>
            @foreach($Show as $Show)
            <tr>
                <td>{{$Show->id}}</td>
                <td>{{$Show->role_name}}</td>
                <td>{{$Show->created_at}}</td>
                <td>{{$Show->updated_at}}</td>
                <td>
                    <!-- Edit Button -->
                    <form action ="{{route('role_record_edit')}}" method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{$Show->id}}">
                        <input type="submit" value="Edit">
                    </form>
                    <!-- Delete Button -->
                    <form action ="{{route('role_record_delete')}}" method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{$Show->id}}">
                        <input type="submit" value="Delete">
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- DataTables Initialization -->
    <script>
        $(document).ready(function() {
            $('#Role_table').DataTable({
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