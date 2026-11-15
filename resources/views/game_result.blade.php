<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>結算畫面 - 職訓局求職大冒險</title>
    <!-- 引入 Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

    <div class="card shadow-lg p-5 text-center" style="max-width: 600px; width: 100%;">
        <span class="badge bg-secondary mb-2 mx-auto">冒險者編號：{{ $record->code }}</span>
        <h1 class="fw-bold text-danger mb-3">{{ $ending->title ?? '遊戲結算' }}</h1>
        <p class="fs-5 text-muted mb-4">{{ $ending->description ?? '你的職訓局冒險畫下了句點。' }}</p>
        
        <div class="row justify-content-center mb-4">
            <div class="col-md-10">
                <ul class="list-group text-start shadow-sm">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>身分背景</span> <strong>{{ $record->background_class }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>最終存活週數</span> <strong>第 {{ $record->final_week }} 週</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>最終程式力</span> <strong>{{ $record->final_code_power }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>最終理智值</span> <strong>{{ $record->final_san_value }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>最終肝指數</span> <strong>{{ $record->final_liver_health }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>累積請假時數</span> <strong>{{ $record->attendance_hours }} 小時</strong>
                    </li>
                </ul>
            </div>
        </div>

        <div>
            <a href="/" class="btn btn-primary btn-lg px-5">返回首頁重新挑戰</a>
        </div>
    </div>

</body>
</html>