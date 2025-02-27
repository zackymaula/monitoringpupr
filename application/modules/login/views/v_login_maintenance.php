<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dropdown Tahun Anggaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js"></script>
    <style>
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border-radius: 5px;
        }

        .dropdown-item.active,
        .dropdown-item:hover {
            background-color: #3b82f6;
            color: white;
        }

        .icon-container {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 5px;
            background: #e0e7ff;
        }

        .selected {
            background-color: #e0e7ff;
            padding: 10px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <label for="tahunDropdown" class="form-label">Tahun</label>
        <div class="dropdown">
            <div class="selected" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="d-flex align-items-center">
                    <div class="icon-container">
                        <i class="fa-regular fa-calendar"></i>
                    </div>
                    <span class="ms-2">Tahun Anggaran 2024</span>
                </div>
                <i class="fa-solid fa-chevron-down"></i>
            </div>
            <ul class="dropdown-menu w-100 p-2">
                <li>
                    <a class="dropdown-item" href="#">
                        <div class="icon-container" style="background: #22c55e; color: white;">
                            <i class="fa-regular fa-calendar"></i>
                        </div>
                        Tahun Anggaran Tahun 2025
                    </a>
                </li>
                <li>
                    <a class="dropdown-item active" href="#">
                        <div class="icon-container">
                            <i class="fa-regular fa-calendar"></i>
                        </div>
                        Tahun Anggaran Tahun 2024
                    </a>
                </li>
            </ul>
        </div>
    </div>
</body>

</html>