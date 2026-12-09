```php
<?php

session_start();

// Destroy user session
session_unset();
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();

?>
```