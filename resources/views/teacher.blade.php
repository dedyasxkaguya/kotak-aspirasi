<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <x-bootstrap></x-bootstrap>
</head>

<body>
    <table class="table table-bordered table-striped w-75 my-4 mx-auto">
        <thead>
            <th>ID</th>
            <th>Nama</th>
            <th>Mapel</th>
            <th>Msg_Counts</th>
            <th>Actions</th>
        </thead>x`
        <tbody>
            @foreach ($post as $p)
                <tr>
                    {{-- <th>Nama</th>
                    <th>Mapel</th>
                    <th>Msg_Counts</th>
                    <th>Actions</th> --}}

                    <td>{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->subject }}</td>
                    <td>{{ $p->msg_counts }}</td>
                    <td><a class="btn btn-outline-success">Edit</a></td>
                </tr>
            @endforeach ($post)
        </tbody>
    </table>
</body>

</html>
