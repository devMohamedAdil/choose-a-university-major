@extends('layout')
@section('dashboard-content')
<h1>اضافة مجالات الدراسة</h1>
    
@if (@Session::get('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert" id="gone">
  <strong>{{@Session::get('success')}}</strong>
  <button type="button" class="close" data-disimmis="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>
    
@endif

@if (@Session::get('failed'))
<div class="alert alert-warning alert-dismissible fade show" role="alert" id="gone">
  <strong>{{@Session::get('failed')}}</strong>
  <button type="button" class="close" data-disimmis="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>
    
@endif

<form action="{{URL::to('post-studyfield-form')}}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
      <label for="exampleInputEmail1"> اختر اسم الجامعة</label>
      <select class="form-control" name="university">
        <option>اختر</option>
        @foreach ($univers as $university)
            <option value="{{$university->id}}">{{$university->name}}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="exampleInputEmail1"> اختر اسم الكلية</label>
      <select class="form-control" name="college">
        <option>اختر</option>
        @foreach ($colleges as $college)
            <option value="{{$college->id}}">{{$college->name}}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="exampleInputEmail1"> اختر اسم القسم</label>
      <select class="form-control" name="department">
        <option>اختر</option>
        @foreach ($departments as $department)
            <option value="{{$department->id}}">{{$department->name}}</option>
        @endforeach
      </select>
    </div>
    <div class="form-group">
      <label for="exampleInputEmail1">نسبة القبول</label>
      <input type="number" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="ادخل نسبة القبول" name="acceptance_percentage">
    </div>
    <div class="form-group">
      <label for="exampleInputEmail1"> اختر المؤهل الاكاديمي</label>
      <select class="form-control" name="qualified">
        <option>اختر</option>
        @foreach ($qualifieds as $qualified)
            <option value="{{$qualified->id}}">{{$qualified->name}}</option>
        @endforeach
      </select>
    </div>
  
    
    <button type="submit" class="btn btn-primary">حفظ</button>
  </form>

  
@endsection