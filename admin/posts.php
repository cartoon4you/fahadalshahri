<?php
include "../includes/db.php";

if (isset($_GET['delete'])) {
    $the_post_id = (int) $_GET['delete'];
    $query = "DELETE FROM posts WHERE post_id = ?";
    $stmt = mysqli_prepare($connection, $query);
    mysqli_stmt_bind_param($stmt, "i", $the_post_id);
    mysqli_stmt_execute($stmt);
    header("Location: posts.php");
    exit;
}

include "includes/admin_header.php";
?>
<div id="wrapper">
    <?php include "includes/admin_navigation.php"; ?>
    <div id="page-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Manage Posts <small>Fahad Alshahri</small></h1>
                    <?php
                    $source = isset($_GET['source']) ? $_GET['source'] : '';
                    if ($source == 'add_post') {
                        include "includes/add_post.php";
                    } elseif ($source == 'edit_post') {
                        include "includes/edit_post.php";
                    } else {
                        include "includes/view_all_posts.php";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "includes/admin_footer.php"; ?>
