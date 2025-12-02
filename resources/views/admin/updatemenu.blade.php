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

            <form action="{{url('/update', $data->id)}}" method="post" enctype="multipart/form-data">

                @csrf

                <div>
                    <label for="">Title</label>
                    <input style="color:blue;" type="text" name="title" placeholder="Write a title" value="{{$data->title}}" required >
                </div>
                <div>
                    <label for="">Price</label>
                    <input style="color:blue;" type="number" name="price" placeholder="Price" value="{{$data->price}}" required >
                </div>
                <div>
                    <label for="">Description</label>
                    <input style="color:blue;" type="text" name="Description"  value="{{$data->description}}"required >
                </div>
                <div>
                    <label for="">Old Image</label>
                    <img src="/foodimage/{{$data->image}}" height="200" width="200">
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