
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
<form method="POSt" action="{{url('upload_product')}}" enctype="multipart/form-data">
    @csrf
    <h1 class="text-center">Add Product</h1>

    <div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label"> Title</label>
  <input type="text" class="form-control" id="exampleFormControlInput1" name="title">
</div>
<div class="mb-3">
  <label for="exampleFormControlTextarea1" class="form-label">desc</label>
  <textarea class="form-control" id="exampleFormControlTextarea1" name="desc" rows="3"></textarea>
</div>
<div class="mb-3">
  <label for="exampleFormControlTextarea1" class="form-label">Price</label>
  <input type="text" class="form-control" id="exampleFormControlInput1" name="price">
</div>
<div class="mb-3">
  <label for="exampleFormControlTextarea1" class="form-label">Quantity</label>
  <input type="number" class="form-control" id="exampleFormControlInput1" name="quantity">
</div>
<select name="category" required class="form-select my-3" >
  <option selected>Product Category</option>
  @foreach ($category as $category)
<option >{{$category->category_name}}</option>
  @endforeach


</select>
<div class="mb-3">
  <label for="formFile" class="form-label">Product image</label>
  <input class="form-control" type="file" id="formFile" name="image">
</div>
      <button class="btn btn-primary" type="submit">Add Product</button>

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








