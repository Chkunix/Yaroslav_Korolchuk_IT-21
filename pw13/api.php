<?php

header("Content-Type: application/json; charset=UTF-8");

$file = "notes.json";

if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

$data = json_decode(file_get_contents($file), true);

if (!is_array($data)) {
    $data = [];
}

$method = $_SERVER['REQUEST_METHOD'];
$request = $_SERVER['REQUEST_URI'];

$path = explode('/', trim(parse_url($request, PHP_URL_PATH), '/'));

$resourceIndex = array_search('notes', $path);

$id = $path[$resourceIndex + 1] ?? null;

if ($method === 'GET') {

    // GET /notes
    if (!$id) {
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    foreach ($data as $note) {
        if ($note['id'] == $id) {
            echo json_encode($note, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }
    }

    http_response_code(404);
    echo json_encode(
        ["message" => "Нотатку не знайдено"],
        JSON_UNESCAPED_UNICODE
    );
}

elseif ($method === 'POST') {

    $input = json_decode(file_get_contents("php://input"), true);

    if (!isset($input['title']) || !isset($input['content'])) {

        http_response_code(400);

        echo json_encode(
            ["message" => "Некоректні дані"],
            JSON_UNESCAPED_UNICODE
        );
        exit;
    }

    $newNote = [
        "id" => count($data) + 1,
        "title" => $input['title'],
        "content" => $input['content']
    ];

    $data[] = $newNote;

    file_put_contents(
        $file,
        json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
    );

    http_response_code(201);

    echo json_encode(
        $newNote,
        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
    );
}

elseif ($method === 'PUT') {

    $input = json_decode(file_get_contents("php://input"), true);

    foreach ($data as &$note) {

        if ($note['id'] == $id) {

            if (isset($input['title'])) {
                $note['title'] = $input['title'];
            }

            if (isset($input['content'])) {
                $note['content'] = $input['content'];
            }

            file_put_contents(
                $file,
                json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
            );

            echo json_encode(
                $note,
                JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
            );
            exit;
        }
    }

    http_response_code(404);

    echo json_encode(
        ["message" => "Нотатку не знайдено"],
        JSON_UNESCAPED_UNICODE
    );
}

elseif ($method === 'DELETE') {

    foreach ($data as $key => $note) {

        if ($note['id'] == $id) {

            unset($data[$key]);

            file_put_contents(
                $file,
                json_encode(array_values($data), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
            );

            echo json_encode(
                ["message" => "Нотатку видалено"],
                JSON_UNESCAPED_UNICODE
            );
            exit;
        }
    }

    http_response_code(404);

    echo json_encode(
        ["message" => "Нотатку не знайдено"],
        JSON_UNESCAPED_UNICODE
    );
}

?>