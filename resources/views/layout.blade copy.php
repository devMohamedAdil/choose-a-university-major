<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>نظام اختيار التخصص الجامعي</title>

    <!-- Custom fonts for this template-->
    <link href="{{URL::to('vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template-->
    <link href="{{URL::to('css/sb-admin-2.min.css')}}" rel="stylesheet">
     <!-- Custom styles for this dataTables -->
    <link href="{{URL::to('vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">

    
        {{-- editor --}}
        <script src="{{URL::to('ckeditor/ckeditor.js')}}"></script>


        <style>
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-family: 'Nunito', sans-serif;
                font-weight: 200;
                height: 100vh;
                margin: 0;
            }

            .full-height {
                height: 100vh;
            }

            .flex-center {
                align-items: center;
                display: flex;
                justify-content: center;
            }

            .position-ref {
                position: relative;
            }

            .top-right {
                position: absolute;
                right: 10px;
                top: 18px;
            }

            .content {
                text-align: center;
            }

            .title {
                font-size: 84px;
            }

           

            .m-b-md {
                margin-bottom: 30px;
            }
        </style>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{URL::to('dashboard')}}">
                <div class="sidebar-brand-icon rotate-n-15">
                    {{-- <i class="fas fa-laugh-wink"></i> --}}
                </div>
                <div class="sidebar-brand-text mx-3"><sup>ادارة نظام اختيار التخصص الجامعي</sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="{{URL::to('dashboard')}}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>لوحة التحكم</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                المجالات
            </div>

            <!-- Nav Item - Pages Field Of Study Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#FieldOfStudy"
                    aria-expanded="true" aria-controls="FieldOfStudy">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>مجالات الدراسة</span>
                </a>
                <div id="FieldOfStudy" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{URL::to('create-studyfield')}}">اضافة مجال دراسة</a>
                        <a class="collapse-item" href="{{URL::to('all-studyfield')}}">كل المجالات الدراسية</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Pages Job Field Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#JobField"
                    aria-expanded="true" aria-controls="JobField">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>المجالات الوظيفية</span>
                </a>
                <div id="JobField" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{URL::to('create-jobfield')}}"> اضافة مجال وظيفي</a>
                        <a class="collapse-item" href="{{URL::to('all-jobfield')}}">كل المجالات الوظيفية</a>
                    </div>
                </div>
            </li>


            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                {{-- Addons --}}
            </div>

             <!-- Nav Item - Pages University Menu -->
             <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#University"
                    aria-expanded="true" aria-controls="University">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>الجامعات</span>
                </a>
                <div id="University" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{URL::to('create-university')}}">اضافة جامعة</a>
                        <a class="collapse-item" href="{{URL::to('all-university')}}">كل الجامعات</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Pages Departments Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#Departments"
                    aria-expanded="true" aria-controls="Departments">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>الاقسام</span>
                </a>
                <div id="Departments" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{URL::to('create-department')}}">اضافة قسم</a>
                        <a class="collapse-item" href="{{URL::to('all-department')}}">كل الاقسام</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Pages Colleges Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#Colleges"
                    aria-expanded="true" aria-controls="Colleges">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>الكليات</span>
                </a>
                <div id="Colleges" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{URL::to('create-college')}}">اضافة كلية</a>
                        <a class="collapse-item" href="{{URL::to('all-college')}}">كل الكليات</a>
                    </div>
                </div>
            </li>

             <!-- Divider -->
             <hr class="sidebar-divider">

          
             <!-- Nav Item - Pages Qualified Menu -->
             <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#Qualified"
                    aria-expanded="true" aria-controls="Qualified">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>المواد الؤهلة</span>
                </a>
                <div id="Qualified" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{URL::to('create-qualified')}}">اضافة مادة مؤهلة</a>
                        <a class="collapse-item" href="{{URL::to('all-qualified')}}">كل المواد المؤهلة</a>
                    </div>
                </div>
            </li>
          
            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

            
        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

				
				
				
				
				@yield('dashboard-content')
				
				
				
				
				
				
				
				
				
				
				
				
            </div>
            <!-- /.container-fluid -->
				
            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>جميع الحقوق محفوظة &copy; لموقع اختيار التخصص الجامعي 2021</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

   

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