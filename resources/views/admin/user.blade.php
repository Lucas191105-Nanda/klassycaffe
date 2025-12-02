<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <x-app-layout>
   
   </x-app-layout>
   
   <!DOCTYPE html>
   <html lang="en">
     <head>
   
       <!-- In admin folder, admincss.blade.php -->
       @include("admin.admincss")
   
     </head>
     <body>
        <div class="container-scoller d-flex">

            <!-- In admin folder, navbar.blade.php -->
            @include('admin.navbar')
            <div style="padding: 2rem 4rem 2rem 5rem; position: relative" class="container">
                <h1 align="center">Users</h1>

                <div align="center" class="search_container">
                    <form action="{{url('/search_user')}}" method="get">

                        @csrf
                        <input type="text" class="search" name="search_user">
                        <input type="submit" value="search" class="btn btn-success">
                    </form>
                </div>
                <div align="center" class="table_container">
                        <table style="width: auto;">
                            <tr align="center">
                                <th style="padding: 30px">Name</th>
                                <th style="padding: 30px">Email</th>
                                <th style="padding: 30px">Application</th>
                            </tr>
        
                            @foreach($data as $data)
                            <tr align="center">
                                <td style="padding: 30px">{{$data->name}}</td>
                                <td style="padding: 30px">{{$data->email}}</td>
        
                                @if($data->usertype=="0")
                                <td style="padding: 30px"><a class="delete_button" href="{{url('/deleteuser', $data->id)}}">Delete</a></td>
        
                                @else
                                <td style="padding: 30px">Not Allowed</td>
        
                                @endif
                            </tr>
                            @endforeach
        
                        </table>
                </div>

            </div>
            
        </div>
       <!-- In admin folder, navbar.blade.php -->
       @include("admin.adminscript")
       
     </body>
   </html>
</body>
</html>