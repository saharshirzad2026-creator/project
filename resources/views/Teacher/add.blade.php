<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            background-color: rgb(242, 237, 238);
        }
        div.box{
            height: 100vh;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        div.box1{
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 5px;
            border: 1px solid black;
            width: 80%;
        }
        div>h1{
            font-size :30px;
            color: blue;
            margin: 15px 35px;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="box">
        <div class="box1">
            <h1>Add Teacher</h1>
            <form action="{{ URL('createTeacher') }}" method="post" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:10px; height:80%; width:95%; padding: 25px">
                @csrf
                <input name="name" type="text" placeholder="Name" style="width: 600px; margin:0 auto; padding:20px 10px; border: 1px solid black; focus:outline:0;">
                <input name="phoneNumber" type="text" placeholder="PhoneNumber" style="width: 600px; margin:0 auto; padding:20px 10px; border: 1px solid black; focus:outline:0;">
                <select name="user_id" id="" style="width: 620px; margin:0 auto; padding:20px 10px; border: 1px solid black; focus:outline:0;">
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                <input name="image" type="file" accept="image/*" style="width: 600px; margin:0 auto; padding:20px 10px; border: 1px solid black; focus:outline:0;">
                <input type="submit" value="Save" style="width:fit-content; padding:20px 30px; background-color:blue; color:white; border-radius:8px; margin:0 auto">
            </form>
        </div>
    </div>
</body>
</html>
