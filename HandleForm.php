<?php

include 'config.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$comment = trim($_POST['comment'] ?? '');

if ($name === '' || $email === '' || $comment === '') {
        header('Location: /');
        exit;
}

$db->enableExceptions(true);

try {
        // A prepared statement: the values are sent separately from the SQL, so they can never change the query.
        $statement = $db->prepare("INSERT INTO $db_name (name, email, comment) VALUES (:name, :email, :comment)");
        $statement->bindValue(':name', $name, SQLITE3_TEXT);
        $statement->bindValue(':email', $email, SQLITE3_TEXT);
        $statement->bindValue(':comment', $comment, SQLITE3_TEXT);
        $statement->execute();

        print "Thanks for answering!";
} catch (Exception) {
        // htmlspecialchars: never print user input as raw HTML
        print htmlspecialchars($name) . ", something went wrong with the Database!";
}


print '</br><a href="/">Return Home</a>';
