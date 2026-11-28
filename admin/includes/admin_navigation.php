<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
    <div class="navbar-header">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <a class="navbar-brand" href="index.php">CMS Admin</a>
    </div>
    <ul class="nav navbar-right top-nav">
        <li><a href="../index.php">Home Page</a></li>
    </ul>
    <div class="collapse navbar-collapse navbar-ex1-collapse">
        <ul class="nav navbar-nav side-nav">
            <li><a href="index.php"><i class="fa fa-fw fa-dashboard"></i> Dashboard</a></li>
            <li>
                <a href="javascript:;" data-toggle="collapse" data-target="#posts_dropdown"><i class="fa fa-fw fa-file"></i> Posts <i class="fa fa-fw fa-caret-down"></i></a>
                <ul id="posts_dropdown" class="collapse">
                    <li><a href="posts.php">View All Posts</a></li>
                    <li><a href="posts.php?source=add_post">Add Post</a></li>
                </ul>
            </li>
            <li><a href="categories.php"><i class="fa fa-fw fa-list"></i> Categories</a></li>
        </ul>
    </div>
</nav>
