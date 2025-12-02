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
            <div align="center" class="search_container">
                <form action="{{url('/search_reservation')}}" method="get">
                    @csrf

                    <input type="text" class="search" name="search_reservation">
                    <input type="submit" value="Search" class="btn btn-success">
                </form>
            </div>
            <div align="center" class="table_container">
                <table>
                    <tr align="center">
                        <th style="padding: 30px">Name</th>
                        <th style="padding: 30px">Email</th>
                        <th style="padding: 30px">Phone Number</th>
                        <th style="padding: 30px">Guest</th>
                        <th style="padding: 30px">Date</th>
                        <th style="padding: 30px">Time</th>
                        <th style="padding: 30px">Message</th>
                        <th style="padding: 30px">Action</th>
                    </tr>

                    @foreach($data as $data)
                    <tr align="center">
                        <td style="padding: 20px;">{{$data->user->name}}</th>
                        <td style="padding: 20px;">{{$data->user->email}}</th>
                        <td style="padding: 20px;">{{$data->phone}}</th>
                        <td style="padding: 20px;">{{$data->guest}}</th>
                        <td style="padding: 20px;">{{$data->date}}</th>
                        <td style="padding: 20px;">{{$data->time}}</th>
                        <td style="padding: 20px;">{{$data->message}}</th>
                        <td style="padding: 20px;"><a class="delete_button" href="{{url('/deletereservation', $data->id)}}">Delete</a></th>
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