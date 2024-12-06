<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TreeView with Nested Subtree and Custom Data Table</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        ul {
            list-style-type: none;
            padding-left: 20px;
        }

        li {
            cursor: pointer;
        }

        .toggle:before {
            content: "\25B6";
            /* Triangle right */
            display: inline-block;
            margin-right: 5px;
        }

        .toggle.expanded:before {
            content: "\25BC";
            /* Triangle down */
        }

        .table-container {
            display: none;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h1 class="mb-4">TreeView with Nested Subtree and Custom Data Table</h1>
        <?php
        // Sample data for the TreeView with nested subtree
        $treeData = [
            "Category A" => [
                "Table" => [
                    ["Name" => "Item A1", "Price" => "$10", "Stock" => 50],
                    ["Name" => "Item A2", "Price" => "$15", "Stock" => 30]
                ],
                "Subcategories" => [
                    "Subcategory A1" => [
                        "Table" => [
                            ["Name" => "Subitem A1.1", "Price" => "$5", "Stock" => 100],
                        ],
                        "Subcategories" => []
                    ],
                    "Subcategory A2" => [
                        "Table" => [
                            ["Name" => "Subitem A1.1", "Price" => "$5", "Stock" => 100],
                        ],
                        "Subcategories" => [
                            "Subcategory A2.1" => [
                                "Table" => [
                                    ["Name" => "Subitem A1.1", "Price" => "$5", "Stock" => 100],
                                ],
                                "Subcategories" => []
                            ]
                        ]
                    ]
                ]
            ],
            "Category B" => [
                "Table" => [
                    ["Name" => "Item B1", "Price" => "$20", "Stock" => 20]
                ],
                "Subcategories" => [
                    "Subcategory B1" => [
                        "Table" => [
                            ["Name" => "Subitem B1.1", "Price" => "$8", "Stock" => 40]
                        ],
                        "Subcategories" => [
                            "Sub-subcategory B1.1" => [
                                "Table" => [
                                    ["Name" => "Sub-subitem B1.1.1", "Price" => "$3", "Stock" => 200]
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
                $html .= '<li class="toggle">' . htmlspecialchars($key);
                if (!empty($value["Table"])) {
                    $html .= '<div class="table-container">';
                    $html .= '<table class="table table-bordered table-striped">';
                    $html .= '<thead><tr><th>Name</th><th>Price</th><th>Stock</th></tr></thead><tbody>';
                    foreach ($value["Table"] as $item) {
                        $html .= '<tr>';
                        $html .= '<td><b>'
                            . htmlspecialchars($item["Name"])
                            . '</b>
                                    <br>'
                            . htmlspecialchars($item["Name"])
                            . 'test</td>';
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