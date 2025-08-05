<!DOCTYPE html>
<html>

<head>
    @include('home/css')
</head>

<body>
    <div class="hero_area">
        <!-- header section strats -->
        @include('home.header')
        <!-- end header section -->

    </div>

    {{-- {{$carts->user_id}}

  <h1>{{$carts->product_id}}</h1>
<h1>{{$carts->product->title}}</h1>
<h1>{{$carts->user->name}}</h1> --}}


    <div class="container">

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Product title</th>
                    <th scope="col">Price</th>
                    <th scope="col">image</th>
                </tr>

                <?php
                $value = 0;

                ?>
            </thead>
            <tbody>
                <tr>
                    @foreach ($cart as $cart)
                        <th>{{ $cart->product->title }}</th>
                        <th>{{ $cart->product->price }}</th>
                        <th><img src="products/{{ $cart->image }}"></th>
                        <th><a class="btn btn-danger" href="{{ url('delete_cart/' . $cart->id) }}">Delete</a></th>


                </tr>
                <?php
                $value = $value + $cart->product->price;
                ?>
                @endforeach
            </tbody>
        </table>
        <div>
            <h3>total price in cart : ${{ $value }}</h3>
        </div>
    </div>

    <div class="container">

        <form method="POST" action="{{url('confirm_order')}}">
            @csrf
            <div class="form">
                <label>Recevier Name</label>
                <input type="text" name="name" class="form-control" value="{{Auth::user()->name}}">
            </div>
            <div class="form-group">
                <label>Recevier Address</label>
                <input type="text" name="address" class="form-control" value="{{Auth::user()->address}} ">
    </div>
    <div class="form-group">
        <label>Recevier Phone</label>
        <input type="text" name="phone" class="form-control" value="{{Auth::user()->phone}}">
        </div>
        <button type="submit" class="btn btn-primary">place order</button>
        </form>
        </div>




        <!-- info section -->

        @include('home.footer')

        <!-- end info section -->


        <script src="{{ asset('js/jquery-3.4.1.min.js') }}"></script>
        <script src="{{ asset('js/bootstrap.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
        <script src="{{ asset('js/custom.js') }}"></script>

</body>

</html>
