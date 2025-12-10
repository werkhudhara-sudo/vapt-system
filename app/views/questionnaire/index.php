<?php
// This is the updated view for questionnaire submissions

// Get submissions from database
$submissions = [];
try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
    
    $sql = "SELECT qs.*, c.company_name as client_company 
            FROM questionnaire_submissions qs 
            LEFT JOIN clients c ON qs.client_id = c.id 
            ORDER BY qs.submitted_at DESC 
            LIMIT 50";
    
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $submissions[] = $row;
        }
    }
} catch (Exception $e) {
    error_log("Error loading submissions: " . $e->getMessage());
}
?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Questionnaire Submissions</h5>
                <div>
                    <span class="badge bg-primary">Total: <?php echo count($submissions); ?></span>
                </div>
            </div>
            <div class="card-body">
                <?php if (empty($submissions)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                    <h5>No submissions yet</h5>
                    <p class="text-muted">When clients submit the questionnaire, they will appear here.</p>
                    <a href="/questionnaire.html" target="_blank" class="btn btn-primary">View Questionnaire Form</a>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Company</th>
                                <th>Contact</th>
                                <th>Scope</th>
                                <th>Submitted</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($submissions as $submission): 
                                $data = json_decode($submission['submission_data'], true);
                                $scope = is_array($data['scope'] ?? []) ? implode(', ', $data['scope']) : $data['scope'] ?? '';
                            ?>
                            <tr>
                                <td>Q-<?php echo str_pad($submission['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                <td><?php echo htmlspecialchars($data['company_name'] ?? 'N/A'); ?></td>
                                <td>
                                    <div><?php echo htmlspecialchars($data['contact_person'] ?? 'N/A'); ?></div>
                                    <small class="text-muted"><?php echo htmlspecialchars($data['email'] ?? ''); ?></small>
                                </td>
                                <td>
                                    <small><?php echo htmlspecialchars(substr($scope, 0, 30)); ?><?php echo strlen($scope) > 30 ? '...' : ''; ?></small>
                                </td>
                                <td>
                                    <?php echo Helper::formatDate($submission['submitted_at'], 'd M Y'); ?><br>
                                    <small class="text-muted"><?php echo Helper::formatDate($submission['submitted_at'], 'H:i'); ?></small>
                                </td>
                                <td>
                                    <?php
                                    $statusColors = [
                                        'new' => 'warning',
                                        'reviewed' => 'info',
                                        'converted' => 'success',
                                        'rejected' => 'danger'
                                    ];
                                    $color = $statusColors[$submission['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $color; ?>">
                                        <?php echo ucfirst($submission['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" onclick="viewSubmission(<?php echo $submission['id']; ?>)">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <?php if ($submission['status'] == 'new'): ?>
                                    <button class="btn btn-sm btn-outline-success" onclick="convertToProposal(<?php echo $submission['id']; ?>)">
                                        <i class="fas fa-file-contract"></i> Convert
                                    </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">External Questionnaire</h5>
            </div>
            <div class="card-body">
                <p>Share this link with potential clients to collect scoping information:</p>
                <div class="input-group mb-3">
                    <input type="text" class="form-control" id="questionnaireUrl" 
                           value="http://<?php echo $_SERVER['HTTP_HOST']; ?>/questionnaire.html" readonly>
                    <button class="btn btn-outline-secondary" onclick="copyToClipboard('questionnaireUrl')">
                        <i class="fas fa-copy"></i>
                    </button>
                </div>
                
                <div class="alert alert-info">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        Submissions will appear here for review and proposal creation.
                    </small>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="/questionnaire.html" target="_blank" class="btn btn-primary">
                        <i class="fas fa-external-link-alt me-1"></i> View Questionnaire
                    </a>
                    <a href="/test_api.php" class="btn btn-outline-secondary">
                        <i class="fas fa-vial me-1"></i> Test API
                    </a>
                </div>
                
                <hr>
                
                <h6>Submission Statistics</h6>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="p-2 border rounded">
                            <div class="h4 mb-0"><?php echo count($submissions); ?></div>
                            <small class="text-muted">Total</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 border rounded">
                            <div class="h4 mb-0">
                                <?php 
                                $newCount = 0;
                                foreach ($submissions as $s) {
                                    if ($s['status'] == 'new') $newCount++;
                                }
                                echo $newCount;
                                ?>
                            </div>
                            <small class="text-muted">New</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for viewing submission details -->
<div class="modal fade" id="submissionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Submission Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="submissionDetails">
                Loading...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="convertCurrentToProposal()">Convert to Proposal</button>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(elementId) {
    const element = document.getElementById(elementId);
    element.select();
    document.execCommand('copy');
    
    const button = element.nextElementSibling;
    const originalHtml = button.innerHTML;
    button.innerHTML = '<i class="fas fa-check"></i> Copied!';
    button.classList.add('btn-success');
    button.classList.remove('btn-outline-secondary');
    
    setTimeout(() => {
        button.innerHTML = originalHtml;
        button.classList.remove('btn-success');
        button.classList.add('btn-outline-secondary');
    }, 2000);
}

let currentSubmissionId = null;

function viewSubmission(id) {
    currentSubmissionId = id;
    
    fetch(`/api/questionnaire/get/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const submission = data.data;
                const details = JSON.parse(submission.submission_data);
                
                let html = `
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Company Information</h6>
                            <table class="table table-sm">
                                <tr><th>Company:</th><td>${details.company_name || 'N/A'}</td></tr>
                                <tr><th>Contact:</th><td>${details.contact_person || 'N/A'}</td></tr>
                                <tr><th>Email:</th><td>${details.email || 'N/A'}</td></tr>
                                <tr><th>Phone:</th><td>${details.phone || 'N/A'}</td></tr>
                                <tr><th>Address:</th><td>${details.address || 'N/A'}</td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Submission Details</h6>
                            <table class="table table-sm">
                                <tr><th>Status:</th><td><span class="badge bg-${submission.status === 'new' ? 'warning' : 'success'}">${submission.status}</span></td></tr>
                                <tr><th>Submitted:</th><td>${new Date(submission.submitted_at).toLocaleString()}</td></tr>
                                <tr><th>Source:</th><td>${submission.source}</td></tr>
                                <tr><th>Reference ID:</th><td>Q-${submission.id.toString().padStart(6, '0')}</td></tr>
                            </table>
                        </div>
                    </div>
                    
                    <h6 class="mt-3">Scope & Requirements</h6>
                    <div class="mb-3">
                        <strong>Scope:</strong> ${Array.isArray(details.scope) ? details.scope.join(', ') : details.scope || 'Not specified'}<br>
                        <strong>Methodology:</strong> ${details.methodology || 'Not specified'}<br>
                        <strong>Timeline:</strong> ${details.timeline || 'Not specified'}
                    </div>
                    
                    ${details.requirements ? `
                    <h6>Special Requirements</h6>
                    <div class="alert alert-info">
                        ${details.requirements}
                    </div>
                    ` : ''}
                    
                    <h6>Raw Data</h6>
                    <pre class="bg-light p-3 rounded" style="font-size: 0.8rem;">${JSON.stringify(details, null, 2)}</pre>
                `;
                
                document.getElementById('submissionDetails').innerHTML = html;
            } else {
                document.getElementById('submissionDetails').innerHTML = `
                    <div class="alert alert-danger">
                        Error loading submission: ${data.message}
                    </div>
                `;
            }
        })
        .catch(error => {
            document.getElementById('submissionDetails').innerHTML = `
                <div class="alert alert-danger">
                    Network error: ${error}
                </div>
            `;
        });
    
    const modal = new bootstrap.Modal(document.getElementById('submissionModal'));
    modal.show();
}

function convertToProposal(id) {
    if (confirm('Convert this questionnaire submission to a proposal?')) {
        // In a real implementation, this would redirect to proposal creation with pre-filled data
        alert('Redirecting to proposal creation with pre-filled data...');
        window.location.href = `/proposals/create?from_questionnaire=${id}`;
    }
}

function convertCurrentToProposal() {
    if (currentSubmissionId) {
        convertToProposal(currentSubmissionId);
    }
}

// Add API endpoint for getting submission details
// This would need to be added to the ApiController
document.addEventListener('DOMContentLoaded', function() {
    // Check if API endpoint exists
    fetch('/api/questionnaire/get/1')
        .then(response => {
            if (!response.ok) {
                console.log('API endpoint /api/questionnaire/get/{id} not implemented yet');
            }
        })
        .catch(() => {});
});
</script>

<style>
.table th {
    font-weight: 600;
    background-color: #f8f9fa;
}
.modal-body pre {
    max-height: 300px;
    overflow-y: auto;
}
</style>
