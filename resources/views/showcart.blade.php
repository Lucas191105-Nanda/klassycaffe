<!DOCTYPE html>
<html lang="en">

<head>

    <base href="/public">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <title>Klassy Cafe - Restaurant HTML Template</title>
    <!--
    
TemplateMo 558 Klassy Cafe

https://templatemo.com/tm-558-klassy-cafe

-->
    <!-- Additional CSS Files -->
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.css">

    <link rel="stylesheet" href="assets/css/templatemo-klassy-cafe.css">

    <link rel="stylesheet" href="assets/css/owl-carousel.css">

    <link rel="stylesheet" href="assets/css/lightbox.css">

    <link
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"
        rel="stylesheet" />
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"
        rel="stylesheet" />
    <script
        type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <style>
        ::-webkit-scrollbar {
            width: 8px;
        }

        /* Track */
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        /* Handle */
        ::-webkit-scrollbar-thumb {
            background: #888;
        }

        /* Handle on hover */
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        .payment-info {
            background: blue;
            padding: 10px;
            border-radius: 6px;
            color: #fff;
            font-weight: bold;
        }

        .product-details {
            padding: 10px;
        }

        body {
            background: #eee;
            padding-top: 100px;
        }

        .cart {
            background: #fff;
            max-width: 1100px;
            /* batasi lebar agar pas di laptop */
            margin: 0 auto;
            /* center di layar */
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        .p-about {
            font-size: 12px;
        }

        .table-shadow {
            -webkit-box-shadow: 5px 5px 15px -2px rgba(0, 0, 0, 0.42);
            box-shadow: 5px 5px 15px -2px rgba(0, 0, 0, 0.42);
        }

        .type {
            font-weight: 400;
            font-size: 10px;
        }

        label.radio {
            cursor: pointer;
        }

        label.radio input {
            position: absolute;
            top: 0;
            left: 0;
            visibility: hidden;
            pointer-events: none;
        }

        label.radio span {
            padding: 1px 12px;
            border: 2px solid #ada9a9;
            display: inline-block;
            color: #8f37aa;
            border-radius: 3px;
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 300;
        }

        label.radio input:checked+span {
            border-color: #fff;
            background-color: blue;
            color: #fff;
        }

        .credit-inputs {
            background: rgb(102, 102, 221);
            color: #fff !important;
            border-color: rgb(102, 102, 221);
        }

        .credit-inputs::placeholder {
            color: #fff;
            font-size: 13px;
        }

        .credit-card-label {
            font-size: 9px;
            font-weight: 300;
        }

        .form-control.credit-inputs:focus {
            background: rgb(102, 102, 221);
            border: rgb(102, 102, 221);
        }

        .line {
            border-bottom: 1px solid rgb(102, 102, 221);
        }

        .information span {
            font-size: 12px;
            font-weight: 500;
        }

        .information {
            margin-bottom: 5px;
        }

        .items {
            -webkit-box-shadow: 5px 5px 4px -1px rgba(0, 0, 0, 0.25);
            box-shadow: 5px 5px 4px -1px rgba(0, 0, 0, 0.08);
        }

        .spec {
            font-size: 11px;
        }
    </style>

</head>

<body>

    <!-- ***** Preloader Start ***** -->
    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
    <!-- ***** Preloader End ***** -->


    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="index.html" class="logo">
                            <img src="assets/images/klassy-logo.png" align="klassy cafe html template">
                        </a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
                            <li class="scroll-to-section"><a href="{{ url('/home#top') }}" class="active">Home</a></li>
                            <li class="scroll-to-section"><a href="{{ url('/home#about') }}">About</a></li>
                            <li class="scroll-to-section"><a href="{{ url('/home#menu') }}">Menu</a></li>
                            <li class="scroll-to-section"><a href="{{ url('/home#chefs') }}">Chefs</a></li>
                            <li class="scroll-to-section"><a href="{{ url('/home#reservation') }}">Reservation</a></li>

                            <li class="scroll-to-section">
                                @auth
                                <a href="{{url('/showcart', Auth::user()->id)}}">
                                    Cart[{{$count}}]
                                </a>
                                @endauth

                                @guest
                                <a href="{{url('/login')}}">
                                    Cart[0]
                                </a>
                                @endguest
                            </li>




                            @if (Route::has('login'))
                            @auth
                            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                            @else
                            <li><a href="{{ route('login') }}">Log in</a></li>

                            @if (Route::has('register'))
                            <li><a href="{{ route('register') }}">Register</a></li>
                            @endif
                            @endauth
                            @endif
                        </ul>
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <!-- Checkout Page -->
    <div class="container mt-5 p-3 rounded cart">
        <div class="row no-gutters">
            <div class="col-md-8">
                <div class="product-details mr-2">
                    <div class="d-flex flex-row align-items-center">
                        <i class="fa fa-long-arrow-left"></i><span class="ml-2">Continue Shopping</span>
                    </div>
                    <hr />
                    <h6 class="mb-0">Shopping cart</h6>
                    <div class="d-flex justify-content-between">
                        <span>You have 4 items in your cart</span>
                        <div class="d-flex flex-row align-items-center">
                            <span class="text-black-50">Sort by:</span>
                            <div class="price ml-2">
                                <span class="mr-1">price</span><i class="fa fa-angle-down"></i>
                            </div>
                        </div>
                    </div>
                    <form action="{{url('orderconfirm')}}" method="post">

                        @csrf
                        @foreach($data as $item)
                        <div
                            class="d-flex justify-content-between align-items-center mt-3 p-2 items rounded">
                            <div class="d-flex flex-row">
                                <img
                                    class="rounded"
                                    src="{{ asset('foodimage/' . $item->image) }}"
                                    width="40" />
                                <div class="ml-2">
                                    <span class="font-weight-bold d-block">{{$item->title}}</span>
                                </div>
                            </div>
                            <div class="d-flex flex-row align-items-center">
                                <span class="d-block">{{$item->quantity}}</span><span class="d-block ml-5 font-weight-bold">{{$item->price}}</span><i class="fa fa-trash-o ml-3 text-black-50"></i>
                            </div>
                        </div>
                        @endforeach
                    </form>
                </div>
            </div>
            <div class="col-md-4">
                {{ asset('foodimage/' . $item->image) }}"
                <div class="payment-info">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Card details</span><img
                            class="rounded"
                            src="https://i.imgur.com/WU501C8.jpg"
                            width="30" />
                    </div>
                    <span class="type d-block mt-3 mb-1">Card type</span><label class="radio">
                        <input type="radio" name="card" value="payment" checked />
                        <span><img
                                width="30"
                                src="https://img.icons8.com/color/48/000000/mastercard.png" /></span>
                    </label>

                    <label class="radio">
                        <input type="radio" name="card" value="payment" />
                        <span><img
                                width="30"
                                src="https://img.icons8.com/officel/48/000000/visa.png" /></span>
                    </label>

                    <label class="radio">
                        <input type="radio" name="card" value="payment" />
                        <span><img
                                width="30"
                                src="https://img.icons8.com/ultraviolet/48/000000/amex.png" /></span>
                    </label>

                    <label class="radio">
                        <input type="radio" name="card" value="payment" />
                        <span><img
                                width="30"
                                src="https://img.icons8.com/officel/48/000000/paypal.png" /></span>
                    </label>
                    <div>
                        <label class="credit-card-label">Name on card</label><input
                            type="text"
                            class="form-control credit-inputs"
                            placeholder="Name" />
                    </div>
                    <div>
                        <label class="credit-card-label">Card number</label><input
                            type="text"
                            class="form-control credit-inputs"
                            placeholder="0000 0000 0000 0000" />
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="credit-card-label">Date</label><input
                                type="text"
                                class="form-control credit-inputs"
                                placeholder="12/24" />
                        </div>
                        <div class="col-md-6">
                            <label class="credit-card-label">CVV</label><input
                                type="text"
                                class="form-control credit-inputs"
                                placeholder="342" />
                        </div>
                    </div>
                    <hr class="line" />
                    <div class="d-flex justify-content-between information">
                        <span>Subtotal</span><span>$3000.00</span>
                    </div>
                    <div class="d-flex justify-content-between information">
                        <span>Shipping</span><span>$20.00</span>
                    </div>
                    <div class="d-flex justify-content-between information">
                        <span>Total(Incl. taxes)</span><span>$3020.00</span>
                    </div>
                    <button
                        class="btn btn-primary btn-block d-flex justify-content-between mt-3"
                        type="button">
                        <span>$3020.00</span><span>Checkout<i class="fa fa-long-arrow-right ml-1"></i></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $("#order").click(
            function() {
                $("#appear").show();
            }

        );
        $("#close").click(
            function() {
                $("#appear").hide();
            }

        );
    </script>


    <!-- jQuery -->
    <script src="assets/js/jquery-2.1.0.min.js"></script>

    <!-- Bootstrap -->
    <script src="assets/js/popper.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Plugins -->
    <script src="assets/js/owl-carousel.js"></script>
    <script src="assets/js/accordions.js"></script>
    <script src="assets/js/datepicker.js"></script>
    <script src="assets/js/scrollreveal.min.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/imgfix.min.js"></script>
    <script src="assets/js/slick.js"></script>
    <script src="assets/js/lightbox.js"></script>
    <script src="assets/js/isotope.js"></script>

    <!-- Global Init -->
    <script src="assets/js/custom.js"></script>
    <script>
        $(function() {
            var selectedClass = "";
            $("p").click(function() {
                selectedClass = $(this).attr("data-rel");
                $("#portfolio").fadeTo(50, 0.1);
                $("#portfolio div").not("." + selectedClass).fadeOut();
                setTimeout(function() {
                    $("." + selectedClass).fadeIn();
                    $("#portfolio").fadeTo(50, 1);
                }, 500);

            });
        });
    </script>
</body>

</html>