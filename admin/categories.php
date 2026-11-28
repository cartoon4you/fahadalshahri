<?php include "includes/admin_header.php"?> 

    <div id="wrapper">

        <!-- Navigation -->
        <?php include "includes/admin_navigation.php"?>

        <div id="page-wrapper">

            <div class="container-fluid">

                <!-- Page Heading -->
                <div class="row">
                    <div class="col-lg-12">
                        <h1 class="page-header">
                            Welcome to Admin
                            <small>Author</small>
                        </h1>
                       <!-- add category form  -->
                        <div class="col-xs-6"> 
                            <!-- from here the post code start -->
                            <?php 
                            if (isset($_POST['submit'])){
                                $cat_title = $_POST['cat_title'];
                                if($cat_title == "" || empty($cat_title)){
                                    echo "This field should not be empty";
                            }else{
                                    $query = "INSERT INTO categories(cat_title) ";
                                    $query.= "VALUE('{$cat_title}')";

                                    $creat_category_query= mysqli_query($connection, $query);
                                    if(!$creat_category_query){
                                        die('QUERY FAILD'. mysqli_error($connection));
                                    }
                                }

                            }

                            ?> 

                            <form action="" method="post">
                                <div class="form-group">
                                    <label for="cat-title"> Add Category</label>
                                    <input type ="text" class="form-control" name="cat_title">
                                </div>
                                <div class="form-group">
                                    <input class="btn btn-primary"type ="submit" name="submit" value="Add category">
                                </div>  
                            </form>


                            <?php // UPDATE AND INCLUDE QUERY
                                // this script is to reduce the amount of code here and to seperate functions in other files 
                                if(isset($_GET['edit'])) {

                                    $cat_id = $_GET['edit'];
                                    
                                    include "includes/update_categories.php";
                                

                                }
                                            
                                            
                                ?>
                                <!-- from here the post code END -->
                        </div> 


                        <!-- CODE OF Update table start  -->
                        <div> 
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Id</th> 
                                        <th> Category Title </th> 
                                    </tr>
                                </thead>
                                <tbody>
                             
                                <?php 

                                    // prepare the deleting page, and adding the links 
                                        $query = "SELECT * FROM categories";
                                        $select_categories = mysqli_query($connection,$query);  

                                        while($row = mysqli_fetch_assoc($select_categories)) {
                                        $cat_id = $row['cat_id'];
                                        $cat_title = $row['cat_title'];

                                        echo "<tr>";
                                            
                                        echo "<td>{$cat_id}</td>";
                                        echo "<td>{$cat_title}</td>";
                                        echo "<td><a href='categories.php?delete={$cat_id}'>Delete</a></td>";
                                        echo "<td><a href='categories.php?edit={$cat_id}'>Edit</a></td>";

                                        echo "</tr>";

                                        }

                                    ?>

                                            <?php 
                                            // performing the delete action 
                                                if(isset($_GET['delete'])){
                                                $the_cat_id = $_GET['delete'];
                                                $query = "DELETE FROM categories WHERE cat_id = {$the_cat_id} ";
                                                $delete_query = mysqli_query($connection,$query);
                                            // the following line is to make the page refresh directly, without the need to click two times
                                                header("Location: categories.php");
                                                }

                                            ?> 


                                </tbody>
                            </table>    
                    <!-- CODE OF Update table END  -->



                    </div>
                </div>
                <!-- /.row -->

            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- /#page-wrapper -->

    </div>
    <!-- /#wrapper -->
<?php include "includes/admin_footer.php"?> 