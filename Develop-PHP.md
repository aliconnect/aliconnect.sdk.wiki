# Enable all error messages

    ```php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    ```


# Base script

    ```php
    require_once($_SERVER['DOCUMENT_ROOT'].'/../vendor/autoload.php');
    use function Aliconnect\aim;
    ```

# Input

    ```php
    $input = file_get_contents('php://input');
    ```

# Get real user IP

    ```php
    Aim::get_real_user_ip();
    ```

# Jwt

    ```php
    use Aliconnect\Jwt;
    $jwt = new Jwt;
    ```

## get access_token

    ```php
    $payload = [
      "client_id" => "",
      "scope" => "",
    ];
    $jwt->get($payload, $client_secret);
    ```
