<?php 
require_once 'config.php';

if(isset($_POST['btnSubmit'])) {
    // Get manufacturer data
    $mfg = $db->real_escape_string($_POST['txtmfg']);
    $contact = $db->real_escape_string($_POST['txtcontact']);
    
    // Start transaction
    $db->begin_transaction();
    
    try {
        // Add manufacturer using stored procedure
        $db->query("CALL add_manufacturer('$mfg', '$contact')");
        
        // Get the inserted manufacturer ID
        $result = $db->query("SELECT LAST_INSERT_ID() as mfg_id");
        $row = $result->fetch_assoc();
        $mfg_id = $row['mfg_id'];
        
        // Debugging: Check if we got a valid manufacturer ID
        if(empty($mfg_id)) {
            throw new Exception("Failed to get manufacturer ID");
        }
        
        // Add products
        if(isset($_POST['products']) && is_array($_POST['products'])) {
            foreach($_POST['products'] as $product) {
                if(!empty($product['name']) && !empty($product['price'])) {
                    $name = $db->real_escape_string($product['name']);
                    $price = $db->real_escape_string($product['price']);
                    
                    // Debugging: Output the values being inserted
                    error_log("Inserting product: $name, $price, $mfg_id");
                    
                    $db->query("INSERT INTO product (name, price, manufacturer_id) 
                               VALUES ('$name', '$price', '$mfg_id')");
                    
                    // Check for errors
                    if($db->error) {
                        throw new Exception("Product insert error: " . $db->error);
                    }
                }
            }
        }
        
        // Commit transaction
        $db->commit();
        header("Location: view_products.php?success=1");
        exit();
    } catch (Exception $e) {
        // Rollback transaction if there's an error
        $db->rollback();
        die("Error: " . $e->getMessage());
    }
}
?>