<?php require_once 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Manufacturer</title>
    <style>
        .form-container {
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        select, input[type="text"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        button {
            background-color: #f44336;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #d32f2f;
        }
        .success {
            color: green;
            margin: 10px 0;
            padding: 10px;
            background-color: #e8f5e9;
            border: 1px solid #c8e6c9;
        }
        .manufacturer-list {
            margin-top: 20px;
        }
        .manufacturer-list th, .manufacturer-list td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Delete Manufacturer</h2>
        
        <?php
        if(isset($_POST['btnSubmit'])) {
            $mfg_id = $db->real_escape_string($_POST['mfgId']);
            
            // Start transaction
            $db->begin_transaction();
            
            try {
                // Delete manufacturer (products will be deleted automatically due to ON DELETE CASCADE)
                $db->query("DELETE FROM manufacturer WHERE id = '$mfg_id'");
                
                // Commit transaction
                $db->commit();
                echo '<div class="success">Manufacturer and associated products deleted successfully!</div>';
            } catch (Exception $e) {
                // Rollback transaction if there's an error
                $db->rollback();
                die("Error: " . $e->getMessage());
            }
        }
        ?>
        
        <form action="#" method="post">
            <div class="form-group">
                <label for="mfgId">Manufacturer</label>
                <select id="mfgId" name="mfgId" required>
                    <option value="">Select Manufacturer</option>
                    <?php
                    $result = $db->query("SELECT id, name FROM manufacturer ORDER BY name");
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value=\"{$row['id']}\">{$row['name']} (ID: {$row['id']})</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <button type="submit" name="btnSubmit" onclick="return confirm('Are you sure you want to delete this manufacturer and all its products?')">Delete Manufacturer</button>
            </div>
        </form>
        
        <div class="manufacturer-list">
            <h3>Manufacturers List</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Contact</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $db->query("SELECT id, name, contact FROM manufacturer ORDER BY id");
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>{$row['id']}</td>";
                            echo "<td>{$row['name']}</td>";
                            echo "<td>{$row['contact']}</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3'>No manufacturers found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>