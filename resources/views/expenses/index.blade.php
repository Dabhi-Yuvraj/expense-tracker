<!DOCTYPE html>
<html>
<head>
    <title>Expense List</title>
    <link rel="stylesheet"
     href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h2>Expense List</h2>
    <a href="/expenses/create" class="btn btn-primary mb-2">Add Expense</a>

    <table class="table table-bordered">
        <tr>
            <th>Title</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        @foreach($expenses as $e)
        <tr>
            <td>{{ $e->title }}</td>
            <td>{{ $e->amount }}</td>
            <td>{{ $e->expense_date }}</td>
            <td>
                <a href="/expenses/delete/{{ $e->id }}"
                   class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>
