<!DOCTYPE html>
<html lang="th">
<head>
    <title>Workshop HTML Form</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=K2D:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&family=Niramit:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;1,200;1,300;1,400;1,500;1,600;1,700&family=Trirong:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: "K2D", sans-serif;  
        }

        </style>
    </head>
    <body>
        <div class = "container mt-4">
            <h1>Wrokshop #HTML - FROM</h1>

            <form>
                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="fname">
                            ชื่อ
                        </label>
                    </div>
                    <div class="col">
                        <input id="fname"class="form-control">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="lname">
                            สกุล
                        </label>
                    </div>
                    <div class="col">
                        <input id="lname"class="form-control">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="dname">
                            วัน/เดือน/ปีเกิด
                        </label>
                    </div>
                    
                    <div class="col">
                       <input type="date">
                    </div>

                    <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="aname">
                            อายุ
                        </label>
                    </div>
                    <div class="col">
                        <input id="aname"class="form-control">
                    </div>

                    <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="radioDefault">
                            เพศ
                        </label>
                    </div>

                    <div class="col-sm-12 col-md-1">
                        <div class="form-check ">
                            <input class="form-check-input" type="radio" name="sex" id="sex1">
                            <label class="form-check-label" for="sex1">
                                ชาย
                            </label>
                        </div>
                        
                    </div> 
                       
                        <div class="col">   
                        <div class="form-check">
                        <input class="form-check-input" type="radio" name="sex" id="sex2">
                        <label class="form-check-label" for="sex2">
                            หญิง
                        </label>
                        </div>
                     </div>  
                     </div> 

                    <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="aname">
                            รูป
                        </label>
                    </div>
                    <div class="col">
                        <input type="file">
                    </div>

                    <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="aname">
                            ที่อยู่
                        </label>
                    </div>
                            <div class="col-8">
                        <textarea class="form-control">
                        </textarea>
                    </div>

                    <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="aname">
                            สีที่ชอบ
                        </label>
                    </div>
                        <div class="col-3">
                        <select class="form-select">
                            <option>สีแดง</option>
                            <option>สีเหลือง</option>
                            <option>สีน้ำเงิน</option>
                        </select>
                        </div>
                        
                    <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                            แนวเพลงที่ชอบ
                        </label>
                    </div>

                    <div class="col-sm-12 col-md-3">
                        <div class="form-check from-check-inline">
                            <input class="form-check-input" type="radio" name="music" id="music1" value="เพื่อชีวิต"> 
                            <label class="form-check-label" for="music1">
                                เพื่อชีวิต
                            </label>
                        </div>
                    </div>    
                        <div class="col">   
                        <div class="form-check from-check-inline">
                        <input class="form-check-input" type="radio" name="music" id="music2" value="ลูกทุ่ง">
                        <label class="form-check-label" for="music2">
                            ลูกทุ่ง
                        </label>
                        </div>
                        </div>

                        <div class="col">   
                        <div class="form-check from-check-inline">
                        <input class="form-check-input" type="radio" name="music" id="music3" value="อื่น ๆ">
                        <label class="form-check-label" for="music3">
                            อื่น ๆ
                        </label>
                        </div>
                        </div>

                        <div class="row mt-5">
                        <div class="col-sm-12 col-md-4 mb-3">
                        <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                        <label class="form-check-label" for="checkDefault">
                            ยินยอมให้เก็บข้อมูล
                        </label>
                        </div>
                        </div>
                    </div>
                    <div class="row mt-5">
                        <div class="col-sm-12 col-md-10">
                            
                            <button type="reset" class="btn btn-light">
                                Reset
                            </button>
                        </div>

                        <div class="col">
                                <button type="submit" class="btn btn-success">
                                    Submit
                                </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </body>
</html>