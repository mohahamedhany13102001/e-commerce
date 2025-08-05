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
        <!-- slider section -->

        <!--start product details  -->

        <section class="shop_section layout_padding">
            <div class="container">
                <div class="heading_container heading_center">
                    <h2>
                        Latest Products
                    </h2>
                </div>
                <div class="row d-flex justify-content-center text-align-center">

                    <div class="col-md-10 " >
                        <div class="box">

                                <div class="img-box center" >
                                    <img src="/products/{{ $data->image }}" width="400px" height="400px"  alt="">
                                </div>
                                <div class="detail-box">
                                    <h6>
                                        {{ $data->title }}
                                    </h6>
                                    <h6>
                                        Price
                                        <span>
                                            {{ $data->price }} </span>
                                    </h6>
                                </div>
                                <div class="detail-box">
                                    <h6>
                                        Category{{ $data->category }}
                                    </h6>
                                    <h6>
                                        Available Quantity
                                        <span >
                                            {{ $data->quantity }} </span>
                                    </h6>
                                </div>
                                <h6>
                                        {{$data->desc}}
                                    </h6>
                                <div class="new">
                                    <span>
                                        New
                                    </span>
                                </div>
                            
                        </div>
                    </div>


                </div>
                <div class="btn-box">
                    <a href="">
                        View All Products
                    </a>
                </div>
            </div>
        </section>








        <!--end product details  -->


        <!-- info section -->

        @include('home.footer')

        <!-- end info section -->


        <script src="{{ asset('js/jquery-3.4.1.min.js') }}"></script>
        <script src="{{ asset('js/bootstrap.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
        <script src="{{ asset('js/custom.js') }}"></script>

</body>

</html>
