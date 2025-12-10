<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Pricing Configuration</h5>
                <div>
                    <button class="btn btn-primary btn-sm" onclick="addPriceItem()">
                        <i class="fas fa-plus me-1"></i>Add Item
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Item Name</th>
                                <th>Code</th>
                                <th>IDR Price</th>
                                <th>USD Price</th>
                                <th>EUR Price</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Sample pricing data
                            $pricingItems = [
                                ['id' => 1, 'name' => 'Junior Penetration Tester', 'code' => 'JUNIOR_PENTESTER', 'idr' => 1500000, 'usd' => 300, 'eur' => 275, 'category' => 'personnel', 'status' => 'active'],
                                ['id' => 2, 'name' => 'Senior Penetration Tester', 'code' => 'SENIOR_PENTESTER', 'idr' => 2500000, 'usd' => 500, 'eur' => 450, 'category' => 'personnel', 'status' => 'active'],
                                ['id' => 3, 'name' => 'Administration Fee', 'code' => 'ADMIN_FEE', 'idr' => 1500000, 'usd' => 300, 'eur' => 275, 'category' => 'fee', 'status' => 'active'],
                                ['id' => 4, 'name' => 'Onsite Daily Charge', 'code' => 'ONSITE_DAILY', 'idr' => 500000, 'usd' => 100, 'eur' => 90, 'category' => 'fee', 'status' => 'active'],
                                ['id' => 5, 'name' => 'Burp Suite License', 'code' => 'BURP_SUITE', 'idr' => 50000, 'usd' => 10, 'eur' => 9, 'category' => 'tool', 'status' => 'active'],
                                ['id' => 6, 'name' => 'Nessus Pro License', 'code' => 'NESSUS_PRO', 'idr' => 100000, 'usd' => 20, 'eur' => 18, 'category' => 'tool', 'status' => 'active']
                            ];
                            
                            foreach ($pricingItems as $item):
                            ?>
                            <tr>
                                <td><?php echo $item['name']; ?></td>
                                <td><code><?php echo $item['code']; ?></code></td>
                                <td>Rp <?php echo number_format($item['idr'], 0, ',', '.'); ?></td>
                                <td>$<?php echo number_format($item['usd'], 2); ?></td>
                                <td>€<?php echo number_format($item['eur'], 2); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        switch($item['category']) {
                                            case 'personnel': echo 'primary'; break;
                                            case 'tool': echo 'info'; break;
                                            case 'fee': echo 'warning'; break;
                                            default: echo 'secondary';
                                        }
                                    ?>">
                                        <?php echo ucfirst($item['category']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success">Active</span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary me-1" onclick="editPriceItem(<?php echo $item['id']; ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deletePriceItem(<?php echo $item['id']; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Exchange Rates</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">IDR to USD</label>
                    <div class="input-group">
                        <span class="input-group-text">1 IDR =</span>
                        <input type="text" class="form-control" value="0.000064" readonly>
                        <span class="input-group-text">USD</span>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">IDR to EUR</label>
                    <div class="input-group">
                        <span class="input-group-text">1 IDR =</span>
                        <input type="text" class="form-control" value="0.000059" readonly>
                        <span class="input-group-text">EUR</span>
                    </div>
                </div>
                
                <div class="alert alert-info">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        Exchange rates are updated monthly. Contact finance for rate changes.
                    </small>
                </div>
                
                <button class="btn btn-outline-primary w-100" onclick="updateExchangeRates()">
                    <i class="fas fa-sync me-1"></i> Update Exchange Rates
                </button>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-success" onclick="exportPricing()">
                        <i class="fas fa-file-export me-1"></i> Export to CSV
                    </button>
                    <button class="btn btn-outline-warning" onclick="importPricing()">
                        <i class="fas fa-file-import me-1"></i> Import from CSV
                    </button>
                    <button class="btn btn-outline-info" onclick="viewPriceHistory()">
                        <i class="fas fa-history me-1"></i> View Price History
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function addPriceItem() {
    alert('Add new price item form would open here.');
}

function editPriceItem(id) {
    alert('Editing price item ID: ' + id);
}

function deletePriceItem(id) {
    if (confirm('Are you sure you want to delete this price item?')) {
        alert('Price item deleted (this is a demo).');
    }
}

function updateExchangeRates() {
    alert('Fetching latest exchange rates... (this is a demo)');
}

function exportPricing() {
    alert('Exporting pricing data to CSV...');
}

function importPricing() {
    alert('Import pricing data from CSV file...');
}

function viewPriceHistory() {
    alert('Showing price change history...');
}
</script>
