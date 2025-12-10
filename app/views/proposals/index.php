<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Proposals</h5>
        <div>
            <a href="/proposals/create" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>New Proposal
            </a>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($proposals)): ?>
        <div class="text-center py-5">
            <i class="fas fa-file-contract fa-3x text-muted mb-3"></i>
            <h5>No proposals found</h5>
            <p class="text-muted">Get started by creating your first proposal</p>
            <a href="/proposals/create" class="btn btn-primary">Create Proposal</a>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>Proposal #</th>
                        <th>Client</th>
                        <th>Title</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($proposals as $proposal): ?>
                    <tr>
                        <td>
                            <a href="/proposals/view/<?php echo $proposal['id']; ?>" class="text-decoration-none">
                                <?php echo $proposal['proposal_number']; ?>
                            </a>
                        </td>
                        <td><?php echo $proposal['company_name'] ?? 'N/A'; ?></td>
                        <td><?php echo $proposal['title']; ?></td>
                        <td><?php echo Helper::formatCurrency($proposal['total_amount'], $proposal['currency']); ?></td>
                        <td>
                            <span class="badge badge-status status-<?php echo $proposal['status']; ?>">
                                <?php echo ucfirst($proposal['status']); ?>
                            </span>
                        </td>
                        <td><?php echo Helper::formatDate($proposal['created_at']); ?></td>
                        <td>
                            <a href="/proposals/view/<?php echo $proposal['id']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
