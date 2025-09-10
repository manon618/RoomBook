@extends('layouts.app')
@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="alert alert-success">
        <h4 class="alert-heading">จองสำเร็จ!</h4>
        <p>ขอบคุณ {{ $booking->first_name }} {{ $booking->last_name }}</p>
        <hr>
        <p class="mb-0">ระบบได้ตัดห้องคงเหลือเรียบร้อย และส่งอีเมลยืนยัน (ถ้ากรอกอีเมล)</p>
      </div>
    </div>
  </div>
</div>
@endsection
