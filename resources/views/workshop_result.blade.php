@extends('template.default')
@section('content')
<div class="container pt-5 text-center">
    <h1 class="text-success">บันทึกข้อมูลสำเร็จ!</h1>
    <div class="card mx-auto mt-4" style="max-width: 600px;">
        <div class="card-body text-start">
            <p><strong>ชื่อ:</strong> {{ $data['fname'] }}</p>
            <p><strong>นามสกุล:</strong> {{ $data['lname'] }}</p>
            <p><strong>วันเกิด:</strong> {{ $data['bdate'] }}</p>
            <p><strong>อายุ:</strong> {{ $data['age'] }}</p>
            <p><strong>เพศ:</strong> {{ $data['sex'] ?? 'ไม่ได้ระบุ' }}</p>
            <p><strong>ที่อยู่:</strong> {{ $data['address'] }}</p>
            <p><strong>สีที่ชอบ:</strong> {{ $data['color'] }}</p>
            <p><strong>แนวเพลงที่ชอบ:</strong> {{ $data['music'] }}</p>
        </div>
        <div class="card-footer">
            <a href="/workshop" class="btn btn-primary">กลับหน้าหลัก</a>
        </div>
    </div>
</div>
@endsection
