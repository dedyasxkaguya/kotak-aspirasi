<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <x-actionbtn></x-actionbtn>
    <form action="{{ route("chat.update") }}" method="POST">
        @csrf
        <label for="">Pilih Nama Guru
            <input type="text" name="name" id="guru" value="{{ $post->guru }}" disabled>
        </label>
        <input type="text" name="mapel" id="subject" value="{{ $post->mapel }}" hidden>
        <input type="text" name="id" id="id" value="{{ $post->id }}" hidden>
        <label for="">Masukkan teks
            <input type="text" name="text" id="" value="{{ $post->text }}">
        </label>
        <input type="submit" value="Kirim">
    </form>
</body>
<script>
    // const guru = document.getElementById("guru")
    // const subject = document.getElementById("subject")
    // let fetched
    // fetch('/api/teachers')
    // .then(res=>res.json())
    // .then(data=>{
    //     fetched = data.data
    //     console.log(fetched)
    //     fetched.map((f)=>{
    //         guru.innerHTML+=`
    //         <option value="${f.name}">${f.name}</option>
    //         `
    //     })
    // })
</script>
</html>