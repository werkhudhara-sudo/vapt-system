<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Create New Proposal</h5>
            </div>
            <div class="card-body">
                <form id="proposalForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Proposal Number</label>
                                <input type="text" class="form-control" value="<?php echo Helper::generateProposalNumber(); ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Client</label>
                                <select class="form-select" required>
                                    <option value="">Select Client</option>
                                    <option value="1">ABC Corporation</option>
                                    <option value="2">Global Tech Inc</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Proposal Title</label>
                        <input type="text" class="form-control" placeholder="Enter proposal title" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Scope Summary</label>
                        <textarea class="form-control" rows="4" placeholder="Describe the scope of work..."></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Testing Window Start</label>
                                <input type="date" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Testing Window End</label>
                                <input type="date" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Currency</label>
                        <select class="form-select">
                            <option value="IDR" selected>Indonesian Rupiah (IDR)</option>
                            <option value="USD">US Dollar (USD)</option>
                            <option value="EUR">Euro (EUR)</option>
                        </select>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="/proposals" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Create Proposal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('proposalForm').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Proposal created! In a real implementation, this would save to the database.');
    window.location.href = '/proposals';
});
</script>
