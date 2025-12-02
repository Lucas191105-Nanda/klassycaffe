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
            <form action="{{url('/search')}}" method="get">

                @csrf
                <input type="text" class="search" name="search">
                <input type="submit" value="search" class="btn btn-success">
            </form>
          </div>
          <div class="table_container" align="center">
            <table bgcolor="black">
                <tr align="center">
                    <td style="padding:30px;">Name</td>
                    <td style="padding:30px;">Phone</td>
                    <td style="padding:30px;">Address</td>
                    <td style="padding:30px;">Foodname</td>
                    <td style="padding:30px;">Price</td>
                    <td style="padding:30px;">Quantity</td>
                    <td style="padding:30px;">Total Price</td>
                    <td style="padding:30px;">Action</td>
                </tr>
    
                @foreach($data as $data)
                <tr align="center">
                    <td style="padding:30px;">{{$data->name}}</td>
                    <td style="padding:30px;">{{$data->phone}}</td>
                    <td style="padding:30px;">{{$data->address}}</td>
                    <td style="padding:30px;">{{$data->foodname}}</td>
                    <td style="padding:30px;">{{$data->price}}</td>
                    <td style="padding:30px;">{{$data->quantity}}</td>
                    <td style="padding:30px;">{{$data->price * $data->quantity}}</td>
                    <td style="padding:30px;"><a class="delete_button" href="{{url('/deleteorder', $data->id)}}">Delete</a></td>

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