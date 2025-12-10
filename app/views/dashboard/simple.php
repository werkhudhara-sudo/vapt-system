<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Welcome to VAPT Scoping System</h5>
            </div>
            <div class="card-body">
                <h4>Welcome, <?php echo $_SESSION['full_name']; ?>!</h4>
                <p>You are logged in as: <strong><?php echo ucfirst(str_replace('_', ' ', $_SESSION['user_role'])); ?></strong></p>
                
                <hr>
                
                <h5>Quick Stats</h5>
                <div class="row">
                    <div class="col-md-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <h6>Total Proposals</h6>
                                <h3><?php echo $stats['total_proposals']; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card won">
                            <div class="card-body">
                                <h6>Proposals Won</h6>
                                <h3><?php echo $stats['proposals_won']; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <h6>Proposals Sent</h6>
                                <h3><?php echo $stats['proposals_sent']; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card">
                            <div class="card-body">
                                <h6>Total Revenue</h6>
                                <h3>IDR <?php echo number_format($stats['total_revenue'], 0, ',', '.'); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <h5>Quick Actions</h5>
                        <div class="d-grid gap-2">
                            <a href="/proposals/create" class="btn btn-primary">
                                <i class="fas fa-plus-circle me-2"></i>Create New Proposal
                            </a>
                            <a href="/clients" class="btn btn-outline-primary">
                                <i class="fas fa-user-plus me-2"></i>Add New Client
                            </a>
                            <a href="/questionnaire" class="btn btn-outline-primary">
                                <i class="fas fa-clipboard-list me-2"></i>View Questionnaire
                            </a>
                            <a href="/scoping-calculator" class="btn btn-outline-primary">
                                <i class="fas fa-calculator me-2"></i>Scoping Calculator
                            </a>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h5>Getting Started</h5>
                        <div class="list-group">
                            <div class="list-group-item">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>Step 1:</strong> Add clients to your database
                            </div>
                            <div class="list-group-item">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>Step 2:</strong> Use the scoping calculator for pricing
                            </div>
                            <div class="list-group-item">
                                <i class="fas fa-arrow-circle-right me-2"></i>
                                <strong>Step 3:</strong> Create proposals for clients
                            </div>
                            <div class="list-group-item">
                                <i class="fas fa-arrow-circle-right me-2"></i>
                                <strong>Step 4:</strong> Track proposal status and win rates
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
