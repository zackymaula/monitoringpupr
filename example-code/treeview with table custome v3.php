<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beautiful TreeView with Icons and Bootstrap</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        ul {
            list-style-type: none;
            padding-left: 20px;
        }

        li {
            cursor: pointer;
            position: relative;
            padding-left: 25px;
        }

        .table-container {
            display: none;
            margin-top: 10px;
        }

        .category-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 0;
            display: inline-flex;
            align-items: center;
        }

        .category-title i {
            margin-right: 10px;
            color: #17a2b8;
        }

        .category-card {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .category-card:hover {
            transform: scale(1.02);
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h1 class="mb-4 text-center text-success"><i class="fas fa-sitemap"></i> Enhanced TreeView with Icons</h1>
        <?php
        // Sample data for the TreeView with nested subtree
        $treeData = [
            "Products" => [
                "Table" => [
                    ["Name" => "Laptop", "Price" => "$1000", "Stock" => 20],
                    ["Name" => "Smartphone", "Price" => "$800", "Stock" => 50]
                ],
                "Subcategories" => [
                    "Electronics" => [
                        "Table" => [
                            ["Name" => "Camera", "Price" => "$300", "Stock" => 15]
                        ],
                        "Subcategories" => []
                    ]
                ]
            ],
            "Services" => [
                "Table" => [
                    ["Name" => "Consulting", "Price" => "$200/hour", "Stock" => "N/A"]
                ],
                "Subcategories" => [
                    "Support" => [
                        "Table" => [
                            ["Name" => "Technical Support", "Price" => "$100/hour", "Stock" => "N/A"]
                        ],
                        "Subcategories" => [
                            "Premium Support" => [
                                "Table" => [
                                    ["Name" => "24/7 Assistance", "Price" => "$500/month", "Stock" => "Unlimited"]
                                ],
                                "Subcategories" => []
                            ]
                        ]
                    ]
                ]
            ]
        ];

        // Recursive function to generate tree structure
        function generateTree($data)
        {
            $html = '<ul>';
            foreach ($data as $key => $value) {
                $html .= '<li class="toggle category-card">';
                $html .= '<div class="category-title"><i class="fas fa-folder"></i>' . htmlspecialchars($key) . '</div>';
                if (!empty($value["Table"])) {
                    $html .= '<div class="table-container">';
                    $html .= '<table class="table table-bordered table-striped table-hover">';
                    //$html .= '<thead class="table-success"><tr><th>Name</th><th>Price</th><th>Stock</th></tr></thead><tbody>';
                    foreach ($value["Table"] as $item) {
                        $html .= '<tr>';
                        $html .= '<td>' . htmlspecialchars($item["Name"]) . '</td>';
                        $html .= '<td>' . htmlspecialchars($item["Price"]) . '</td>';
                        $html .= '<td>' . htmlspecialchars($item["Stock"]) . '</td>';
                        $html .= '</tr>';
                    }
                    $html .= '</tbody></table>';
                    $html .= '</div>';
                }
                if (!empty($value["Subcategories"])) {
                    $html .= generateTree($value["Subcategories"]);
                }
                $html .= '</li>';
            }
            $html .= '</ul>';
            return $html;
        }

        echo generateTree($treeData);
        ?>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.toggle').forEach(item => {
                item.addEventListener('click', (e) => {
                    e.stopPropagation();
                    item.classList.toggle('expanded');
                    let table = item.querySelector('.table-container');
                    let subTree = item.querySelector('ul');
                    if (table) {
                        table.style.display = table.style.display === 'none' ? 'block' : 'none';
                    }
                    if (subTree) {
                        subTree.style.display = subTree.style.display === 'none' ? 'block' : 'none';
                    }
                });

                // Initially hide tables and subtrees
                let table = item.querySelector('.table-container');
                let subTree = item.querySelector('ul');
                if (table) {
                    table.style.display = 'none';
                }
                if (subTree) {
                    subTree.style.display = 'none';
                }
            });
        });
    </script>
</body>

</html>