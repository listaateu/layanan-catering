<head>
    <meta charset="utf-8">
    <title>Layanan Catering</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    {{-- Favicon (memakai favicon yang sama dengan admin/dapur) --}}
    <link href="{{asset('admin/spark/assets/images/favicon.ico')}}" rel="icon">

    {{-- Google Web Fonts bawaan template Foody + Poppins (untuk tulisan banner) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Lora:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700;800&display=swap" rel="stylesheet">

    {{-- Icon font bawaan template --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    {{-- CSS bawaan template Foody, asset() = alamat file di folder public --}}
    <link href="{{asset('foody/lib/animate/animate.min.css')}}" rel="stylesheet">
    <link href="{{asset('foody/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">
    <link href="{{asset('foody/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('foody/css/style.css')}}" rel="stylesheet">

    {{-- sedikit tambahan: daftar isi paket diberi titik, tombol logout dibuat seperti link menu, lencana status pesanan, menu atas putih --}}
    <style>
        .isi-paket { padding-left: 20px; margin-bottom: 15px; }
        .isi-paket li { list-style: disc; display: list-item; }
        .logout-btn { background: transparent; border: 0; cursor: pointer; }
        /* warna lencana status: pending = kuning, success = hijau, failed = merah (sama dengan nama dari status_badge di model) */
        .status-pending { background: #ffc107; color: #212529; }
        .status-success { background: #28a745; color: #fff; }
        .status-failed { background: #dc3545; color: #fff; }
        /* menu atas selalu putih dan menempel di paling atas (tidak bergeser saat di-scroll) */
        .fixed-top { background: #fff; top: 0 !important; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08); }
        /* jarak judul halaman dari atas, menyesuaikan tinggi menu atas */
        .page-header { padding-top: 9rem; }
    </style>
</head>
