<?php
include 'includes/header.php';
include 'includes/sidebar.php';
require_once '../config/database.php';
// Initialize variables
$message = '';
$message_type = '';


if(isset($_GET['id'])){
    
    $edit_id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
    $stmt->execute([$edit_id]);
    $post = $stmt->fetch();
    if ($post) {
        $title = $post['title'];
        $content = $post['content'];
        $category_id = $post['category_id'];
        $status = $post['status'];
        $post_image = $post['image'];
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Get form data
        $title = $_POST['title'];
        $content = $_POST['content'];
        $category_id = $_POST['category_id'];
        $user_id = $_POST['user_id'];
        $status = $_POST['status'];

        // Handle image
        $image = $post_image;

        if (isset($_POST['delete_image']) && $post_image) {
            $oldPath = '../uploads/' . $post_image;
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
            $image = NULL;
        }

        if ($_FILES['image']['name']) {
            $fileName = time() . '_' . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $fileName);
            $image = $fileName;
        }

        // Save to database
        $stmt = $pdo->prepare("UPDATE  posts SET title = ? , content = ? , image = ?, category_id = ?, status = ? WHERE id = ?");
        $stmt->execute([$title, $content, $image, $category_id, $status,$post['id']]);
        $message = "Post Updated successfully!";
        $message_type = "success";

        echo "<script>window.location.href = 'posts.php';</script>";
        exit();
    }

}
?>


<!-- Main Content Column -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="py-4">
        <!-- Page Title -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap alignitems-center pb-2 mb-3 border-bottom">
            <h1 class="h2"><i class="bi bi-file-text"></i> Update Post </h1>
            <a href="posts.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Posts </a>
        </div> <!-- d-flex -->

        <!-- Update Post Form -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-arrow-repeat"></i> Update Post
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Post Title</label>
                        <input type="text" class="form-control" name="title" value="<?= $title ?>" >
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea class="form-control" name="content" rows="6" required><?= $content ?></textarea>
                    </div>
                    <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select class="form-select" name="category_id" required>
                        <?php
                            $stmt = $pdo->prepare("SELECT * FROM categories");
                            $stmt->execute();
                            $categories = $stmt->fetchAll();
                            foreach ($categories as $category) {
                                if($category['id'] == $category_id ){
                                    echo '<option value="' . $category['id'] . '" selected >' . $category['name'] . '</option>';
                                }else{
                                    echo '<option value="' . $category['id'] . '" >' . $category['name'] . '</option>';
                                }
                            }
                        ?>
                    </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <?php 
                            if($status == 'draft'){
                               echo '<option value="draft" checked="true">Draft</option>';
                               echo '<option value="published">Published</option>';     
                            }else{
                               echo '<option value="draft">Draft</option>';
                               echo '<option value="published" checked="true">Published</option>';  
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Featured Image</label>

                        <?php if (!empty($post_image)): ?>
                            <div class="mb-2">
                                <img src="../uploads/<?= $post_image ?>" width="150" class="img-thumbnail">
                            </div>

                            <button type="submit" name="delete_image" onclick="return confirm('Delete?')" value="1" class="btn btn-danger mb-2">
                                <i class="bi bi-trash"></i> Delete Image
                            </button>
                        <?php endif; ?>

                        <!-- Upload new image -->
                        <input type="file" class="form-control" name="image">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-repeat"></i> Update Post
                    </button>
                </form>
            </div> <!-- card-body -->
        </div> <!-- card -->
    </div> <!-- py-4 -->
</main>
<?php include 'includes/footer.php'; ?>