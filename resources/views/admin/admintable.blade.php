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
                <form action="{{url('/uploadtable')}}" method="post" enctype="multipart/form-data" class="food_form">
    
                    @csrf

                    <h2>Place Table Here</h2>
    
                    <div class="input_grup">
                        <label for="">Name:</label>
                        <input style="color:blue;" type="text" name="name" placeholder="Write a Name" required >
                    </div>
                    <input class="submit_button" type="submit" value="Save">
                </form>
            </div>
            <div align="center" class="table_container">
                <table>
                    <tr>
                        <th style="padding: 30px">Table Name</th>
                        <th style="padding: 30px">Availability</th>
                        <th style="padding: 30px">Delete</th>
                    </tr>

                    @foreach($data as $data)

                    <tr align="center" style="padding: 15px 0;">
                        <td style="padding: 15px;">{{$data->table_name}}</td>
                        <td style="padding: 15px;">
                            @if($data->is_available)
                                <span style="background-color: #28a745; color: white; padding: 8px 16px; border-radius: 4px; font-weight: bold;">
                                    Available
                                </span>
                            @else
                                <span style="background-color: #dc3545; color: white; padding: 8px 16px; border-radius: 4px; font-weight: bold;">
                                    Not Available
                                </span>
                            @endif
                        </td>
                        <td style="padding: 15px;"><a class="delete_button" href="{{url('/deletetable', $data->id)}}">Delete</a></td>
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