<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <center> <h3>DataPost</h3>
        <table border="1" >
        <header>
            <th>id</th>
            <th>title</th>
            <th>Content</th>
        </header>
        @foreach($datapost as $post)
            
        
        <tbody>
            <td>{{$post->id}}</td>
            <td>{{$post->title}}</td>
            <td>{{$post->content}}</td>
           
        </tbody>
         @endforeach
</table>
    </center>
</body>
</html>