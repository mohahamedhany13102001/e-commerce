<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @include('home.css')
</head>
<body>
<div class="hero_area">
    <!-- header section strats -->
   @include('home.header')
    <!-- end header section -->

</div>


<div class="container">
    <table class="table">
  <thead>
    <tr>
      <th scope="col">Product Name</th>
      <th scope="col">price</th>
      <th scope="col">Delivery status</th>
      <th scope="col">Image</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($order as $order)

    <tr>
        <th> {{$order->product->title}}</th>
        <td>{{$order->product->price}}</td>
        <td>{{$order->status}}</td>
        <td>      <td><img src="products/{{$order->product->image}}" style="width: 100px; height: 100px" class="img-thumbnail" ></td>
</td>
    </tr>
    @endforeach


  </tbody>
</table>
</div>

    @include('home.footer')
</body>
</html>
