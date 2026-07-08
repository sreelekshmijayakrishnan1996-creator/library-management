<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Book Borrowed</title>
</head>
<body>

    <h2>📚 Book Borrowed Successfully</h2>

    <p>Hello <strong>{{ $member->user->name }}</strong>,</p>

    <p>Your book has been borrowed successfully.</p>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Book</th>
            <td>{{ $book->title }}</td>
        </tr>

        <tr>
            <th>Borrow Date</th>
            <td>{{ $borrow->borrow_date }}</td>
        </tr>

        <tr>
            <th>Return Date</th>
            <td>{{ $borrow->return_date }}</td>
        </tr>
    </table>

    <br>

    <p>Please return the book on or before the due date.</p>

    <p>Thank you for using our Library Management System.</p>

</body>
</html>