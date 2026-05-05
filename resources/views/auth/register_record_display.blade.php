<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details - PawCare</title>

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
            background: linear-gradient(135deg, #f5f3f0 0%, #e8e4df 100%);
            color: #5d4037;
            padding: 40px 20px;
        }

        h1 {
            text-align: center;
            color: #6d4c41;
            margin-bottom: 30px;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff8e1;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            border: 1px solid #e0cda9;
            text-align: left;
        }

        th {
            background-color: #f4e4bc;
            color: #5d4037;
            font-weight: bold;
        }

        td {
            background-color: #fffaf0;
        }

        input[type="submit"] {
            padding: 8px 14px;
            background: linear-gradient(135deg, #8d6e63 0%, #6d4c41 100%);
            border: none;
            color: white;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: bold;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #5d4037;
        }

        td form {
            display: inline-block;
            margin: 0 4px;
        }
    </style>
</head>
<body>

<h1>🐾 User Details 🐾</h1>

<table id="User_table">
    <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Email</th>
        <th>Password</th>
        <th>Role</th>
        <th>Created at</th>
        <th>Updated at</th>
        <th>Button</th>
    </tr>
    @foreach($Show as $Show)
    <tr>
        <td>{{$Show->id}}</td>
        <td>{{$Show->name}}</td>
        <td>{{$Show->email}}</td>
        <td>{{$Show->password}}</td>
        <td>{{$Show->role->role_name}}</td>
        <td>{{$Show->created_at}}</td>
        <td>{{$Show->updated_at}}</td>
        <td>
            <form action ="{{route('register_record_edit')}}" method="post">
                @csrf
                <input type="hidden" name="id" value="{{$Show->id}}">
                <input type="submit" value="Edit">
            </form>
            <form action ="{{route('register_record_delete')}}" method="post">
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
        $('#User_table').DataTable({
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