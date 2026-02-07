<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Edit Page</title>
    </head>
    <body>
        <h1>Edit user</h1>
        <form action="<?= base_url('index.php/Test/update') ?>" method="post">
            <label>name</label>
            <input type="text" name="name" value="<?= $users->name ?>" required>
            <label>email</label>
            <input type="text" name="email" value="<?= $users->email ?>" required>
            <label>image</label>
            <input type="text" name="old_image" value="<?= $users->image ?>" required>
            <input type="hidden" name="id" value="<?= $users->id ?>">
            <button type="submit">update</button>
    </body>
</html>