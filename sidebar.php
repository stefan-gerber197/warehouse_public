<label id="sidebar_label" for="sidebar_checkbox">
  <div class="hamburger">
    <span></span>
    <span></span>
    <span></span>
  </div>
</label>

<input id="sidebar_checkbox" type="checkbox">

<aside id="sidebar">
  <nav>
    <a href="index.php">Home</a>

    <?php if (isset($_SESSION['user_data']['role_id']) && $_SESSION['user_data']['role_id'] == 3): ?>
      <a href="inventory.php">Inventory</a>
      <a href="view_purchase_order.php">View POs</a>

    <?php endif; ?>

    <?php if (isset($_SESSION['user_data']['role_id']) && ($_SESSION['user_data']['role_id'] == 1 || $_SESSION['user_data']['role_id'] == 2)): ?>
      <a href="inventory.php">Inventory</a>
      <a href="manage_team.php">Manage Team</a>
      <a href="create_site.php">Create Site</a>
      <a href="charts.php">Charts</a>
      <a href="create_purchase_order.php">Create PO</a>
      <a href="view_purchase_order.php">View POs</a>
    <?php endif; ?>

    <?php if (!isset($_SESSION['user_data']['role_id'])): ?>
      <a href="login.php">Login</a>
      <a href="create_account.php">Create Account</a>
    <?php else: ?>
      <a href="user.php">Profile</a>
      <a href="logout.php">Logout</a>
    <?php endif; ?>
  </nav>
</aside>

<style>
* {
  box-sizing: border-box;
}

#sidebar_checkbox {
  display: none;
}

#sidebar_label {
  position: fixed;
  top: 20px;
  right: 20px;
  z-index: 1100;
  cursor: pointer;
}

.hamburger {
  width: 30px;
  height: 20px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.hamburger span {
  display: block;
  height: 3px;
  background: white;
  border-radius: 3px;
  transition: all 0.3s ease-in-out;
}

#sidebar_checkbox:checked + #sidebar_label .hamburger span:nth-child(1) {
  transform: rotate(45deg) translate(5px, 5px);
  width: 24px;
}
#sidebar_checkbox:checked + #sidebar_label .hamburger span:nth-child(2) {
  opacity: 0;
}
#sidebar_checkbox:checked + #sidebar_label .hamburger span:nth-child(3) {
  transform: rotate(-45deg) translate(6px, -6px);
  width: 24px;
}

#sidebar {
  position: fixed;
  top: 0;
  right: -260px;
  width: 240px;
  height: 100%;
  background:rgb(80, 44, 44);
  color: white;
  padding-top: 70px;
  box-shadow: -2px 0 10px rgba(0,0,0,0.2);
  transition: right 0.3s ease;
  z-index: 1000;
  overflow-y: auto;
}

#sidebar_checkbox:checked ~ #sidebar {
  right: 0;
}

#sidebar nav {
  display: flex;
  flex-direction: column;
  padding: 10px;
}

#sidebar nav a {
  padding: 12px 18px;
  margin: 6px 0;
  background:rgb(94, 52, 52);
  color: white;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: background 0.3s ease, transform 0.2s ease;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

#sidebar nav a:hover {
  background: #1abc9c;
  transform: scale(1.03);
}
</style>
