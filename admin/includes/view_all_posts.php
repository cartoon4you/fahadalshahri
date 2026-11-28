<p><a class="btn btn-primary" href="posts.php?source=add_post">Add New Post</a></p>
<div class="table-responsive">
<table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th>Id</th>
            <th>Author</th>
            <th>Title</th>
            <th>Category</th>
            <th>Status</th>
            <th>Image</th>
            <th>Tags</th>
            <th>Comments</th>
            <th>Date</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT posts.*, categories.cat_title FROM posts LEFT JOIN categories ON posts.post_category_id = categories.cat_id ORDER BY posts.post_id DESC";
        $select_posts = mysqli_query($connection, $query);
        if ($select_posts) {
            while ($row = mysqli_fetch_assoc($select_posts)) {
                $post_id = (int) $row['post_id'];
                $post_author = htmlspecialchars($row['post_auther'] ?? '');
                $post_title = htmlspecialchars($row['post_title'] ?? '');
                $post_category = htmlspecialchars($row['cat_title'] ?? '');
                $post_status = htmlspecialchars($row['post_status'] ?? '');
                $post_image = htmlspecialchars($row['post_image'] ?? '');
                $post_tags = htmlspecialchars($row['post_tags'] ?? '');
                $post_comment_count = htmlspecialchars($row['post_comment_count'] ?? '0');
                $post_date = htmlspecialchars($row['post_date'] ?? '');
                echo "<tr>";
                echo "<td>{$post_id}</td>";
                echo "<td>{$post_author}</td>";
                echo "<td>{$post_title}</td>";
                echo "<td>{$post_category}</td>";
                echo "<td>{$post_status}</td>";
                echo "<td><img width='80' src='../images/{$post_image}' alt='Post image'></td>";
                echo "<td>{$post_tags}</td>";
                echo "<td>{$post_comment_count}</td>";
                echo "<td>{$post_date}</td>";
                echo "<td><a href='posts.php?source=edit_post&p_id={$post_id}'>Edit</a></td>";
                echo "<td><a href='posts.php?delete={$post_id}' onclick=\"return confirm('Delete this post?')\">Delete</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='11'>".htmlspecialchars(mysqli_error($connection))."</td></tr>";
        }
        ?>
    </tbody>
</table>
</div>
