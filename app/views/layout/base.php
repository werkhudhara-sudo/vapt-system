<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'VAPT Scoping System'; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --success: #2ecc71;
            --warning: #f39c12;
            --danger: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        .sidebar {
            background: var(--primary);
            color: white;
            min-height: 100vh;
            position: fixed;
            width: 250px;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,.8);
            padding: 0.75rem 1rem;
            margin: 0.2rem 0;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,.1);
            border-radius: 5px;
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s;
        }
        
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
            margin-bottom: 20px;
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid rgba(0,0,0,.125);
            font-weight: 600;
        }
        
        .stat-card {
            border-left: 4px solid var(--secondary);
        }
        
        .stat-card.won {
            border-left-color: var(--success);
        }
        
        .stat-card.lost {
            border-left-color: var(--danger);
        }
        
        .stat-card.pending {
            border-left-color: var(--warning);
        }
        
        .badge-status {
            padding: 0.5em 0.8em;
            font-size: 0.75em;
            font-weight: 600;
        }
        
        .status-draft { background-color: #6c757d; color: white; }
        .status-sent { background-color: #17a2b8; color: white; }
        .status-reviewed { background-color: #ffc107; color: black; }
        .status-approved { background-color: #28a745; color: white; }
        .status-rejected { background-color: #dc3545; color: white; }
        .status-won { background-color: #20c997; color: white; }
        .status-lost { background-color: #6f42c1; color: white; }
        
        .profile-pic {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.1);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -250px;
            }
            
            .sidebar.active {
                margin-left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="p-3">
            <h4 class="text-center mb-4">VAPT System</h4>
            <div class="text-center mb-4">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['full_name'] ?? 'User'); ?>&background=3498db&color=fff&size=80" 
                     class="rounded-circle" alt="Profile">
                <h6 class="mt-2"><?php echo $_SESSION['full_name'] ?? 'User'; ?></h6>
                <small class="text-muted"><?php echo ucfirst(str_replace('_', ' ', $_SESSION['user_role'] ?? 'user')); ?></small>
            </div>
            
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>" href="/dashboard">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'proposals') ? 'active' : ''; ?>" href="/proposals">
                        <i class="fas fa-file-contract"></i> Proposals
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'clients') ? 'active' : ''; ?>" href="/clients">
                        <i class="fas fa-users"></i> Clients
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'questionnaire') ? 'active' : ''; ?>" href="/questionnaire">
                        <i class="fas fa-clipboard-list"></i> Questionnaire
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'calculator') ? 'active' : ''; ?>" href="/scoping-calculator">
                        <i class="fas fa-calculator"></i> Scoping Calculator
                    </a>
                </li>
                
                <?php if (in_array($_SESSION['user_role'] ?? '', ['admin', 'sales_manager', 'sales_lead'])): ?>
                <li class="nav-item mt-3">
                    <small class="text-muted ps-3">MANAGEMENT</small>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'users') ? 'active' : ''; ?>" href="/users">
                        <i class="fas fa-user-cog"></i> User Management
                    </a>
                </li>
                <?php endif; ?>
                
                <?php if (in_array($_SESSION['user_role'] ?? '', ['admin', 'sales_manager'])): ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'pricing') ? 'active' : ''; ?>" href="/pricing">
                        <i class="fas fa-tags"></i> Pricing Configuration
                    </a>
                </li>
                <?php endif; ?>
                
                <li class="nav-item mt-3">
                    <small class="text-muted ps-3">ACCOUNT</small>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'profile') ? 'active' : ''; ?>" href="/profile">
                        <i class="fas fa-user"></i> Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="/logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
    
    <div class="main-content" id="mainContent">
        <nav class="navbar navbar-expand-lg navbar-custom">
            <div class="container-fluid">
                <button class="btn btn-outline-secondary d-md-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="navbar-nav ms-auto">
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <img src="<?php 
                                if (!empty($_SESSION['profile_picture'])) {
                                    echo '/uploads/profile_pictures/' . $_SESSION['profile_picture'];
                                } else {
                                    echo 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['full_name'] ?? 'User') . '&background=3498db&color=fff&size=32';
                                }
                            ?>" class="profile-pic me-2">
                            <?php echo $_SESSION['full_name'] ?? 'User'; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/profile"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="/logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        
        <div class="container-fluid mt-4">
            <?php if (isset($page_title)): ?>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0"><?php echo $page_title; ?></h2>
                <?php if (isset($action_button)): ?>
                <div>
                    <?php echo $action_button; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <?php if (isset($breadcrumbs)): ?>
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <?php foreach ($breadcrumbs as $breadcrumb): ?>
                    <li class="breadcrumb-item <?php echo $breadcrumb['active'] ? 'active' : ''; ?>">
                        <?php if (!$breadcrumb['active']): ?>
                        <a href="<?php echo $breadcrumb['url']; ?>"><?php echo $breadcrumb['text']; ?></a>
                        <?php else: ?>
                        <?php echo $breadcrumb['text']; ?>
                        <?php endif; ?>
                    </li>
                    <?php endforeach; ?>
                </ol>
            </nav>
            <?php endif; ?>
            
            <?php if (isset($alert)): ?>
            <div class="alert alert-<?php echo $alert['type']; ?> alert-dismissible fade show" role="alert">
                <?php echo $alert['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <?php echo $content ?? ''; ?>
        </div>
    </div>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Toggle sidebar on mobile
        $('#sidebarToggle').click(function() {
            $('#sidebar').toggleClass('active');
        });
        
        // Initialize DataTables
        $(document).ready(function() {
            $('.datatable').DataTable({
                pageLength: 25,
                responsive: true
            });
        });
        
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            $('.alert').alert('close');
        }, 5000);
    </script>
</body>
</html>
