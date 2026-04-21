<!DOCTYPE html>
<html>

<head>
    <title>Contact Forms</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }
    </style>
</head>

<body>
    <h2>Contact Forms</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Message</th>
                <th>Status</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $record)
            <tr>
                <td>{{ $record->student_name }}</td>
                <td>{{ $record->email }}</td>
                <td>{{ $record->contact_number }}</td>
                <td>{{ $record->course_interested == 'other' ? $record->other_course : $record->course?->title }}</td>
                <td>{{ $record->message }}</td>
                <td>{{ $record->status }}</td>
                <td>{{ $record->created_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>