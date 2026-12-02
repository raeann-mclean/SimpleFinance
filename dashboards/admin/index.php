<?php
/**
 * Admin Index Page
 *
 * @author    Joshua Connor <connorj4@southernct.edu>
 * @copyright 2026 
 * @date      2026-02-24
 * @version   1.0
 */

error_reporting(E_ALL);
ini_set('display_errors', 0); // set to 1 to display errors, 0 to hide them

  /* Quick Paths */
  /* note the 2 after __FILE__, because it's 3 directories deep */
  include_once (realpath(dirname(__FILE__, 3).'/php/session.php'));
  include_once (realpath(dirname(__FILE__, 3).'/php/path.php'));
  // Session will be included in header.php
  
  /* Check Role */
  include_once (ROOT_SRC_PATH .'/check_admin.php');

  /* Page Name */
  $page_name = "admin";

?>
<!doctype html>
<html lang="en">
  <head>
  <?php include_once (TEMPLATE_PATH . '/head.php'); ?>
  </head>
  <body class="<?php echo $page_name; ?>">

  <?php include_once (TEMPLATE_PATH . '/header.php'); ?>
  <nav class="sidebar d-flex flex-column flex-shrink-0 p-3 text-white" style="width: 250px; background-color: #050359;">
  <ul class="nav nav-pills flex-column mb-auto">
    <li class="nav-item">
      <a href="/" class="nav-link text-white <?php echo ($active_page === 'dashboard') ? 'active' : ''; ?>" <?php if ($active_page === 'dashboard') echo 'style="background-color: #1a0f8a;"'; ?>>
        <i class="bi bi-speedometer2 me-2"></i>Dashboard
      </a>
    </li>
    <li class="nav-item">
      <a href="/" class="nav-link text-white <?php echo ($active_page === 'accounts') ? 'active' : ''; ?>" <?php if ($active_page === 'accounts') echo 'style="background-color: #1a0f8a;"'; ?>>
        <i class="bi bi-wallet2 me-2"></i>Accounts
      </a>
    </li>
    <li class="nav-item">
      <a href="/" class="nav-link text-white <?php echo ($active_page === 'transactions') ? 'active' : ''; ?>" <?php if ($active_page === 'transactions') echo 'style="background-color: #1a0f8a;"'; ?>>
        <i class="bi bi-arrow-left-right me-2"></i>Transactions
      </a>
    </li>
    <li class="nav-item">
      <a href="/" class="nav-link text-white <?php echo ($active_page === 'reports') ? 'active' : ''; ?>" <?php if ($active_page === 'reports') echo 'style="background-color: #1a0f8a;"'; ?>>
        <i class="bi bi-graph-up me-2"></i>Reports
      </a>
    </li>
    <li class="nav-item">
      <a href="/" class="nav-link text-white <?php echo ($active_page === 'receipt') ? 'active' : ''; ?>" <?php if ($active_page === 'receipt') echo 'style="background-color: #1a0f8a;"'; ?>>
        <i class="bi bi-receipt me-2"></i>Receipt
      </a>
    </li>
    <li class="nav-item">
      <a href="/" class="nav-link text-white <?php echo ($active_page === 'settings') ? 'active' : ''; ?>" <?php if ($active_page === 'settings') echo 'style="background-color: #1a0f8a;"'; ?>>
        <i class="bi bi-gear me-2"></i>Settings
      </a>
    </li>
  </ul>
</nav>
    <main role="main" class="container">

    <div class="container text-center">
  <div class="row align-items-center">
    
    <div class="col">
      <div class="mb-6">
      <h1>Welcome <?php echo $_SESSION['user_first'] ?></h1>
      <p class="lead">This is the <?php echo $_SESSION['user_type'] ?> dashboard.</p>
      <p>Only users with the <?php echo $_SESSION['user_type'] ?> role can access this page.</p>
      </div>
      <hr class="mb-4">
      <section class="mb-4">
      <h2>All System Users</h2>
      <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">First</th>
      <th scope="col">Last</th>
      <th scope="col">Email</th>
      <th scope="col">Username</th>
      <th scope="col">Role</th>
    </tr>
  </thead>
  <tbody>
    <?php
      include_once (ROOT_PATH . '/php/config.php');

      $result = $db_connection->query(
        "SELECT 
            u.user_id,
            c.first_name,
            c.last_name,
            c.email,
            cr.username,
            r.role_type
        FROM Users u
        INNER JOIN Contacts c ON u.contact_id = c.contact_id
        INNER JOIN Credentials cr ON u.user_id = cr.user_id
        INNER JOIN Roles r ON u.role_id = r.role_id
        ORDER BY u.user_id ASC");

      if ($result->num_rows > 0) {
        // output data of each row
        while($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<th scope='row'>" . $row["user_id"] . "</th>";
          echo "<td>" . htmlspecialchars($row["first_name"]) . "</td>";
          echo "<td>" . htmlspecialchars($row["last_name"]) . "</td>";
          echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
          echo "<td>" . htmlspecialchars($row["username"]) . "</td>";
          echo "<td>" . htmlspecialchars($row["role_type"]) . "</td>";
          echo "</tr>";
        }
      } else {
        echo "<tr><td colspan='6'>No users found</td></tr>";
      }
      $db_connection->close();
    ?>

  </tbody>
</table>
</section>
      
    </div>
    
  </div>
</div>  
       
    </main>
    <?php include_once (TEMPLATE_PATH . '/footer.php'); ?>
  </body>
</html>
