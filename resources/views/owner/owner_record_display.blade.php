<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display of Owner's Data</title>

    <!-- Font Awesome -->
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
            padding: 40px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #6d4c41;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff8f1;
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #e0cfc2;
        }

        th {
            background: linear-gradient(135deg, #f4e4bc 0%, #e8d5a3 100%);
            color: #5d4037;
        }

        tr:hover {
            background-color: #fbe9e7;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #8d6e63 0%, #6d4c41 100%);
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
            font-size: 0.9em;
            margin: 2px 0;
            transition: background 0.3s ease;
        }

        input[type="submit"]:hover {
            background: #5d4037;
        }

        form {
            display: inline-block;
        }

        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            tr {
                margin-bottom: 15px;
            }

            th {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            td {
                padding-left: 50%;
                position: relative;
            }

            td::before {
                position: absolute;
                left: 10px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                font-weight: bold;
                color: #6d4c41;
            }

            td:nth-of-type(1)::before { content: "Id"; }
            td:nth-of-type(2)::before { content: "Name"; }
            td:nth-of-type(3)::before { content: "Phone"; }
            td:nth-of-type(4)::before { content: "Address"; }
            td:nth-of-type(5)::before { content: "Created at"; }
            td:nth-of-type(6)::before { content: "Updated at"; }
            td:nth-of-type(7)::before { content: "Button"; }
        }
    </style>
</head>
<body>

<h2>Owner Records</h2>

<table border="1px solid black" id="Owner_table">
    <thead>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Created at</th>
            <th>Updated at</th>
            <th>Button</th>
        </tr>
    </thead>
    <tbody>
        @foreach($Show as $Show)
        <tr>
            <td>{{$Show->id}}</td>
            <td>{{$Show->name}}</td>
            <td>{{$Show->phone}}</td>
            <td>{{$Show->address}}</td>
            <td>{{$Show->created_at}}</td>
            <td>{{$Show->updated_at}}</td>
            <td>
                <form action="{{route('owner_record_edit')}}" method="post">
                    @csrf
                    <input type="hidden" name="phone" value="{{$Show->phone}}">
                    <input type="submit" value="Edit">
                </form>
                <form action="{{route('owner_record_delete')}}" method="post">
                    @csrf
                    <input type="hidden" name="phone" value="{{$Show->phone}}">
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
        $('#Owner_table').DataTable({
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
            order: [[0, 'desc']],
            searching: true
        });
    });
</script>

</body>
</html>