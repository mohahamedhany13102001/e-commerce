
<!DOCTYPE html>
<html>
  <head>
 @include('admin.css')
  </head>
  <body>
   @include('admin.header')
    @include('admin.sidebar')
      <!-- Sidebar Navigation end-->
      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">
              <form method="POST" action="{{url('add_category')}}">
                @csrf
                  <div class="input-group mb-3">
      <input type="text" class="form-control" name='category' placeholder="Recipient's username"  aria-describedby="basic-addon2">
      <div class="input-group-append">
      <button class="btn btn-primary" type="submit">Add Category</button>
      </div>
      </div>
              </form>


              <table class="table table-dark">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Category Name</th>
    </tr>
  </thead>
  <tbody>
      @foreach ($data as $data)
    <tr>
      <th scope="row">{{$data->id}}  </th>
      <td>{{$data->category_name}}<td>
    <a class="btn btn-danger"  href="{{url('delete_category',$data->id)}}"  >delete</a>
        <a class="btn btn-success"  href="{{url('edit_category',$data->id)}}"  >edit</a>

    </td></td>

    </tr>
</tbody>
@endforeach
</table>
        </div>
    </div>
    <!-- JavaScript files-->
    <script src="{{asset('admincss/vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('admincss/vendor/popper.js/umd/popper.min.js')}}"> </script>
    <script src="{{asset('admincss/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('admincss/vendor/jquery.cookie/jquery.cookie.js')}}"> </script>
    <script src="{{asset('admincss/vendor/chart.js/Chart.min.js')}}"></script>
    <script src="{{asset('admincss/vendor/jquery-validation/jquery.validate.min.js')}}"></script>
    <script src="{{asset('admincss/js/charts-home.js')}}"></script>
    <script src="{{asset('admincss/js/front.js')}}"></script>
  </body>
</html>








