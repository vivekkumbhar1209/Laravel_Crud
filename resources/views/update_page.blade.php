<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>
    <h1>Updated page</h1>

   <!-- {{$data->name}}
    {{$data->email}}
    <img src="studentimage/{{$data->image}}" height="100" width="100">
    <br><br> 
!-->
    <form action="{{url('update',$data->id)}}" method="post" enctype="multipart/form-data">

    @csrf
    <div>
        <label>Student name</label>
        <input type="text" name="name" value="{{$data->name}}">
</div>
<div>
        <label>Student email</label> 


        <input type="email" name="email" value="{{$data->email}}">
</div>
<div>
        <label>Old Image</label>
        <img src="{{ asset('studentimage/'.$data->image) }}" height="120" width="120">
</div>
        <div>

        <label>New Image</label>
        <input type="file" name="file">
    </div>
    <div>
        <input type="submit" value="Update">
    </div>

    </form>

</body>
</html>