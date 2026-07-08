<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Borrow Report</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table, th, td{
            border:1px solid black;
        }

        th{
            background:#eeeeee;
        }

        th,td{
            padding:8px;
            text-align:left;
        }

    </style>

</head>

<body>

<h2>Library Borrow Report</h2>

<table>

<thead>

<tr>

<th>ID</th>
<th>Book</th>
<th>Member</th>
<th>Borrow Date</th>
<th>Return Date</th>
<th>Status</th>
<th>Fine</th>

</tr>

</thead>

<tbody>

@foreach($borrows as $borrow)

<tr>

<td>{{ $borrow->id }}</td>

<td>{{ $borrow->book->title }}</td>

<td>{{ $borrow->member->user->name }}</td>

<td>{{ $borrow->borrow_date }}</td>

<td>{{ $borrow->return_date }}</td>

<td>{{ $borrow->status }}</td>

<td>₹{{ number_format($borrow->fine,2) }}</td>

</tr>

@endforeach

</tbody>

</table>

</body>

</html>