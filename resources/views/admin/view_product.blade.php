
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
<form method="GET" action="{{url('product_search')}}">
@csrf
    <div class="input-group mb-3">
        <input type="search" name="search" class="form-control"  >
        <button type="submit" value="search">search</button>
    </div>
</form>


<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">title</th>
      <th scope="col">desc</th>
      <th scope="col">price</th>
      <th scope="col">quantity</th>
      <th scope="col">image</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($product as $products)

    <tr>
      <th >{{$products->id}}</th>
      <td>{{$products->title}}</td>
      <td>{!!Str::limit($products->desc,50)!!}</td>
      <td>{{$products->price}}</td>
      <td>{{$products->quantity}}</td>
      <td><img src="products/{{$products->image}}" style="width: 100px; height: 100px" class="img-thumbnail" ></td>
      <td>    <a class="btn btn-danger"  href="{{url('delete_product',$products->id)}}"  >delete</a> </td>
            <td>    <a class="btn btn-success"  href="{{url('edit_product',$products->id)}}"  >Edit</a> </td>

    </tr>
    @endforeach


</tbody>
</table>



</div>
{{$product->onEachSide(1)->links()}}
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








