<?php

$queries = [
    "create table users( id integer not null constraint user_pk primary key autoincrement, name varchar(255), email varchar(255), password_hash varchar(255))",
    "create unique index user_id_uindex on users (id)",
    "INSERT INTO users (id, name, email, password_hash) VALUES (1, 'Студент', 'student@lstu.ru', '7d4f4fa7d89f522e36d2449f833c8fa061878e7a')",
    "INSERT INTO users (id, name, email, password_hash) VALUES (2, 'Староста', 'student2@lstu.ru', 'add2797d90c424e849e352fd7c61369c857ad711')",
    "create table posts ( id integer not null constraint post_pk primary key autoincrement, author_id int not null references users, title varchar(255), text text, date_create date)",
    "create unique index post_id_uindex on posts (id)",
    "INSERT INTO posts (id, author_id, title, text, date_create) VALUES (1, 1, 'Пост 1 от 9.09', 'Текст 1', '1631059200000')",
    "INSERT INTO posts (id, author_id, title, text, date_create) VALUES (2, 2, 'Пост 2 от 15.09', 'Текст 2', '1631664000000')",
    "INSERT INTO posts (id, author_id, title, text, date_create) VALUES (3, 1, 'Пост 3 от 6.10', 'Текст 3', '1633478400000')",
    "INSERT INTO posts (id, author_id, title, text, date_create) VALUES (4, 1, 'Пост 4 от 7.10', 'Текст 4', '1633564800000')",
    "INSERT INTO posts (id, author_id, title, text, date_create) VALUES (5, 2, 'Пост 5 от 8.10', 'Текст 5', '1633651200000')",
    "INSERT INTO posts (id, author_id, title, text, date_create) VALUES (6, 2, 'Пост 6 от 9.10', 'Текст 6', '1633737600000')",
    "INSERT INTO posts (id, author_id, title, text, date_create) VALUES (7, 1, 'Пост 7 от 11.10', 'Текст 7 ', '1633910400000')",
    "INSERT INTO posts (id, author_id, title, text, date_create) VALUES (8, 1, 'Пост 8 от 13.10', 'Текст 8', '1634083200000')",
    "INSERT INTO posts (id, author_id, title, text, date_create) VALUES (9, 2, 'Пост 9 от 15.10', 'Текст 9', '1634256000000')",
    "INSERT INTO posts (id, author_id, title, text, date_create) VALUES (10, 2, 'Пост 10 от 16.10', 'Текст 10', '1634342400000')",
    "INSERT INTO posts (id, author_id, title, text, date_create) VALUES (11, 1, 'Пост 11 от 18.10', 'Текст 11', '1634515200000')"
];

$dbPath = '/var/www/database.sqlite';

if (file_exists($dbPath)) {
    file_put_contents($dbPath, "");
}


$dsn ="sqlite:" . $dbPath;
$pdo = new PDO($dsn);

foreach ($queries as $query) {
    $result = $pdo->prepare($query);
    $result->execute();
}