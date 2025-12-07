<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Blog Dashboard - Junior PHP Assessment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- =================External css ==================-->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container my-5">
        <h1 class="mb-4 text-center">📝 Blog Dashboard</h1>

        <div id="alert-container" class="mb-3"></div>

        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Create New Post</h5>
                    </div>
                    <div class="card-body">
                        <form id="create-post-form">
                            <div class="mb-3">
                                <label for="post-title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="post-title" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="post-body" class="form-label">Body</label>
                                <textarea class="form-control" id="post-body" name="body" rows="5" required minlength="10"></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Publish Post</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2>All Posts</h2>
                    <div class="d-flex">
                        <select id="sort-posts" class="form-select me-2" style="width: 150px;">
                            <option value="newest">Newest First</option>
                            <option value="oldest">Oldest First</option>
                        </select>
                        <input type="text" id="search-posts" class="form-control" placeholder="Search by Title..." style="width: 200px;">
                    </div>
                </div>

                <div id="posts-list" class="row">
                    <div class="col-12 text-center text-muted p-5" id="loading-spinner">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading posts...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Deletion Modal -->
    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header bg-danger text-white">
            <h5 class="modal-title" id="deleteConfirmationModalLabel">Confirm Deletion</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            Are you sure you want to delete the post titled: **<span id="postTitleToDelete"></span>**? This action cannot be undone.
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete Post</button>
        </div>
        </div>
    </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- =================External js ==================-->
    <script src="assets/js/script.js"></script>
</body>
</html>