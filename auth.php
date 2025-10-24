<?php
session_start();

/**
 * Processes a login form submission.
 * On success, it redirects to index.php and exits.
 * On failure, it returns an error message string.
 *
 * @return string|null An error message on failure, null otherwise.
 */
function process_login(): ?string
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // In a real application, you would check credentials against a database.
        $correct_username = 'admin';
        $correct_password = 'admin';

        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if ($username === $correct_username && $password === $correct_password) {
            $_SESSION['login'] = true;
            header('Location: index.php');
            exit;
        }

        return 'Invalid credentials';
    }

    return null;
}

/**
 * Checks if a user is currently logged in.
 *
 * @return bool True if the user is logged in, false otherwise.
 */
function is_logged_in(): bool
{
    return isset($_SESSION['login']) && $_SESSION['login'] === true;
}

/**
 * Requires the user to be logged in. If not, redirects to the login page and exits.
 */
function protect_page(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Logs the current user out by destroying the session and redirecting.
 */
function logout(): void
{
    session_destroy();
    header('Location: login.php');
    exit;
}
