<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Proposal: <?php echo $proposal['proposal_number']; ?></h5>
                <div>
                    <span class="badge badge-status status-<?php echo $proposal['status']; ?> me-2">
                        <?php echo ucfirst($proposal['status']); ?>
                    </span>
                    <button class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Client:</th>
                                <td><?php echo $proposal['company_name'] ?? 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Contact Person:</th>
                                <td><?php echo $proposal['contact_person'] ?? 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Proposal Title:</th>
                                <td><?php echo $proposal['title']; ?></td>
                            </tr>
                            <tr>
                                <th>Created By:</th>
                                <td><?php echo $proposal['created_by_name'] ?? 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Created Date:</th>
                                <td><?php echo Helper::formatDate($proposal['created_at']); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Total Amount:</th>
                                <td class="h5"><?php echo Helper::formatCurrency($proposal['total_amount'], $proposal['currency']); ?></td>
                            </tr>
                            <tr>
                                <th>Testing Window:</th>
                                <td>
                                    <?php if ($proposal['testing_window_start']): ?>
                                        <?php echo Helper::formatDate($proposal['testing_window_start']); ?> 
                                        to 
                                        <?php echo Helper::formatDate($proposal['testing_window_end']); ?>
                                    <?php else: ?>
                                        Not specified
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Sent Date:</th>
                                <td><?php echo Helper::formatDate($proposal['sent_date']); ?></td>
                            </tr>
                            <tr>
                                <th>Decision Date:</th>
                                <td><?php echo Helper::formatDate($proposal['decision_date']); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <hr>
                
                <h6>Scope Summary</h6>
                <div class="mb-4">
                    <?php echo nl2br($proposal['scope_summary'] ?? 'No scope summary provided.'); ?>
                </div>
                
                <h6>Pricing Details</h6>
                <div class="mb-4">
                    <?php 
                    $pricing = json_decode($proposal['pricing_details'] ?? '{}', true);
                    if (!empty($pricing)) {
                        echo '<pre class="bg-light p-3 rounded">' . json_encode($pricing, JSON_PRETTY_PRINT) . '</pre>';
                    } else {
                        echo 'No pricing details available.';
                    }
                    ?>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="/proposals" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to List
                    </a>
                    <div>
                        <button class="btn btn-success me-2">
                            <i class="fas fa-check me-1"></i> Mark as Won
                        </button>
                        <button class="btn btn-danger">
                            <i class="fas fa-times me-1"></i> Mark as Lost
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
