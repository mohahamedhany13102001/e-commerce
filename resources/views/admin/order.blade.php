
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
<table class="table table-dark">
  <thead>
    <tr>
      <th scope="col">customer Name</th>
      <th scope="col">Address</th>
      <th scope="col">Phone</th>
      <th scope="col">product title</th>
      <th scope="col">Price</th>
      <th scope="col">Image</th>
      <th scope="col">status</th>
      <th scope="col">change status</th>
      <th scope="col">Print pdf</th>




    </tr>
  </thead>
  <tbody>
@foreach ($data as $data)

<tr>
    <th scope="row">{{$data->name}}</th>
    <td>{{$data->rec_address}}</td>
    <td>{{$data->phone}}</td>
    <td>{{$data->product->title}}</td>
    <td>{{$data->product->price}}</td>
    <td><img src="products/{{$data->product->image}}" style="width: 100px; height: 100px" class="img-thumbnail"></td>
    <td>
        @if ($data->status == 'in progress')
<span style="color: red">{{$data->status}}</span>
@elseif ($data->status == 'ON the WAY')
<span style="color:blue">{{$data->status}}</span>
@else
<span style="color:yellow">{{$data->status}}</span>

        @endif
    </td>
<td><a class="btn btn-primary" href="{{ url('on_the_way/' . $data->id) }}">On the way</a></td>
    <td><a class="btn btn-success" href="{{ url('delivered/' . $data->id) }}">Delivered</a></td>
    <td><a class="btn btn-secondary" href="{{ url('print_pdf/' . $data->id) }}">print pdf</a></td>



</tr>
@endforeach

  </tbody>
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








