<!-- <!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Dropdown</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .dropdown {
            position: relative;
            display: inline-block;
            width: 250px;
        }

        .dropdown-button {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            background: white;
            cursor: pointer;
            text-align: left;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            width: 100%;
            border: 1px solid #ccc;
            background: white;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .dropdown-menu li {
            display: flex;
            align-items: center;
            padding: 10px;
            cursor: pointer;
        }

        .dropdown-menu li:hover {
            background: #f0f0f0;
        }

        .icon {
            width: 24px;
            height: 24px;
            margin-right: 10px;
        }

        .text-container {
            display: flex;
            flex-direction: column;
        }

        .title {
            font-weight: bold;
        }

        .description {
            font-size: 12px;
            color: gray;
        }
    </style>
</head>

<body>
    <div class="dropdown">
        <div class="dropdown-button" onclick="toggleDropdown()">Pilih Tahun Anggaran</div>
        <ul class="dropdown-menu" id="dropdownMenu">
            <li onclick="selectOption('Tahun Anggaran 2024')">
                <img src="<?= base_url('assets/img/') ?>icon-calender.png" class="icon" alt="icon1">
                <div class="text-container">
                    <span class="title">Tahun Anggaran 2024</span>
                    <span class="description">Tahun Anggaran</span>
                </div>
            </li>
            <li onclick="selectOption('Tahun Anggaran 2025')">
                <img src="<?= base_url('assets/img/') ?>icon-calender.png" class="icon" alt="icon2">
                <div class="text-container">
                    <span class="title">Tahun Anggaran 2025</span>
                    <span class="description">Tahun Anggaran</span>
                </div>
            </li>
            <li onclick="selectOption('Tahun Anggaran 2026')">
                <img src="<?= base_url('assets/img/') ?>icon-calender.png" class="icon" alt="icon3">
                <div class="text-container">
                    <span class="title">Tahun Anggaran 2026</span>
                    <span class="description">Tahun Anggaran</span>
                </div>
            </li>
        </ul>
    </div>
    <script>
        function toggleDropdown() {
            const menu = document.getElementById('dropdownMenu');
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        }

        function selectOption(option) {
            document.querySelector('.dropdown-button').innerText = option;
            document.getElementById('dropdownMenu').style.display = 'none';
        }
        document.addEventListener('click', function(event) {
            const dropdown = document.querySelector('.dropdown');
            if (!dropdown.contains(event.target)) {
                document.getElementById('dropdownMenu').style.display = 'none';
            }
        });
    </script>
</body>

</html> -->

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Dropdown</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .dropdown {
            position: relative;
            display: inline-block;
            width: 250px;
        }

        .dropdown-button {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            background: white;
            cursor: pointer;
            text-align: left;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            width: 100%;
            border: 1px solid #ccc;
            background: white;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .dropdown-menu li {
            display: flex;
            align-items: center;
            padding: 10px;
            cursor: pointer;
        }

        .dropdown-menu li:hover {
            background: #f0f0f0;
        }

        .icon {
            width: 40px;
            height: 40px;
            margin-right: 10px;
        }

        .text-container {
            display: flex;
            flex-direction: column;
        }

        .title {
            font-weight: bold;
        }

        .description {
            font-size: 12px;
            color: gray;
        }
    </style>
</head>

<body>
    <div class="dropdown">
        <div class="dropdown-button" onclick="toggleDropdown()">Pilih Opsi</div>
        <input type="hidden" id="dropdownValue" name="selected_option">
        <ul class="dropdown-menu" id="dropdownMenu">
            <li onclick="selectOption('Option 1', '1')">
                <img src="<?= base_url('assets/img/') ?>icon-calender.png" class="icon" alt="icon1">
                <div class="text-container">
                    <span class="title">Tahun Anggaran 2024</span>
                    <span class="description">Tahun Anggaran</span>
                </div>
            </li>
            <li onclick="selectOption('Option 2', '2')">
                <img src="<?= base_url('assets/img/') ?>icon-calender.png" class="icon" alt="icon2">
                <div class="text-container">
                    <span class="title">Tahun Anggaran 2025</span>
                    <span class="description">Tahun Anggaran</span>
                </div>
            </li>
            <li onclick="selectOption('Option 3', '3')">
                <img src="<?= base_url('assets/img/') ?>icon-calender.png" class="icon" alt="icon3">
                <div class="text-container">
                    <span class="title">Tahun Anggaran 2026</span>
                    <span class="description">Tahun Anggaran</span>
                </div>
            </li>
        </ul>
    </div>
    <script>
        function toggleDropdown() {
            const menu = document.getElementById('dropdownMenu');
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        }

        function selectOption(optionText, optionValue) {
            document.querySelector('.dropdown-button').innerText = optionText;
            document.getElementById('dropdownValue').value = optionValue;
            document.getElementById('dropdownMenu').style.display = 'none';
        }
        document.addEventListener('click', function(event) {
            const dropdown = document.querySelector('.dropdown');
            if (!dropdown.contains(event.target)) {
                document.getElementById('dropdownMenu').style.display = 'none';
            }
        });
    </script>
</body>

</html>