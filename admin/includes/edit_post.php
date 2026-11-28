<?php
$the_post_id = isset($_GET['p_id']) ? (int) $_GET['p_id'] : 0;
$query = "SELECT * FROM posts WHERE post_id = ?";
$stmt = mysqli_prepare($connection, $query);
mysqli_stmt_bind_param($stmt, "i", $the_post_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$post = mysqli_fetch_assoc($result);

if (!$post) {
    echo "<div class='alert alert-warning'>Post not found.</div>";
} else {
    if (isset($_POST['update_post'])) {
        $post_title = trim($_POST['post_title']);
        $post_category_id = (int) $_POST['post_category'];
        $post_auther = trim($_POST['post_auther']);
        $post_status = trim($_POST['post_status']);
        $post_tags = trim($_POST['post_tags']);
        $post_content = trim($_POST['post_content']);
        $post_image = $post['post_image'];

        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $post_image = basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], "../images/" . $post_image);
        }

        $query = "UPDATE posts SET post_title = ?, post_category_id = ?, post_auther = ?, post_date = NOW(), post_status = ?, post_tags = ?, post_content = ?, post_image = ? WHERE post_id = ?";
        $stmt = mysqli_prepare($connection, $query);
        mysqli_stmt_bind_param($stmt, "sisssssi", $post_title, $post_category_id, $post_auther, $post_status, $post_tags, $post_content, $post_image, $the_post_id);
        if (mysqli_stmt_execute($stmt)) {
            echo "<div class='alert alert-success'>Post Updated Successfully. <a href='posts.php'>View All Posts</a></div>";
            $post['post_title'] = $post_title;
            $post['post_category_id'] = $post_category_id;
            $post['post_auther'] = $post_auther;
            $post['post_status'] = $post_status;
            $post['post_tags'] = $post_tags;
            $post['post_content'] = $post_content;
            $post['post_image'] = $post_image;
        } else {
            echo "<div class='alert alert-danger'>".htmlspecialchars(mysqli_error($connection))."</div>";
        }
    }
}
?>
<?php if ($post) { ?>
<form action="" method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>Post Title</label>
        <input value="<?php echo htmlspecialchars($post['post_title']); ?>" type="text" class="form-control" name="post_title" required>
    </div>
    <div class="form-group">
        <label>Category</label>
        <select name="post_category" class="form-control" required>
            <?php
            $query = "SELECT * FROM categories ORDER BY cat_title";
            $select_categories = mysqli_query($connection, $query);
            while ($row = mysqli_fetch_assoc($select_categories)) {
                $cat_id = (int) $row['cat_id'];
                $cat_title = htmlspecialchars($row['cat_title']);
                $selected = ($cat_id == $post['post_category_id']) ? 'selected' : '';
                echo "<option value='{$cat_id}' {$selected}>{$cat_title}</option>";
            }
            ?>
        </select>
    </div>
    <div class="form-group">
        <label>Post Author</label>
        <input value="<?php echo htmlspecialchars($post['post_auther']); ?>" type="text" class="form-control" name="post_auther" required>
    </div>
    <div class="form-group">
        <label>Post Status</label>
        <select class="form-control" name="post_status">
            <option value="published" <?php echo $post['post_status'] == 'published' ? 'selected' : ''; ?>>published</option>
            <option value="draft" <?php echo $post['post_status'] == 'draft' ? 'selected' : ''; ?>>draft</option>
        </select>
    </div>
    <div class="form-group">
        <label>Current Image</label><br>
        <?php if (!empty($post['post_image'])) { ?>
            <img width="100" src="../images/<?php echo htmlspecialchars($post['post_image']); ?>" alt="Post image"><br>
        <?php } ?>
        <input type="file" class="form-control" name="image" accept="image/*">
    </div>
    <div class="form-group">
        <label>Post Tags</label>
        <input value="<?php echo htmlspecialchars($post['post_tags']); ?>" type="text" class="form-control" name="post_tags">
    </div>
    <div class="form-group">
        <label>Post Content</label>
        <textarea class="form-control" name="post_content" rows="10"><?php echo htmlspecialchars($post['post_content']); ?></textarea>
    </div>
    <div class="form-group">
        <input class="btn btn-primary" type="submit" name="update_post" value="Update Post">
    </div>
</form>
<?php } ?>
