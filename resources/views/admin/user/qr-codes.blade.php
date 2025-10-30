<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>User QR Codes</title>
    <style>
        @page {
            margin: 50px 25px;
        }
        body {
            font-family: 'Arial', sans-serif;
            padding: 20px;
            background-color: #ffffff;
        }
        .page-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
        }
        .page-title {
            font-size: 24px;
            color: #2563eb;
            margin: 0;
            font-weight: bold;
        }
        .page-subtitle {
            font-size: 14px;
            color: #64748b;
            margin: 5px 0 0 0;
        }
        .container {
            width: 100%;
        }
        .qr-card {
            width: 45%;
            float: left;
            margin: 10px;
            padding: 15px;
            border: 1px solid #e2e8f0;
            text-align: center;
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .qr-code {
            width: 200px;
            height: 200px;
            margin: 0 auto 15px auto;
            padding: 10px;
            background-color: #ffffff;
        }
        .qr-image {
            width: 200px;
            height: 200px;
        }
        .user-info {
            padding: 10px;
            border-top: 1px solid #e2e8f0;
            margin-top: 10px;
        }
        .user-name {
            font-size: 16px;
            font-weight: bold;
            color: #1e293b;
            margin: 0 0 5px 0;
        }
        .user-email {
            font-size: 14px;
            color: #64748b;
            margin: 0;
        }
        .clearfix {
            clear: both;
        }
        .page-break {
            page-break-after: always;
        }
        .watermark {
            position: fixed;
            bottom: 10px;
            right: 10px;
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="page-header">
        <h1 class="page-title">QR Code Akses Perpustakaan</h1>
        <p class="page-subtitle">Scan QR Code untuk login ke sistem</p>
    </div>

    <div class="container">
        <div class="grid">
            @foreach($users as $user)
                <div class="qr-card">
                    <div class="qr-code">
                        <img src="{{ storage_path('app/public/' . $user->qr_path) }}" class="qr-image" alt="QR Code">
                    </div>
                    <div class="user-info">
                        <p class="user-name">{{ $user->name }}</p>
                        <p class="user-email">{{ $user->email }}</p>
                    </div>
                </div>
                @if($loop->iteration % 2 == 0)
                    <div class="clearfix"></div>
                @endif
                @if($loop->iteration % 4 == 0 && !$loop->last)
                    <div class="page-break"></div>
                @endif
            @endforeach
        </div>
    </div>
    
    <div class="watermark">
        Generated on {{ date('Y-m-d H:i:s') }}
    </div>
</body>
</html>