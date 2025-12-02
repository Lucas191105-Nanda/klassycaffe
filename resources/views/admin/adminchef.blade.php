<x-app-layout>
   
</x-app-layout>

<!DOCTYPE html>
<html lang="en">
  <head>

    <!-- In admin folder, admincss.blade.php -->
    @include("admin.admincss")

  </head>
  <body>

    <div class="container-scoller d-flex" style="height: auto;">
      <!-- In admin folder, navbar.blade.php -->
      @include('admin.navbar')

        <div style="padding: 2rem 4rem 2rem 5rem; position: relative" class="container">
            <div align="center" class="form_container">
                <form action="{{url('/uploadchef')}}" method="post" enctype="multipart/form-data" class="food_form">
    
                    @csrf

                    <h2>Place Your Chef Here</h2>
    
                    <div class="input_grup">
                        <label for="">Name:</label>
                        <input style="color:blue;" type="text" name="name" placeholder="Write a Name" required >
                    </div>
                    <div class="input_grup">
                        <label for="">Specialty:</label>
                        <input style="color:blue;" type="text" name="specialty" placeholder="Write a specialty" required >
                        
                    </div>
                    <div class="input_grup">
                        <label for="">Image:</label>
                        <label for="firstimg"><i class="fa fa-plus" id="fileList"></i></label>
                        <input type="file" name="image" required style=" display: none;" id="firstimg" onchange="getImage(this.value);">
                        <div id="display-image"></div>
                    </div>

                    <input class="submit_button" type="submit" value="Save">
    
                </form>
            </div>
            <div align="center" class="table_container">
                <table>
                    <tr>
                        <th style="padding: 30px">Food Name</th>
                        <th style="padding: 30px">Specialty</th>
                        <th style="padding: 30px">Image</th>
                        <th style="padding: 30px">Action</th>
                        <th style="padding: 30px">Action 2</th>
                    </tr>

                    @foreach($data as $data)

                    <tr align="center">
                        <td>{{$data->name}}</td>
                        <td>{{$data->specialty}}</td>
                        <td><img height="200" width="200" src="/chefimage/{{$data->image}}"></td>

                        <td><a class="delete_button" href="{{url('/deletechef', $data->id)}}">Delete</a></td>
                        <td><a class="update_button" href="{{url('/updatechef', $data->id)}}">Update</a></td>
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