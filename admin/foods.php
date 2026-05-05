<?php
// =============================================
// FILE: admin/foods.php
// PURPOSE: Manage food items and categories
// =============================================

session_start();

// SECURITY: Only admin can access
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') header('Location: login.php');

include '../includes/db.php';

// =============================================
// CATEGORY MANAGEMENT
// =============================================

// Add new category
if(isset($_POST['add_category'])) {
    $name = trim($_POST['category_name']);
    if(!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
    }
    header('Location: foods.php');
}

// Delete category
if(isset($_GET['delete_cat'])) {
    $id = intval($_GET['delete_cat']);
    $conn->query("DELETE FROM categories WHERE id = $id");
    header('Location: foods.php');
}

// Edit category
if(isset($_POST['edit_category'])) {
    $id = intval($_POST['cat_id']);
    $name = trim($_POST['cat_name']);
    $conn->query("UPDATE categories SET name = '$name' WHERE id = $id");
    header('Location: foods.php');
}

// =============================================
// ADD NEW FOOD WITH IMAGE UPLOAD
// =============================================
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_food'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $status = $_POST['status'];
    
    // Handle image upload
    $image_name = '';
    if(isset($_FILES['food_image']) && $_FILES['food_image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $filename = $_FILES['food_image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)) {
            $image_name = time() . '_' . preg_replace('/[^a-zA-Z0-9.-]/', '_', $filename);
            $upload_path = '../uploads/' . $image_name;
            move_uploaded_file($_FILES['food_image']['tmp_name'], $upload_path);
        }
    }
    
    $stmt = $conn->prepare("INSERT INTO foods (name, description, price, category, status, image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdsss", $name, $description, $price, $category, $status, $image_name);
    $stmt->execute();
    header('Location: foods.php');
}

// DELETE FOOD
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $img = $conn->query("SELECT image FROM foods WHERE id=$id")->fetch_assoc();
    if($img && $img['image'] && file_exists('../uploads/' . $img['image'])) {
        unlink('../uploads/' . $img['image']);
    }
    $conn->query("DELETE FROM foods WHERE id=" . $id);
    header('Location: foods.php');
}

// TOGGLE STATUS
if(isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $current = $conn->query("SELECT status FROM foods WHERE id=$id")->fetch_assoc();
    $new = ($current['status'] == 'available') ? 'sold_out' : 'available';
    $conn->query("UPDATE foods SET status='$new' WHERE id=$id");
    header('Location: foods.php');
}

// FETCH ALL FOODS
$foods = $conn->query("SELECT * FROM foods ORDER BY id DESC");

// FETCH ALL CATEGORIES
$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Foods - Chopstop Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #fff8f4;
        }
        
        .sidebar { 
            width: 280px; 
            background: #ffffff;
            color: #4a3b32; 
            position: fixed; 
            height: 100%; 
            padding: 32px 20px;
            box-shadow: 2px 0 20px rgba(135,41,0,0.05);
            border-right: 1px solid #f0ece8;
        }
        
        .sidebar h2 { 
            font-size: 28px; 
            font-weight: 800;
            margin-bottom: 48px;
            letter-spacing: -0.02em;
            background: linear-gradient(135deg, #872900 0%, #ff6b35 50%, #872900 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .sidebar a { 
            display: flex;
            align-items: center;
            gap: 12px;
            color: #4a3b32; 
            text-decoration: none; 
            padding: 12px 16px; 
            margin: 6px 0; 
            border-radius: 16px; 
            transition: all 0.2s ease;
            font-weight: 500;
        }
        
        .sidebar a .material-symbols-outlined {
            font-size: 24px;
            color: #8d7168;
        }
        
        .sidebar a:hover, .sidebar a.active { 
            background: #fcf2e9;
            color: #872900;
        }
        
        .main { 
            margin-left: 280px; 
            padding: 32px 40px;
        }
        
        .page-header {
            margin-bottom: 32px;
        }
        
        .page-header h1 {
            font-size: 32px;
            font-weight: 800;
            background: linear-gradient(135deg, #872900 0%, #ff6b35 50%, #872900 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.02em;
        }
        
        .header-accent {
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #872900, #ff6b35);
            border-radius: 4px;
            margin: 12px 0 20px 0;
        }
        
        /* Two column layout for forms */
        .two-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 32px;
            margin-bottom: 32px;
        }
        
        .add-card, .category-card {
            background: linear-gradient(135deg, #fcf9f7 0%, #fff8f4 100%);
            border-radius: 28px;
            padding: 28px;
            border: 1px solid #f0ece8;
            box-shadow: 0 8px 20px rgba(0,0,0,0.04);
        }
        
        .add-card h2, .category-card h2 {
            font-size: 1.3rem;
            font-weight: 800;
            margin-bottom: 20px;
            color: #1f1b16;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 16px;
        }
        
        input, textarea, select {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e1bfb5;
            border-radius: 20px;
            font-size: 14px;
            font-family: inherit;
            background: white;
            transition: all 0.2s ease;
        }
        
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #872900;
            box-shadow: 0 0 0 3px rgba(135,41,0,0.1);
            transform: translateY(-1px);
        }
        
        textarea {
            resize: vertical;
            margin-top: 16px;
        }
        
        .btn {
            background: #872900;
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 40px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn:hover {
            background: #ff6b35;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(255,107,53,0.3);
        }
        
        /* Category list styling */
        .category-list {
            margin-top: 20px;
        }
        
        .category-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
            background: white;
            border-radius: 16px;
            margin-bottom: 8px;
            border: 1px solid #f0ece8;
        }
        
        .category-name {
            font-weight: 600;
            color: #1f1b16;
        }
        
        .category-actions {
            display: flex;
            gap: 8px;
        }
        
        .edit-cat-btn, .delete-cat-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 8px;
            font-size: 12px;
        }
        
        .edit-cat-btn {
            color: #872900;
        }
        
        .delete-cat-btn {
            color: #ba1a1a;
        }
        
        .edit-form {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        
        .edit-form input {
            flex: 1;
            padding: 8px 12px;
            margin: 0;
        }
        
        /* Food Grid */
        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
            margin-top: 32px;
        }
        
        .food-card {
            background: white;
            border-radius: 24px;
            padding: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.04);
            border: 1px solid #f0ece8;
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }
        
        .food-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 35px -12px rgba(135,41,0,0.15);
        }
        
        .food-card-image {
            width: 100%;
            height: 140px;
            object-fit: cover;
            border-radius: 16px;
            margin-bottom: 12px;
            background: #f0e6dd;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .food-card h3 {
            font-size: 1.2rem;
            font-weight: 800;
            margin-bottom: 8px;
            color: #1f1b16;
        }
        
        .food-card .price {
            font-size: 1.2rem;
            font-weight: 800;
            color: #872900;
            margin-bottom: 8px;
        }
        
        .food-card .category {
            display: inline-block;
            background: #fcf2e9;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            color: #872900;
            margin-bottom: 8px;
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }
        
        .status-available { background: #d1fae5; color: #065f46; }
        .status-sold_out { background: #fee2e2; color: #b91c1c; }
        
        .card-actions {
            display: flex;
            gap: 12px;
            margin-top: 16px;
        }
        
        .btn-outline {
            background: transparent;
            border: 1.5px solid #872900;
            color: #872900;
            padding: 8px 16px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-outline:hover {
            background: #872900;
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-delete {
            border-color: #ba1a1a;
            color: #ba1a1a;
        }
        
        .btn-delete:hover {
            background: #ba1a1a;
            color: white;
        }
        
        @media (max-width: 900px) {
            .sidebar { width: 80px; padding: 32px 12px; }
            .sidebar h2 { display: none; }
            .sidebar a span:not(.material-symbols-outlined) { display: none; }
            .sidebar a { justify-content: center; padding: 14px; }
            .main { margin-left: 80px; padding: 24px; }
            .two-columns { grid-template-columns: 1fr; }
            .food-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Chopstop</h2>
        <a href="dashboard.php">
            <span class="material-symbols-outlined">dashboard</span>
            <span>Dashboard</span>
        </a>
        <a href="foods.php" class="active">
            <span class="material-symbols-outlined">restaurant_menu</span>
            <span>Manage Foods</span>
        </a>
        <a href="orders.php">
            <span class="material-symbols-outlined">receipt</span>
            <span>Manage Orders</span>
        </a>
        <a href="logout.php">
            <span class="material-symbols-outlined">logout</span>
            <span>Logout</span>
        </a>
    </div>
    
    <div class="main">
        <div class="page-header">
            <h1>Food Management</h1>
            <div class="header-accent"></div>
        </div>
        
        <!-- ============================================= -->
        <!-- TWO COLUMN LAYOUT: Add Food + Category Management -->
        <!-- ============================================= -->
        <div class="two-columns">
            
            <!-- LEFT: Add New Food Form -->
            <div class="add-card">
                <h2>
                    <span class="material-symbols-outlined">add_circle</span>
                    Add New Dish
                </h2>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-grid">
                        <input type="text" name="name" placeholder="Dish Name" required>
                        <input type="number" step="0.01" name="price" placeholder="Price (₦)" required>
                        <select name="category">
                            <option value="">Select Category</option>
                            <?php 
                            $catResult = $conn->query("SELECT * FROM categories ORDER BY name ASC");
                            while($cat = $catResult->fetch_assoc()): 
                            ?>
                            <option value="<?php echo htmlspecialchars($cat['name']); ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                        <select name="status">
                            <option value="available">Available</option>
                            <option value="sold_out">Sold Out</option>
                        </select>
                    </div>
                    <textarea name="description" placeholder="Description" rows="3"></textarea>
                    
                    <!-- Image Upload -->
                    <div style="margin-top: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 8px; color: #59413a;">FOOD IMAGE</label>
                        <input type="file" name="food_image" accept="image/jpeg,image/png,image/webp,image/gif" style="padding: 10px;">
                        <p style="font-size: 11px; color: #8d7168; margin-top: 4px;">Accepted: JPG, PNG, WebP, GIF</p>
                    </div>
                    
                    <button type="submit" name="add_food" class="btn">
                        <span class="material-symbols-outlined">add</span>
                        Add to Menu
                    </button>
                </form>
            </div>
            
            <!-- RIGHT: Category Management -->
            <div class="category-card">
                <h2>
                    <span class="material-symbols-outlined">category</span>
                    Manage Categories
                </h2>
                
                <!-- Add New Category Form -->
                <form method="POST" style="display: flex; gap: 12px; margin-bottom: 24px;">
                    <input type="text" name="category_name" placeholder="New category name (e.g., Pizza, Breakfast)" style="flex: 1;" required>
                    <button type="submit" name="add_category" class="btn" style="margin-top: 0; padding: 14px 24px;">Add</button>
                </form>
                
                <!-- List of Existing Categories -->
                <div class="category-list">
                    <?php 
                    $allCategories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
                    while($cat = $allCategories->fetch_assoc()): 
                    ?>
                    <div class="category-item">
                        <span class="category-name"><?php echo htmlspecialchars($cat['name']); ?></span>
                        <div class="category-actions">
                            <button class="edit-cat-btn" onclick="showEditForm(<?php echo $cat['id']; ?>, '<?php echo htmlspecialchars($cat['name']); ?>')">
                                <span class="material-symbols-outlined" style="font-size: 18px;">edit</span>
                            </button>
                            <a href="foods.php?delete_cat=<?php echo $cat['id']; ?>" class="delete-cat-btn" onclick="return confirm('Delete this category? All foods with this category will remain but show as uncategorized.')">
                                <span class="material-symbols-outlined" style="font-size: 18px;">delete</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Hidden Edit Form -->
                    <div id="edit-form-<?php echo $cat['id']; ?>" style="display: none; margin-bottom: 12px;">
                        <form method="POST" class="edit-form">
                            <input type="hidden" name="cat_id" value="<?php echo $cat['id']; ?>">
                            <input type="text" name="cat_name" value="<?php echo htmlspecialchars($cat['name']); ?>" required>
                            <button type="submit" name="edit_category" class="btn-outline" style="padding: 8px 16px;">Save</button>
                            <button type="button" class="btn-outline" style="border-color: #999; color: #666;" onclick="hideEditForm(<?php echo $cat['id']; ?>)">Cancel</button>
                        </form>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
        
        <!-- ============================================= -->
        <!-- FOOD ITEMS GRID -->
        <!-- ============================================= -->
        <h2 style="margin: 32px 0 20px 0; font-size: 1.3rem; font-weight: 800;">All Food Items</h2>
        <div class="food-grid">
            <?php while($food = $foods->fetch_assoc()): 
                $imagePath = '../uploads/' . $food['image'];
                $hasImage = !empty($food['image']) && file_exists($imagePath);
            ?>
            <div class="food-card">
                <?php if($hasImage): ?>
                    <img src="<?php echo $imagePath; ?>" class="food-card-image" alt="<?php echo htmlspecialchars($food['name']); ?>">
                <?php else: ?>
                    <div class="food-card-image" style="background: linear-gradient(135deg, #f0e6dd, #e1bfb5);">
                        <span class="material-symbols-outlined" style="font-size: 48px; color: #872900;">restaurant</span>
                    </div>
                <?php endif; ?>
                
                <h3><?php echo htmlspecialchars($food['name']); ?></h3>
                <div class="category"><?php echo htmlspecialchars($food['category'] ?? 'Uncategorized'); ?></div>
                <div class="price">₦<?php echo number_format($food['price']); ?></div>
                <div class="description"><?php echo substr(htmlspecialchars($food['description']), 0, 80); ?>...</div>
                
                <div style="margin: 10px 0;">
                    <span class="status-badge status-<?php echo $food['status']; ?>">
                        <span class="material-symbols-outlined"><?php echo $food['status'] == 'available' ? 'check_circle' : 'cancel'; ?></span>
                        <?php echo $food['status'] == 'available' ? 'Available' : 'Sold Out'; ?>
                    </span>
                </div>
                
                <div class="card-actions">
                    <a href="foods.php?toggle=<?php echo $food['id']; ?>" class="btn-outline">
                        <span class="material-symbols-outlined">sync</span>
                        Toggle
                    </a>
                    <a href="foods.php?delete=<?php echo $food['id']; ?>" class="btn-outline btn-delete" onclick="return confirm('Delete this item?')">
                        <span class="material-symbols-outlined">delete</span>
                        Delete
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<script>
function showEditForm(id, name) {
    document.getElementById('edit-form-' + id).style.display = 'block';
}

function hideEditForm(id) {
    document.getElementById('edit-form-' + id).style.display = 'none';
}
</script>

</body>
</html>