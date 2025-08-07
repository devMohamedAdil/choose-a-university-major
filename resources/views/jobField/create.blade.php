@extends('layout')
@section('dashboard-content')
<h1>اضافة المجالات الوظيفية</h1>
    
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

<form action="{{URL::to('post-jobfield-form')}}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
      <label for="exampleInputEmail1"> اختر اسم القسم</label>
      <select class="form-control" name="department">
       
        @foreach ($departments as $department)
            <option value="{{$department->id}}">{{$department->name}}</option>
        @endforeach
      </select>
    </div>
    <div class="form-group">
      <label for="exampleInputEmail1">المجال الوظيفي</label>
      <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="ادخل المجال الوظيفي " name=" jobField">
    </div>
    <div class="form-group">
      <label for="exampleInputEmail1">نبذة عن المجال</label>
      <textarea name="about" id="editor1" cols="30" rows="10"></textarea>
     </div>
    <div class="form-group">
      <label for="exampleInputEmail1">المهارات المطلوبة</label>
      <textarea name="skills" id="editor2" cols="30" rows="10"></textarea>
     </div>
    
    <button type="submit" class="btn btn-primary">حفظ</button>
    <script>
      // Replace the <textarea id="editor1"> with a CKEditor 4
      // instance, using default configuration.
      CKEDITOR.replace( 'editor1' );
      CKEDITOR.replace( 'editor2' );
  </script>
  </form>

  
@endsection