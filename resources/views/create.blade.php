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
    <form action="{{ route("chat.post") }}" method="POST">
        @csrf
        <label for="">Pilih Nama Guru
            <select name="guru" id="guru">
                <option value="selected" hidden>Pilih guru</option>
            </select>
        </label>
        <input type="text" name="mapel" id="subject" hidden>
        <input type="text" name="guru_id" id="guru_id" hidden>
        <label for="">Masukkan teks
            <input type="text" name="text" id="">
        </label>
        <input type="submit" value="Kirim">
    </form>
</body>
<script>
    const guru = document.getElementById("guru")
    const subject = document.getElementById("subject")
    const guru_id = document.getElementById("guru_id")
    let fetched
    fetch('/api/teachers')
    .then(res=>res.json())
    .then(data=>{
        fetched = data.data
        console.log(fetched)
        fetched.map((f)=>{
            guru.innerHTML+=`
            <option value="${f.name}">${f.name}</option>
            `
        })
    })
    guru.addEventListener("change",(e)=>{
        fetched.forEach((el)=> {
            if(el.name == e.target.value){
                subject.value = el.subject
                guru_id.value = el.id
            }
        });
    })
</script>
</html>