<?php
require_once "config.php";
require_login();

render_header("Welcome");
?>
<div class="welcome-hero">
    <h1>Welcome to the Smart Farm & Crop Distribution database management</h1>
</div>
<?php render_footer(); ?>