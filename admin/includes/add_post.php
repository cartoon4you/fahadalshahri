<?php
if (isset($_POST['create_post'])) {
    $post_title = trim($_POST['post_title']);
    $post_category_id = (int) $_POST['post_category'];
    $post_auther = trim($_POST['post_auther']);
    $post_status = trim($_POST['post_status']);
    $post_tags = trim($_POST['post_tags']);
    $post_content = trim($_POST['post_content']);
    $post_image = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $post_image = basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../images/" . $post_image);
    }

    if ($post_title != '' && $post_category_id > 0 && $post_auther != '') {
        $query = "INSERT INTO posts (post_category_id, post_title, post_auther, post_date, post_image, post_content, post_tags, post_status) VALUES (?, ?, ?, NOW(), ?, ?, ?, ?)";
        $stmt = mysqli_prepare($connection, $query);
        mysqli_stmt_bind_param($stmt, "issssss", $post_category_id, $post_title, $post_auther, $post_image, $post_content, $post_tags, $post_status);
        if (mysqli_stmt_execute($stmt)) {
            echo "<div class='alert alert-success'>Post Added Successfully</div>";
        } else {
            echo "<div class='alert alert-danger'>".htmlspecialchars(mysqli_error($connection))."</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>Please fill in the required fields.</div>";
    }
}
?>
<form action="" method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>Post Title</label>
        <input type="text" class="form-control" name="post_title" required>
    </div>
    <div class="form-group">
        <label>Category</label>
        <select name="post_category" class="form-control" required>
            <option value="">Select Category</option>
            <?php
            $query = "SELECT * FROM categories ORDER BY cat_title";
            $select_categories = mysqli_query($connection, $query);
            while ($row = mysqli_fetch_assoc($select_categories)) {
                $cat_id = (int) $row['cat_id'];
                $cat_title = htmlspecialchars($row['cat_title']);
                echo "<option value='{$cat_id}'>{$cat_title}</option>";
            }
            ?>
        </select>
    </div>
    <div class="form-group">
        <label>Post Author</label>
        <input type="text" class="form-control" name="post_auther" value="Fahad Alshahri" required>
    </div>
    <div class="form-group">
        <label>Post Status</label>
        <select class="form-control" name="post_status">
            <option value="published">published</option>
            <option value="draft">draft</option>
        </select>
    </div>
    <div class="form-group">
        <label>Post Image</label>
        <input type="file" class="form-control" name="image" accept="image/*">
    </div>
    <div class="form-group">
        <label>Post Tags</label>
        <input type="text" class="form-control" name="post_tags">
    </div>
    <div class="form-group">
        <label>Post Content</label>
        <textarea class="form-control" name="post_content" rows="10"></textarea>
    </div>
    <div class="form-group">
        <input class="btn btn-primary" type="submit" name="create_post" value="Publish Post">
    </div>
</form>
