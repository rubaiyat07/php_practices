<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Product List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2 {
            color: #333;
        }
        .product-list {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .product-list th, .product-list td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .product-list th {
            background-color: #f2f2f2;
        }
        .product-list tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .success {
            color: green;
            margin: 10px 0;
            padding: 10px;
            background-color: #e8f5e9;
            border: 1px solid #c8e6c9;
        }
        .nav-links {
            margin: 20px 0;
        }
        .nav-links a {
            margin-right: 15px;
            text-decoration: none;
            color: #0066cc;
            padding: 5px 10px;
            border: 1px solid #0066cc;
            border-radius: 4px;
        }
        .nav-links a:hover {
            background-color: #0066cc;
            color: white;
        }
        .no-manufacturer {
            color: #999;
            font-style: italic;
        }
        .actions a {
            margin-right: 5px;
            text-decoration: none;
            color: #2196F3;
        }
        .actions a.delete {
            color: #f44336;
        }
    </style>
</head>
<body>
    <div class="nav-links">
        <a href="add_manufacturer.php">Add Manufacturer</a>
        <a href="delete_manufacturer.php">Delete Manufacturer</a>
    </div>
    
    <?php
    if(isset($_GET['success'])) {
        echo '<div class="success">Manufacturer and products added successfully!</div>';
    }
    ?>
    
    <h2>Product List</h2>
    <table class="product-list">
        <thead>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Manufacturer</th>
                <th>Contact</th>
                <th class="actions">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $db->query("
                SELECT p.id, p.name, p.price, m.id as mfg_id, m.name as mfg_name, m.contact as mfg_contact
                FROM product p
                LEFT JOIN manufacturer m ON p.manufacturer_id = m.id
                ORDER BY p.id
            ");
            
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>{$row['id']}</td>";
                    echo "<td>{$row['name']}</td>";
                    echo "<td>{$row['price']}</td>";
                    echo "<td>";
                    echo !empty($row['mfg_name']) ? "{$row['mfg_name']} (ID: {$row['mfg_id']})" : '<span class="no-manufacturer">None</span>';
                    echo "</td>";
                    echo "<td>";
                    echo !empty($row['mfg_contact']) ? $row['mfg_contact'] : '<span class="no-manufacturer">None</span>';
                    echo "</td>";
                    echo "<td class=\"actions\">
                            <a href='delete_manufacturer.php'>Delete</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No products found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>