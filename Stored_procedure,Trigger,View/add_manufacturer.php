<?php require_once 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Insert Manufacturer Data</title>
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
        input[type="text"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .product-fields {
            margin-top: 15px;
            padding: 10px;
            background-color: #f9f9f9;
            border-radius: 4px;
            position: relative;
        }
        .remove-product {
            background-color: #f44336;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Add Manufacturer with Products</h2>
        <form action="process_manufacturer.php" method="post">
            <div class="form-group">
                <label for="txtmfg">Manufacturer Name</label>
                <input type="text" id="txtmfg" name="txtmfg" required>
            </div>
            
            <div class="form-group">
                <label for="txtcontact">Contact</label>
                <input type="text" id="txtcontact" name="txtcontact" required>
            </div>
            
            <div class="form-group">
                <label>Products</label>
                <div id="product-container">
                    <div class="product-fields">
                        <label>Product Name</label>
                        <input type="text" name="products[0][name]" required>
                        
                        <label>Price</label>
                        <input type="text" name="products[0][price]" required>
                    </div>
                </div>
                <button type="button" id="add-product">Add Another Product</button>
            </div>
            
            <div class="form-group">
                <button type="submit" name="btnSubmit">Save Manufacturer and Products</button>
            </div>
        </form>
    </div>

    <script>
        let productCount = 1;
        document.getElementById('add-product').addEventListener('click', function() {
            const container = document.getElementById('product-container');
            const newProduct = document.createElement('div');
            newProduct.className = 'product-fields';
            newProduct.innerHTML = `
                <label>Product Name</label>
                <input type="text" name="products[${productCount}][name]" required>
                
                <label>Price</label>
                <input type="text" name="products[${productCount}][price]" required>
                
                <button type="button" class="remove-product">Remove Product</button>
            `;
            container.appendChild(newProduct);
            productCount++;
            
            // Add event listener to new remove button
            newProduct.querySelector('.remove-product').addEventListener('click', function() {
                container.removeChild(newProduct);
            });
        });
    </script>
</body>
</html>