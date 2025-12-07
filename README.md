This submission contains following things.

    Required ENV.
    PHP Ver 7.4+
    Mysqli/MriaDB
    An Apache Server to run php

Instructions:-

    DB Configurations-

    Create Db => mini_blog_db.
    run sql commands in blog_schema.sql to create posts table.
    keep db configurations details in Config.php

    `DB_NAME`
    `DB_USER`
    `DB_PASS` 


Directory Structure:-
    MINI_BLOG Contains all directories and files.
    Index.php ,blog_schema.sql , api/api.php , assets/css/style.css , asssets/js/script.js , config/config.php , core/Database.php , PostManager.php

Usage:-
    Access dachboard:-
    http://localhost/mini_blog/

Api EndPoints:- 
    * `GET /api.php/posts` : List all posts
    * `POST /api.php/posts` : Create a new post
    * `DELETE /api.php/posts/:id` : Delete a post
    *(Note: The routing in `api.php` is simple and relies on the server allowing paths like `/api.php/posts`. If this fails, the API calls in `index.php` may need a slight URL adjustment, such as using query parameters.)*


Implementation Notes:-

*Task 1 (API):* 
    Uses *PDO* and *prepared statements* for all database operations. Code is organized into `Database.php` and `PostManager.php`.
*Task 2 (Frontend):*
    A single-page application (`index.php`) using *jQuery* and *Bootstrap*. All CRUD operations are handled via *AJAX*.
*Task 3 (Extras):*
    *Search Bar:* Implemented as a *client-side filter* in `index.php`.
    *Sorting:* Implemented as a *client-side sort* (Newest/Oldest) in `index.php`.

    * A separate `config.php` file is used for DB connection details.
    * Basic validation (title required, body min length 10) is performed in `api.php`.
    * The dashboard uses Bootstrap's grid system for a **mobile-friendly** layout.