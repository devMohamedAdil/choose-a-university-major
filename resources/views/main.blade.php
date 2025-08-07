<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>اختيار التخصص الجامعي</title>

    <!-- Custom fonts for this template-->
    <link href="{{URL::to('vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template-->
    <link href="{{URL::to('css/sb-admin-2.min.css')}}" rel="stylesheet">
    <link href="{{URL::to('css/bootstrap.min.css')}}" rel="stylesheet">
    <!-- Custom styles for this dataTables -->
    <link href="{{URL::to('vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{URL::to('overlay/main.css')}}" rel="stylesheet">
    <style>
        #card{
            margin-top: 10px;
            width: 100%;
            opacity: 0.9;
        }
        #table-responsive{
        font: bold;
        }
        #row{
        margin-top: 20px;
        }
    
    </style>
</head>
    <body class="loading">
        {{-- <div class="flex-center position-ref full-height">
            <div class="content"> --}}

                @yield('content')

            {{-- </div>
        </div> --}}


        <script type="text/javascript">
        $("#search").on("click", function() {
            var qualified = document.getElementById("qualified").value;
            var acceptance_percentage = document.getElementById("acceptance_percentage").value;
            $.ajax({
                url: window.loction.href="get-data/"+ [qualified],[  acceptance_percentage];
            });
        });

        </script>
        <!-- Bootstrap core JavaScript-->
    <script src="{{URL::to('vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{URL::to('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{URL::to('vendor/jquery-easing/jquery.easing.min.js')}}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{URL::to('js/sb-admin-2.min.js')}}"></script>

    <!-- Page level plugins -->
    <script src="{{URL::to('vendor/chart.js/Chart.min.js')}}"></script>

    <!-- Page level custom scripts -->
    <script src="{{URL::to('js/demo/chart-area-demo.js')}}"></script>
    <script src="{{URL::to('js/demo/chart-pie-demo.js')}}"></script>

    <!-- dataTable level plugins -->
    <script src="{{URL::to('vendor/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{URL::to('vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>
  
    <!-- dataTable level custom scripts -->
    <script src="{{URL::to('js/demo/datatables-demo.js')}}"></script>
    </body>
</html>
