<?php
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة الوكيل</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand">يوسف | دعم تقني</span>
            <a href="/agent/login.php" class="btn btn-outline-light btn-sm">خروج</a>
        </div>
    </nav>
    <div class="container py-4">
        <div class="row g-3">
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted">تذاكر مفتوحة</h6>
                        <p class="display-6 mb-0">12</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted">في انتظار رد العميل</h6>
                        <p class="display-6 mb-0">4</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted">تم حلها اليوم</h6>
                        <p class="display-6 mb-0">6</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted">متوسط زمن الرد</h6>
                        <p class="display-6 mb-0">3 د</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">تذاكر القسم</h5>
                <div>
                    <button class="btn btn-outline-primary btn-sm">تحديث</button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>رقم التذكرة</th>
                            <th>العميل</th>
                            <th>القسم</th>
                            <th>الأولوية</th>
                            <th>آخر تحديث</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#1527</td>
                            <td>أحمد النجار</td>
                            <td>دعم تقني</td>
                            <td><span class="badge bg-danger">عالية</span></td>
                            <td>قبل 5 دقائق</td>
                            <td><a href="#" class="btn btn-sm btn-primary">فتح</a></td>
                        </tr>
                        <tr>
                            <td>#1526</td>
                            <td>سارة عز</td>
                            <td>دفع</td>
                            <td><span class="badge bg-warning text-dark">متوسطة</span></td>
                            <td>قبل 12 دقيقة</td>
                            <td><a href="#" class="btn btn-sm btn-primary">فتح</a></td>
                        </tr>
                        <tr>
                            <td>#1525</td>
                            <td>شركة أفق</td>
                            <td>مبيعات</td>
                            <td><span class="badge bg-success">منخفضة</span></td>
                            <td>قبل 25 دقيقة</td>
                            <td><a href="#" class="btn btn-sm btn-primary">فتح</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
