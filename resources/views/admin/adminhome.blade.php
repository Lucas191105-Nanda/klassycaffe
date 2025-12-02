<x-app-layout>
   
</x-app-layout>

<!DOCTYPE html>
<html lang="en">
  <head>

    <!-- In admin folder, admincss.blade.php -->
    @include("admin.admincss")

  </head>
  <body>

    <!-- In admin folder, navbar.blade.php -->
    @include('admin.navbar')
   
    <!-- In admin folder, navbar.blade.php -->
    @include("admin.adminscript")
    
  </body>
</html>