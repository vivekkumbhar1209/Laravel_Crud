<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>
    <h1>display Data From Database</h1>

    <form action="{{url('search')}}" method="get" align="center" >
        
    <input type="search" name="search" placeholder="search for something">

    <input type="submit" value="search">

    </form>
    <br><br>
    <table border="1px" align="center">
        <tr>
        <td> Student Name</td>
        <td>Email</td>
        <td>Image</td>
        <td>Delete</td>
        <td>Update</td>
        </tr>

        @foreach($data as $student)
        
        <tr>
            <td>{{$student->name}}</td>
            <td>{{$student->email}}</td>
            <td>
                <img src="studentimage/{{$student->image}}" height="100" width="100">
            </td>

            <td>
                
            <a href="{{url('delete',$student->id)}}">
                
            Delete</a>
        </td>

        <td>
         <a href="{{url('update_view',$student->id)}}">
                
            Update</a>
        </td>
 
        </tr>

        @endforeach

    </table>
</body>
</html>