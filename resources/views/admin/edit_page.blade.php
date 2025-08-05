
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
<form method="POST" action="{{url('update_product',$data->id)}}" enctype="multipart/form-data">
    @csrf
    <h1 class="text-center">Upadete Product</h1>

    <div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Title</label>
  <input type="text" class="form-control" value="{{$data->title}}" id="exampleFormControlInput1" name="title">
</div>
<div class="mb-3">
  <label for="exampleFormControlTextarea1" class="form-label">desc</label>
  <textarea class="form-control" id="exampleFormControlTextarea1"   name="desc" >{{$data->desc}}</textarea>
</div>
<div class="mb-3">
  <label for="exampleFormControlTextarea1" class="form-label">Price</label>
  <input type="text" class="form-control" id="exampleFormControlInput1" value="{{$data->price}}" name="price">
</div>
<div class="mb-3">
  <label for="exampleFormControlTextarea1" class="form-label">Quantity</label>
  <input type="number" class="form-control" id="exampleFormControlInput1" value="{{$data->quantity}}" name="quantity">
</div>

<select name="category" required class="form-select my-3" >
<option value="{{$data->category}}">{{$data->category}}</option>
@foreach ($category as $category)
<option >{{$category->category_name}}</option>
  @endforeach
</select>
<div>
<<img style="width: 100px; height: 100px" src="/products/{{$data->image}}">
  <input class="form-control" type="file" id="formFile" name="image">

</div>
      <button class="btn btn-primary" type="submit">Update Product</button>

</form>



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








