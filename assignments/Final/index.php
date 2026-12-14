<?php
require_once 'routes/router.php';
require_once 'includes/navigation.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Final Project</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
<?php echo $nav; echo $content; ?>
</body>
</html>

<!--
What architectural pattern does this project use? What are the benefits of separating routes, views, and controllers?
This project uses a modular architectual pattern, the routes, views and controllers are separated in different folders. The benefits of this is to imporve oraganization and makes it easier for the user to maintain. If a change is needed in the future it will be quicker and easier to find and fix especially in real world scnarios where multiple engineers work on the code.

How does the application enforce different permissions for staff vs. admin users? What happens if a staff user tries to access an admin-only page?
The router is used to check the session status to see which pages the logged in user can access. If the staff tries to access an admin only page they will be redirected to the welcome page.

How does the navigation menu change based on user role? Why is this important for user experience?
Navigation menu also checks the session status to see provide the correct links for the user. This is important because it will prevent the user from trying to access a page they don;t have permission to access and makes the user experience better by only showing the links they can access.

How does the routing system work? What happens when a user requests a page that doesn't exist?
The routing system works by checking the URL and seeing if it matches to the links in the router. It manages the routes and if a user tries to access something that doesn't exist it will redirect them to the welcome page.

How does the application handle database errors? What user-facing messages are shown when operations fail? 

Database errors are handled by  controllers and will return a json message to the user. The user will see a message that says "error" and will not be able to continue until the issue is resolved. for example if a user tries to add a contact and the database is down they will see an error.  Some errors that could be seen are database errors, invalid email/password or correcting highlighted fields. The user will be prompted to correct the errors before they can continue.
-->