@extends('template.default')

@section('content')

<div class="container mt-4">
    <h1>Wrokshop #HTML - FORM</h1>

    <form id="workshopForm" action="{{ route('workshop.store') }}" method="POST">
        @csrf
        <div class="row mt-3">
            <div class="col-md-4">
                <label for="fname">
                    ชื่อ
                </label>
            </div>
            <div class="col-md-8">
                <input id="fname" name="fname" class="form-control">
                <small id="fname-error" class="text-danger d-none">
                    กรุณากรอกชื่อ
                </small>
            </div>
        </div>


        <div class="row mt-3">
            <div class="col-md-4">
                <label for="lname">
                    สกุล
                </label>
            </div>
            <div class="col-md-8">
                <input id="lname" name="lname" class="form-control">
                <small id="lname-error" class="text-danger d-none">
                    กรุณากรอกสกุล
                </small>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <label>
                    วัน/เดือน/ปีเกิด
                </label>
            </div>
            <div class="col-md-8">
                <input type="date" id="birth" name="bdate" class="form-control">
                <small id="birth-error" class="text-danger d-none">
                    กรุณาเลือกวันเกิด
                </small>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <label for="age">
                    อายุ
                </label>
            </div>
            <div class="col-md-8">
                <input id="age" name="age" class="form-control">
                <small id="age-error" class="text-danger d-none">
                    กรุณากรอกอายุ
                </small>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <label>
                    เพศ
                </label>
            </div>
            <div class="col-md-8">
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="sex" value="ชาย">
                    <label class="form-check-label">
                        ชาย
                    </label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="sex" value="หญิง">
                    <label class="form-check-label">
                        หญิง
                    </label>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <label>
                    รูป
                </label>
            </div>
            <div class="col-md-8">
                <input type="file" name="photo" class="form-control">
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <label for="address">
                    ที่อยู่
                </label>
            </div>
            <div class="col-md-8">
                <textarea id="address" name="address" class="form-control">
                </textarea>
                <small id="address-error" class="text-danger d-none">
                    กรุณากรอกที่อยู่
                </small>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <label>
                    สีที่ชอบ
                </label>
            </div>
            <div class="col-md-8">
                <select name="color" class="form-select">
                <option value="แดง">สีแดง</option>
                <option value="เหลือง">สีเหลือง</option>
                <option value="น้ำเงิน">สีน้ำเงิน</option>
            </select>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <label>
                    แนวเพลงที่ชอบ
                </label>
            </div>
            <div class="col-md-8">
                <div class="form-check form-check-inline">
                    <input type="radio" name="music" value="เพื่อชีวิต">
                    <label class="form-check-label">
                        เพื่อชีวิต
                    </label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" name="music" value="ลูกทุ่ง">
                    <label class="form-check-label">
                        ลูกทุ่ง
                    </label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" name="music" value="อื่น ๆ">
                    <label class="form-check-label">
                        อื่น ๆ
                    </label>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-8 offset-md-4">
                <div class="form-check">
                    <input type="checkbox" name="agree" value="1">
                    <label class="form-check-label">
                        ยินยอมให้เก็บข้อมูล
                    </label>
                </div>
            </div>
        </div>

        <div class="row mt-5 align-items-center">
            <div class="col-md-3">
                <button type="reset" class="btn btn-light w-100">
                    Reset
                </button>
            </div>

            <div class="col-md-3 ms-auto">
                <button type="submit" class="btn btn-success w-100">
                    Submit
                </button>
            </div>
        </div>


    </form>
</div>

@endsection

@push('styles')
<style>
    .is-invalid { border: 2px solid #dc3545 !important; }
    .is-valid { border: 2px solid #198754 !important; }
</style>
@endpush

@push('scripts')
<script>
document.getElementById('myForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let valid = true;

    function checkInput(id, errorId) {
        const input = document.getElementById(id);
        const error = document.getElementById(errorId);

        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            input.classList.remove('is-valid');
            error.classList.remove('d-none');
            valid = false;
        } else {
            input.classList.add('is-valid');
            input.classList.remove('is-invalid');
            error.classList.add('d-none');
        }
    }

    checkInput('fname', 'fname-error');
    checkInput('lname', 'lname-error');
    checkInput('birth', 'birth-error');
    checkInput('age', 'age-error');
    checkInput('address', 'address-error');

});
</script>
@endpush
