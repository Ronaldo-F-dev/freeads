@session('success')
    <div class="col-md-4">
        <div class="alert alert-success fade show" role="alert"> {{ $value }}</div>
    </div>
@endsession
@session('error')
<div class="col-md-4">
    <div class="alert alert-danger  fade show" role="alert"> {{ $value }}</div>
</div>
@endsession
@session('warning')
<div class="col-md-4">
    <div class="alert alert-warning fade show" role="alert"> {{ $value }}</div>
</div>
@endsession
@session('info')
<div class="col-md-4">
    <div class="alert alert-info fade show" role="alert"> {{ $value }}</div>
</div>
@endsession
@if ($errors->any())
    <div class="col-md-4">
        <div class="alert alert-danger fade show" role="alert"> <strong>Please check the form below for errors</strong></div>
    </div>
@endif
