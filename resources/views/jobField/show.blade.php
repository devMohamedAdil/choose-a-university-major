@extends('main')
@section('content')

<h1>المجالات ٍ</h1>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">المجال الوظيفي المختار</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered"  width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>القسم</th>
                        <th>المجال الوظيفي</th>
                        <th>نبذة عن المجال</th>
                        <th>المهارات المطلوبة</th>
                   
                    </tr>
                </thead>
                <tfoot>
                    
                </tfoot>
                <tbody>
                    
                    @foreach ($jobfields as $jobfield)

                    <tr>
                        {{-- @foreach ($departments as $department)
                        @if ($department->id == $jobfield->department_id) --}}
                        <td >{{$name}}</td>
                        {{-- @endif
                        @endforeach --}}
                        <td>{{$jobfield->job_field}}</td>
                        <td>{{$jobfield->about}}</td>
                        <td>{{$jobfield->skills}}</td>
                       
                    </tr>
                    @endforeach
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
