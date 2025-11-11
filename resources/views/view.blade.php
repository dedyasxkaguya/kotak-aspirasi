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
    <x-actionbtn></x-actionbtn>
    <table class="table table-bordered table-striped w-75 mx-auto my-4">
        <thead class="text-center">
            <th>ID</th>
            <th>GURU</th>
            <th>TEXT</th>
            <th>ACTIONS</th>
        </thead>
        <tbody id="list">
        </tbody>
    </table>
</body>
<script>
    const list = document.getElementById("list")
    fetch("/api/chats")
    .then(res=>res.json())
    .then(data=>{
        let fetched = data.data
        fetched.map((f)=>{
            list.innerHTML+=`
            <tr>
                <td>${f.id}</td>
                <td>${f.guru}</td>
                <td>${f.text}</td>
                <td class="d-flex justify-content-around">
                    <a class="btn btn-outline-danger" href='/api/delete/${f.id}'>Delete</a>    
                    <a class="btn btn-outline-primary" href='/api/chat/${f.id}'>Detail</a>    
                    <a class="btn btn-outline-success" href='/chat/update/${f.id}'>Update</a>    
                </td>
            </tr>
            `
        })
    })
</script>
</html>
