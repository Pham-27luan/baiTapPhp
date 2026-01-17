<?php
$keyword = '';
$message = '';

if (isset($_GET['keyword'])) {
    $keyword = trim($_GET['keyword']);
    $keywordSafe = htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8');
    $message = 'Bạn đang tìm kiếm từ khóa: ' . $keywordSafe;
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search - GET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Source Sans 3", sans-serif;
            background: linear-gradient(120deg, #fdfbfb 0%, #ebedee 100%);
        }
        .search-card {
            border-radius: 16px;
        }
        .search-icon {
            width: 18px;
            height: 18px;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <h1 class="fw-semibold">Tìm kiếm nhanh</h1>
                    <p class="text-muted mb-0">Nhập từ khóa để bắt đầu tìm kiếm.</p>
                </div>

                <div class="card shadow-sm border-0 search-card">
                    <div class="card-body p-4">
                        <form method="get" action="">
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-white">
                                    <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor">
                                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85zm-5.242.656a5 5 0 1 1 0-10 5 5 0 0 1 0 10z"/>
                                    </svg>
                                </span>
                                <input type="text" class="form-control" name="keyword" placeholder="Ví dụ: PHP, Laravel..." value="<?php echo htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="submit" class="btn btn-dark">Tìm kiếm</button>
                            </div>
                        </form>

                        <?php if ($message !== ''): ?>
                            <div class="alert alert-success mt-4 mb-0"><?php echo $message; ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
