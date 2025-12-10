<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">User Management</h5>
        <div>
            <a href="/users/create" class="btn btn-primary btn-sm">
                <i class="fas fa-user-plus me-1"></i>Add User
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Sample data
                    $users = [
                        ['id' => 1, 'username' => 'admin', 'full_name' => 'System Administrator', 'email' => 'admin@vapt-system.com', 'role' => 'admin', 'status' => 'active', 'last_login' => '2024-01-25 10:30:00'],
                        ['id' => 2, 'username' => 'manager', 'full_name' => 'Sales Manager', 'email' => 'manager@vapt-system.com', 'role' => 'sales_manager', 'status' => 'active', 'last_login' => '2024-01-24 14:20:00'],
                        ['id' => 3, 'username' => 'lead1', 'full_name' => 'Sales Lead 1', 'email' => 'lead1@vapt-system.com', 'role' => 'sales_lead', 'status' => 'active', 'last_login' => '2024-01-23 09:15:00'],
                        ['id' => 4, 'username' => 'rep1', 'full_name' => 'Sales Representative 1', 'email' => 'rep1@vapt-system.com', 'role' => 'sales_rep', 'status' => 'active', 'last_login' => '2024-01-25 08:45:00']
                    ];
                    
                    foreach ($users as $user):
                    ?>
                    <tr>
                        <td><?php echo $user['username']; ?></td>
                        <td><?php echo $user['full_name']; ?></td>
                        <td><?php echo $user['email']; ?></td>
                        <td>
                            <span class="badge bg-<?php 
                                switch($user['role']) {
                                    case 'admin': echo 'danger'; break;
                                    case 'sales_manager': echo 'warning'; break;
                                    case 'sales_lead': echo 'info'; break;
                                    case 'sales_rep': echo 'success'; break;
                                    default: echo 'secondary';
                                }
                            ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $user['role'])); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-success">Active</span>
                        </td>
                        <td>
                            <?php 
                            if ($user['last_login']) {
                                echo Helper::formatDate($user['last_login'], 'd M Y H:i');
                            } else {
                                echo '<span class="text-muted">Never</span>';
                            }
                            ?>
                        </td>
                        <td>
                            <a href="/users/edit/<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-primary me-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if ($user['username'] !== 'admin'): ?>
                            <button class="btn btn-sm btn-outline-danger" onclick="confirmDelete(<?php echo $user['id']; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function confirmDelete(userId) {
    if (confirm('Are you sure you want to delete this user?')) {
        alert('User deleted (this is a demo). In a real system, this would remove the user from the database.');
    }
}
</script>
