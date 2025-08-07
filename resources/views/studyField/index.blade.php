@extends('layout')
@section('dashboard-content')

<h1>مجالات الدراسة</h1>
@if (@Session::get('deleted'))
<div class="alert alert-success alert-dismissible fade show" role="alert" id="gone">
  <strong>{{@Session::get('deleted')}}</strong>
  <button type="button" class="close" data-disimmis="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>
    
@endif

@if (@Session::get('delete_failed'))
<div class="alert alert-warning alert-dismissible fade show" role="alert" id="gone">
  <strong>{{@Session::get('delete_failed')}}</strong>
  <button type="button" class="close" data-disimmis="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>
    
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">كل مجالات الدراسة</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>الجامعة</th>
                        <th>الكلية</th>
                        <th>القسم</th>
                        <th>النسبة</th>
                        <th>المؤهل الاكاديمي</th>
                        <th>الحدث</th>
                   
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>الجامعة</th>
                        <th>الكلية</th>
                        <th>القسم</th>
                        <th>النسبة</th>
                        <th>المؤهل الاكاديمي</th>
                        <th>الحدث</th>
                        
                    </tr>
                </tfoot>
                <tbody>
                    
                    @foreach ($fieldofstudies as $fieldofstudy)

                    <tr>
                        @foreach ($univers as $university)
                        @if ($university->id == $fieldofstudy->university_id)
                        <td >{{$university->name}}</td>
                        @endif
                        @endforeach

                        @foreach ($colleges as $college)
                        @if ($college->id == $fieldofstudy->college_id)
                        <td >{{$college->name}}</td>
                        @endif
                        @endforeach

                        @foreach ($departments as $department)
                        @if ($department->id == $fieldofstudy->department_id)
                        <td >{{$department->name}}</td>
                        @endif
                        @endforeach

                        <td>{{$fieldofstudy->acceptance_percentage}}</td>

                        @foreach ($qualifieds as $qualified)
                        @if ($qualified->id == $fieldofstudy->qualified_id)
                        <td >{{$qualified->name}}</td>
                        @endif
                        @endforeach
                    
                        {{-- <td>{{$fieldofstudy->university->name}}</td>
                        <td>{{$fieldofstudy->college->name}}</td>
                        <td>{{$fieldofstudy->department->name}}</td>
                        <td>{{$fieldofstudy->acceptance_percentage}}</td>
                        <td>{{$fieldofstudy->qualified->name}}</td> --}}
                        <td>
                            <a href="{{URL::to('edit-studyfield')}}/{{$fieldofstudy->id}}" class="btn btn-outline-primary btn-sm">تعدبل</a>
                            |
                            <a href="{{URL::to('delete-studyfield')}}/{{$fieldofstudy->id}}" class="btn btn-outline-danger btn-sm" onclick="checkDelete()">حذف</a>
                        </td>
                        
                    </tr>
                    @endforeach
                    
                </tbody>
            </table>
        </div>
    </div>
</div>


<script>
    function checkDelete() {
        var check = confirm('هل انت متاكد من انك تريد حذف هذا العنصر؟');
        if (check) {
            return true;
        }
        return false;
    }
</script>
@endsection