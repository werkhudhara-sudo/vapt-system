<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Profile Picture</h5>
            </div>
            <div class="card-body text-center">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['full_name']); ?>&background=3498db&color=fff&size=150" 
                     class="rounded-circle mb-3" alt="Profile Picture">
                
                <div class="mb-3">
                    <input type="file" class="form-control" id="profilePicture" accept="image/*">
                </div>
                
                <button class="btn btn-primary w-100" onclick="uploadPicture()">
                    <i class="fas fa-upload me-1"></i> Upload Picture
                </button>
                
                <div class="mt-3">
                    <small class="text-muted">
                        Max file size: 5MB<br>
                        Allowed formats: JPG, PNG, GIF
                    </small>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Account Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Username:</th>
                        <td><?php echo $_SESSION['username']; ?></td>
                    </tr>
                    <tr>
                        <th>Role:</th>
                        <td><?php echo ucfirst(str_replace('_', ' ', $_SESSION['user_role'])); ?></td>
                    </tr>
                    <tr>
                        <th>Last Login:</th>
                        <td><?php echo date('d M Y H:i', $_SESSION['login_time']); ?></td>
                    </tr>
                    <tr>
                        <th>Session Expires:</th>
                        <td><?php echo date('d M Y H:i', $_SESSION['login_time'] + 3600); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Profile</h5>
            </div>
            <div class="card-body">
                <form id="profileForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" value="<?php echo $_SESSION['full_name']; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" value="admin@vapt-system.com" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" placeholder="+62 XXX XXX XXXX">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Job Title</label>
                                <input type="text" class="form-control" placeholder="e.g., Sales Representative">
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h6>Change Password</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Current Password</label>
                                <input type="password" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            Leave password fields blank if you don't want to change your password.
                        </small>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="/dashboard" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Recent Activity</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                            <small>Logged in</small>
                            <small>Just now</small>
                        </div>
                        <p class="mb-1">Successfully logged into the system</p>
                    </div>
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                            <small>Viewed dashboard</small>
                            <small>5 minutes ago</small>
                        </div>
                        <p class="mb-1">Accessed the main dashboard</p>
                    </div>
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                            <small>Created proposal</small>
                            <small>Yesterday, 14:30</small>
                        </div>
                        <p class="mb-1">Created proposal PROP-2024-001 for ABC Corporation</p>
                    </div>
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                            <small>Updated client</small>
                            <small>2 days ago</small>
                        </div>
                        <p class="mb-1">Updated contact information for Global Tech Inc</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Profile updated successfully!');
});

function uploadPicture() {
    const fileInput = document.getElementById('profilePicture');
    if (!fileInput.files[0]) {
        alert('Please select a file to upload.');
        return;
    }
    
    alert('Profile picture uploaded! (This is a demo)');
}
</script>
