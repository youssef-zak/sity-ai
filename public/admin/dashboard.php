<?php
require_once __DIR__ . '/../../config/config.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة الأدمن</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">إدارة Sity Cloud</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div id="nav" class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">التقارير</a></li>
                    <li class="nav-item"><a class="nav-link" href="#agents">الوكلاء</a></li>
                    <li class="nav-item"><a class="nav-link" href="#ai">إعدادات الذكاء</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="row g-3">
            <div class="col-md-3">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <p class="text-muted mb-1">إجمالي التذاكر</p>
                        <h2>248</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <p class="text-muted mb-1">مفتوحة الآن</p>
                        <h2>68</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <p class="text-muted mb-1">متوسط زمن الإغلاق</p>
                        <h2>4.2 س</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <p class="text-muted mb-1">رضا العملاء</p>
                        <h2>92%</h2>
                    </div>
                </div>
            </div>
        </div>

        <section id="agents" class="mt-4">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">فريق الدعم</h5>
                    <button class="btn btn-sm btn-success">+ إضافة وكيل</button>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>القسم</th>
                                <th>تذاكر نشطة</th>
                                <th>متوسط تقييم</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>يوسف</td>
                                <td>الدعم التقني</td>
                                <td>11</td>
                                <td>4.8</td>
                                <td><button class="btn btn-sm btn-outline-primary">تحرير</button></td>
                            </tr>
                            <tr>
                                <td>أمنية</td>
                                <td>المبيعات</td>
                                <td>6</td>
                                <td>4.6</td>
                                <td><button class="btn btn-sm btn-outline-primary">تحرير</button></td>
                            </tr>
                            <tr>
                                <td>سيلينا</td>
                                <td>الفواتير</td>
                                <td>5</td>
                                <td>4.9</td>
                                <td><button class="btn btn-sm btn-outline-primary">تحرير</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section id="ai" class="mt-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">إعدادات Gemini</h5>
                </div>
                <div class="card-body">
                    <form class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">API Key</label>
                            <input type="text" class="form-control" value="<?= GEMINI_API_KEY ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">الموديل</label>
                            <input type="text" class="form-control" value="<?= GEMINI_MODEL ?>" readonly>
                        </div>
                        <div class="col-12">
                            <label class="form-label">System Prompt</label>
                            <textarea class="form-control" rows="3">أنت مساعد ودود لشركة سحابة سيتي...</textarea>
                        </div>
                        <div class="col-12">
                            <button type="button" class="btn btn-primary">حفظ الإعدادات</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
