$(document).ready(function() {
    let allPostsData = [];
    let postIdToDelete = null;
//==================Showing alerts==================//
    function showAlert(message, type = 'success') {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        $('#alert-container').html(alertHtml);
    }
//========================creating posts layouts===================//
    function renderPost(post) {
        const formattedDate = new Date(post.created_at).toLocaleString();
        return `
            <div class="col-12 mb-3 post-card" data-post-id="${post.id}" data-post-title="${post.title.toLowerCase()}">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-primary">${post.title}</h5>
                        <p class="card-text">${post.body}</p>
                        <p class="card-subtitle mb-2 text-muted small">
                            Posted on: ${formattedDate}
                        </p>
                        <button class="btn btn-sm btn-outline-danger delete-post-btn" data-id="${post.id}" data-title="${post.title}">Delete</button>
                    </div>
                </div>
            </div>
        `;
    }
//========================loading posts from db ====================//
    function loadPosts() {
        $('#loading-spinner').show();
        $.ajax({
            url: 'api/api.php/posts', 
            method: 'GET',
            dataType: 'json',
            success: function(posts) {
                allPostsData = posts;
                filterAndSortPosts();
                $('#loading-spinner').hide();
            },
            error: function(xhr) {
                const error = xhr.responseJSON ? xhr.responseJSON.error : 'An unknown error occurred.';
                showAlert(`Failed to load posts: ${error}`, 'danger');
                $('#loading-spinner').hide();
            }
        });
    }
//======================Filter & Post Sorting =====================//
    function filterAndSortPosts() {
        let filteredPosts = [...allPostsData];
        const searchTerm = $('#search-posts').val().toLowerCase();
        const sortOrder = $('#sort-posts').val();

        if (searchTerm.length > 0) {
            filteredPosts = filteredPosts.filter(post =>
                post.title.toLowerCase().includes(searchTerm)
            );
        }

        filteredPosts.sort((a, b) => {
            const dateA = new Date(a.created_at).getTime();
            const dateB = new Date(b.created_at).getTime();

            if (sortOrder === 'newest') {
                return dateB - dateA;
            } else {
                return dateA - dateB;
            }
        });

        $('#posts-list').empty();
        if (filteredPosts.length === 0) {
            $('#posts-list').html('<div class="col-12 text-center text-muted p-5">No posts found matching your criteria.</div>');
        } else {
            filteredPosts.forEach(post => {
                $('#posts-list').append(renderPost(post));
            });
        }
    }
//=================Post Creation Ajax Request==============//
    $('#create-post-form').on('submit', function(e) {
        e.preventDefault();

        if ($('#post-body').val().length < 10) {
            showAlert('Body must be at least 10 characters long.', 'danger');
            return;
        }

        const title = $('#post-title').val();
        const body = $('#post-body').val();

        $.ajax({
            url: 'api/api.php/posts',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ title: title, body: body }),
            success: function(response) {
                showAlert(response.message || 'Post created successfully!');
                $('#create-post-form')[0].reset();
                loadPosts();
            },
            error: function(xhr) {
                const error = xhr.responseJSON ? xhr.responseJSON.error : 'An unknown error occurred.';
                showAlert(`Failed to create post: ${error}`, 'danger');
            }
        });
    });
//=====================Deletion Request of Ajax==============//
    $('#posts-list').on('click', '.delete-post-btn', function() {
        postIdToDelete = $(this).data('id');
        const postTitle = $(this).data('title');

        $('#postTitleToDelete').text(postTitle);

        $('#deleteConfirmationModal').modal('show');
    });

    $('#confirmDeleteBtn').on('click', function() {
        if (!postIdToDelete) {
            showAlert('Error: No post selected for deletion.', 'danger');
            $('#deleteConfirmationModal').modal('hide');
            return;
        }

        $.ajax({
            url: `api/api.php/posts/${postIdToDelete}`,
            method: 'DELETE',
            beforeSend: function() {
                $('#confirmDeleteBtn').prop('disabled', true).text('Deleting...');
            },
            success: function(response) {
                showAlert(response.message || 'Post deleted successfully!');
                loadPosts();
            },
            error: function(xhr) {
                const error = xhr.responseJSON ? xhr.responseJSON.error : 'An unknown error occurred.';
                showAlert(`Failed to delete post: ${error}`, 'danger');
            },
            complete: function() {
                $('#confirmDeleteBtn').prop('disabled', false).text('Delete Post');
                $('#deleteConfirmationModal').modal('hide');
                postIdToDelete = null;
            }
        });
    });

    $('#search-posts').on('input', filterAndSortPosts);
    $('#sort-posts').on('change', filterAndSortPosts);

    loadPosts();
});