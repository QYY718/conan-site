<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database of Detective Conan</title>

    <!-- Google 字体 -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@300;400;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- 页面全局样式（已加入砖墙背景） -->
    <style>
        body {
            font-family: 'Noto Sans SC', sans-serif;
            background: url('/images/background/brick-wall.webp') center/cover fixed no-repeat;
            background-attachment: fixed;
            color: #e6e6e6;
        }

        .main-container {
            min-height: 90vh;
            background: rgba(0, 0, 0, 0.55);        /* 半透明遮罩防止砖墙影响可读性 */
            backdrop-filter: blur(3px);            /* 背景模糊，更高级 */
            border-radius: 12px;
            padding: 20px;
        }

        .card-custom {
            background: rgba(20, 20, 20, 0.85) !important;
            border: 1px solid #333;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.6);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.8);
        }

        .section-title {
            border-left: 4px solid #e50914;
            padding-left: 12px;
            margin-bottom: 20px;
            font-size: 28px;
            font-weight: 600;
        }

        .btn-main {
            background: #e50914;
            border: none;
            color: white;
            transition: 0.2s;
        }

        .btn-main:hover {
            background: #b20710;
            color: white;
        }

        /* 导航栏 */
        .navbar {
            background: rgba(0,0,0,0.85) !important;
            backdrop-filter: blur(4px);
            border-bottom: 1px solid #222;
        }

        .navbar-brand {
            color: #e50914 !important;
            font-size: 1.4rem;
            font-weight: 700;
        }
        
    </style>
</head>

<body>

@include('layouts.navigation')

<div class="container main-container mt-4">
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif


    @if (session('status'))
        <div class="alert alert-success text-center">
            {{ session('status') }}
        </div>
    @endif

    @yield('content')
</div>

<footer class="text-center py-3 text-secondary">
    © {{ date('Y') }} Database of Detective Conan
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS 动画库 -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();
</script>

</body>
</html>
