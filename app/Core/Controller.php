
<?php

class Controller
{
    // Load View
    protected function view($name, $data = [])
    {
        extract($data, EXTR_SKIP);

        require __DIR__ . "/../Views/" . $name . ".php";
    }

    // Generate CSRF Token
    protected function csrfToken(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(
                random_bytes(32)
            );
        }

        return $_SESSION['_csrf_token'];
    }

    // Verify CSRF Token
    protected function verifyCsrfToken(): void
    {
        $submittedToken = $_POST['_csrf_token'] ?? '';
        $storedToken = $_SESSION['_csrf_token'] ?? '';

        if (
            !is_string($submittedToken) ||
            !is_string($storedToken) ||
            $storedToken === '' ||
            !hash_equals($storedToken, $submittedToken)
        ) {
            http_response_code(403);
            exit('Invalid CSRF token. Please refresh and try again.');
        }
    }
}
