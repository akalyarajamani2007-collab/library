<?php

function redirect($url)
{
    header('Location: ' . $url);
    exit();
}

function setMessage($type, $message)
{
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

function showMessage()
{
    if (isset($_SESSION['message'])) {
        echo '<div class="alert alert-' . htmlspecialchars($_SESSION['message_type']) . ' alert-dismissible fade show" role="alert">'
            . htmlspecialchars($_SESSION['message'])
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
            . '</div>';
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
}
