k@extends('layouts.app')

@section('content')
<div class="container">
    <h2>إدارة الصفحات (1000 صفحة)</h2>
    <div class="row">
        @foreach($pages as $page)
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">الصفحة #{{ $page }}</h5>
                    <p class="card-text">حالة: نشطة</p>
                    <button class="btn btn-primary btn-sm">إدارة</button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
