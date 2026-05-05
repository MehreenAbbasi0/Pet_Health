<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display of Vet's Data</title>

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
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px 15px;
            border: 1px solid #d3cfc9;
            text-align: left;
        }

        th {
            background-color: #8d6e63;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f7f3ef;
        }

        input[type="submit"] {
            background-color: #8d6e63;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin: 3px 0;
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

    <h2>Vet Records</h2>

    <table id="Vet_table">
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Email</th>
            <th>Specialization</th>
            <th>Phone</th>
            <th>Created at</th>
            <th>Updated at</th>
            <th>Button</th>
        </tr>
        @foreach($Show as $Show)
        <tr>
            <td>{{$Show->id}}</td>
            <td>{{$Show->name}}</td>
            <td>{{$Show->email}}</td>
            <td>{{$Show->specialization}}</td>
            <td>{{$Show->phone}}</td>
            <td>{{$Show->created_at}}</td>
            <td>{{$Show->updated_at}}</td>
            <td>
                <form action="{{route('vet_record_edit')}}" method="post">
                    @csrf
                    <input type="hidden" name="id" value="{{$Show->id}}">
                    <input type="submit" value="Edit">
                </form>
                <form action="{{route('vet_record_delete')}}" method="post">
                    @csrf
                    <input type="hidden" name="id" value="{{$Show->id}}">
                    <input type="submit" value="Delete">
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    <script>
        $(document).ready(function() {
            $('#Vet_table').DataTable({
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