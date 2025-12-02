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
                <form action="{{url('/uploadweekly')}}" method="post" enctype="multipart/form-data" class="food_form">
    
                    @csrf

                    <h2>Place Your Food Here</h2>
    
                    <div class="input_grup">
                        <label for="">Food Name:</label>
                        <input style="color:blue;" type="text" name="foodname" placeholder="Write a title" required >
                    </div>
                    <div class="input_grup">
                        <label for="">Price:</label>
                        <input style="color:blue;" type="number" name="price" placeholder="Price" required >
                    </div>
                    <div class="input_grup">
                        <label for="">Image:</label>
                        <label for="firstimg"><i class="fa fa-plus" id="fileList"></i></label>
                        <input type="file" name="image" required style=" display: none;" id="firstimg" onchange="getImage(this.value);">
                        <div id="display-image"></div>
                    </div>
                    <div class="input_grup">
                        <label for="">Description</label>
                        <input style="color:blue;" type="text" name="description"  required>
                    </div>
                    <div class="input_grup">
                        <label for="">Time</label>
                        <select name="time" id="time" required>
                            <option value="breakfast" style="color: blue;">Breakfast</option>
                            <option value="lunch" style="color: blue;">Lunch</option>
                            <option value="dinner" style="color: blue;">Dinner</option>
                        </select>
                    </div>

                    <input type="submit" value="Save" class="submit_button">
                </form>
            </div>

            <div align="center" class="table_container">
                <table>
                    <tr>
                        <th style="padding: 30px">Food Name</th>
                        <th style="padding: 30px">Price</th>
                        <th style="padding: 30px">Description</th>
                        <th style="padding: 30px">Time</th>
                        <th style="padding: 30px">Image</th>
                        <th style="padding: 30px">Action</th>
                        <th style="padding: 30px">Action 2</th>
                    </tr>

                    @foreach($data as $data)

                    <tr align="center">
                        <td>{{$data->foodname}}</td>
                        <td>{{$data->price}}</td>
                        <td>{{$data->description}}</td>
                        <td>{{$data->time}}</td>
                        <td><img height="200" width="200" src="/weeklyimage/{{$data->image}}"></td>

                        <!-- <td><a class="delete_button" href="{{url('/deletemenu', $data->id)}}">Delete</a></td>
                        <td><a class="update_button" href="{{url('/updatemenu', $data->id)}}">Update</a></td> -->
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