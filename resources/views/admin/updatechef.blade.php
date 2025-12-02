<x-app-layout>
   
</x-app-layout>

<!DOCTYPE html>
<html lang="en">
  <head>

  <base href="/public">
    <!-- In admin folder, admincss.blade.php -->
    @include("admin.admincss")

  </head>
  <body>
    <div class="container-scoller d-flex">

      <!-- In admin folder, navbar.blade.php -->
      @include('admin.navbar')
      <div style="position: relative; top: 60px; right: -150px">

            <form action="{{url('/updatechefs', $data->id)}}" method="post" enctype="multipart/form-data">

                @csrf

                <div>
                    <label for="">Name</label>
                    <input style="color:blue;" type="text" name="name" placeholder="Write a Name" value="{{$data->name}}" required >
                </div>
                <div>
                    <label for="">Specialty</label>
                    <input style="color:blue;" type="text" name="specialty" placeholder="Write a specialty" value="{{$data->specialty}}" required >
                    
                </div>
                <div>
                    <label for="">Old Image</label>
                    <img src="/chefimage/{{$data->image}}" height="200" width="200">
                </div>
                <div>
                    <label for="">New Image</label>
                    <input type="file" name="image" required>
                </div>
                <div>
                    <input style="color: white; background-color: blue;" type="submit" value="Save">
                </div>


            </form>
            
        </div>
    
    </div>
    <!-- In admin folder, navbar.blade.php -->
    @include("admin.adminscript")
    
  </body>
</html>