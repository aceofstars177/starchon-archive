<?php

if (isset($_POST["question"])) {

    $question = $_POST["question"];

    $question =
    str_replace(array("\n", "\r"), " ", $question);

    $line =
    "[" . date("Y-m-d H:i:s") . "] " .
    $question .
    "\n";

    file_put_contents(
        "questions.txt",
        $line,
        FILE_APPEND
    );

    echo "QUESTION ARCHIVED.";

} else {

    echo "NO DATA RECEIVED.";

}

?>