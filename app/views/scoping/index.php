<style>
.calculator-container {
    max-width: 1200px;
    margin: 0 auto;
}

.calc-section {
    background: white;
    border-radius: 10px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.calc-header {
    border-bottom: 2px solid #3498db;
    padding-bottom: 0.5rem;
    margin-bottom: 1.5rem;
}

.price-display {
    font-size: 2rem;
    font-weight: bold;
    color: #2c3e50;
    text-align: center;
    margin: 1rem 0;
}

.currency-selector {
    max-width: 200px;
}

.iot-badge {
    background-color: #9b59b6;
    color: white;
}

.scada-badge {
    background-color: #16a085;
    color: white;
}
</style>

<div class="calculator-container">
    <div class="calc-section">
        <div class="calc-header">
            <h4 class="mb-0">VAPT Scoping Calculator</h4>
            <p class="text-muted mb-0">Estimate effort and pricing for security testing engagements</p>
        </div>
        
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Project Name</label>
                    <input type="text" class="form-control" placeholder="Enter project name">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Currency</label>
                    <select class="form-select currency-selector">
                        <option value="IDR" selected>Indonesian Rupiah (IDR)</option>
                        <option value="USD">US Dollar (USD)</option>
                        <option value="EUR">Euro (EUR)</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="price-display">
            Estimated Total: <span id="totalPrice">Rp 0</span>
        </div>
    </div>
    
    <!-- Web/Mobile Applications -->
    <div class="calc-section">
        <h5>Web & Mobile Applications</h5>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Number of Applications</label>
                    <input type="number" class="form-control" id="appCount" value="1" min="0">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Complexity Level</label>
                    <select class="form-select" id="appComplexity">
                        <option value="1">Low (Simple CRUD)</option>
                        <option value="2" selected>Medium (Standard)</option>
                        <option value="3">High (Complex)</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <!-- IoT Devices -->
    <div class="calc-section">
        <h5>
            <span class="badge iot-badge me-2">IoT</span>
            IoT Infrastructure
        </h5>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Number of IoT Devices</label>
                    <input type="number" class="form-control" id="iotCount" value="0" min="0">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Physical Access Required?</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="physicalAccess">
                        <label class="form-check-label" for="physicalAccess">
                            Yes, physical access testing needed
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- SCADA/ICS Systems -->
    <div class="calc-section">
        <h5>
            <span class="badge scada-badge me-2">SCADA</span>
            SCADA/ICS Systems
        </h5>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Number of SCADA Systems</label>
                    <input type="number" class="form-control" id="scadaCount" value="0" min="0">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Criticality Level</label>
                    <select class="form-select" id="scadaCriticality">
                        <option value="1">Low (Monitoring)</option>
                        <option value="2" selected>Medium (Control)</option>
                        <option value="3">High (Safety-critical)</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Network Infrastructure -->
    <div class="calc-section">
        <h5>Network Infrastructure</h5>
        <div class="row">
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Servers</label>
                    <input type="number" class="form-control" id="serverCount" value="0" min="0">
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Network Devices</label>
                    <input type="number" class="form-control" id="networkDeviceCount" value="0" min="0">
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Workstations</label>
                    <input type="number" class="form-control" id="workstationCount" value="0" min="0">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Resource Estimation -->
    <div class="calc-section">
        <h5>Resource Estimation</h5>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Junior Pentester Days</label>
                    <input type="number" class="form-control" id="juniorDays" value="0" min="0" step="0.5">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Senior Pentester Days</label>
                    <input type="number" class="form-control" id="seniorDays" value="0" min="0" step="0.5">
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Burp Suite License Days</label>
                    <input type="number" class="form-control" id="burpDays" value="0" min="0" step="0.5">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Nessus Pro License Days</label>
                    <input type="number" class="form-control" id="nessusDays" value="0" min="0" step="0.5">
                </div>
            </div>
        </div>
        
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="onsiteRequired">
            <label class="form-check-label" for="onsiteRequired">
                Onsite testing required
            </label>
        </div>
        
        <div class="row" id="onsiteDaysContainer" style="display: none;">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Onsite Days Required</label>
                    <input type="number" class="form-control" id="onsiteDays" value="0" min="0" step="0.5">
                </div>
            </div>
        </div>
    </div>
    
    <div class="calc-section">
        <div class="d-flex justify-content-between">
            <button class="btn btn-secondary" onclick="resetCalculator()">
                <i class="fas fa-redo me-1"></i> Reset
            </button>
            <button class="btn btn-primary" onclick="calculatePrice()">
                <i class="fas fa-calculator me-1"></i> Calculate
            </button>
            <button class="btn btn-success" onclick="saveEstimate()">
                <i class="fas fa-save me-1"></i> Save Estimate
            </button>
        </div>
    </div>
</div>

<script>
// Pricing configuration (IDR)
const PRICES = {
    junior: 1500000,
    senior: 2500000,
    admin: 1500000,
    onsite: 500000,
    burp: 50000,
    nessus: 100000
};

function calculatePrice() {
    // Get values
    const appCount = parseInt(document.getElementById('appCount').value) || 0;
    const appComplexity = parseInt(document.getElementById('appComplexity').value) || 2;
    const iotCount = parseInt(document.getElementById('iotCount').value) || 0;
    const scadaCount = parseInt(document.getElementById('scadaCount').value) || 0;
    const scadaCriticality = parseInt(document.getElementById('scadaCriticality').value) || 2;
    const serverCount = parseInt(document.getElementById('serverCount').value) || 0;
    const networkDeviceCount = parseInt(document.getElementById('networkDeviceCount').value) || 0;
    const workstationCount = parseInt(document.getElementById('workstationCount').value) || 0;
    const juniorDays = parseFloat(document.getElementById('juniorDays').value) || 0;
    const seniorDays = parseFloat(document.getElementById('seniorDays').value) || 0;
    const burpDays = parseFloat(document.getElementById('burpDays').value) || 0;
    const nessusDays = parseFloat(document.getElementById('nessusDays').value) || 0;
    const onsiteRequired = document.getElementById('onsiteRequired').checked;
    const onsiteDays = onsiteRequired ? (parseFloat(document.getElementById('onsiteDays').value) || 0) : 0;
    
    // Calculate based on scope
    let estimatedJuniorDays = juniorDays;
    let estimatedSeniorDays = seniorDays;
    
    // Auto-estimate if not manually set
    if (juniorDays === 0 && seniorDays === 0) {
        estimatedJuniorDays = Math.max(1, appCount * 0.5 + iotCount * 0.3 + scadaCount * 0.8);
        estimatedSeniorDays = Math.max(1, appCount * 1.5 * (appComplexity/2) + iotCount * 1.2 + scadaCount * 2 * (scadaCriticality/2));
        
        // Add network infrastructure
        const networkTargets = serverCount + networkDeviceCount + workstationCount;
        estimatedJuniorDays += networkTargets * 0.1;
        estimatedSeniorDays += networkTargets * 0.2;
        
        // Update display
        document.getElementById('juniorDays').value = Math.ceil(estimatedJuniorDays);
        document.getElementById('seniorDays').value = Math.ceil(estimatedSeniorDays);
        document.getElementById('burpDays').value = Math.ceil(estimatedSeniorDays);
        document.getElementById('nessusDays').value = Math.ceil(estimatedSeniorDays);
        
        if (onsiteRequired) {
            document.getElementById('onsiteDays').value = Math.ceil(estimatedSeniorDays);
        }
    }
    
    // Calculate total
    let total = 0;
    total += estimatedJuniorDays * PRICES.junior;
    total += estimatedSeniorDays * PRICES.senior;
    total += PRICES.admin; // Administration fee
    total += burpDays * PRICES.burp;
    total += nessusDays * PRICES.nessus;
    total += onsiteDays * PRICES.onsite;
    
    // Get currency
    const currency = document.querySelector('.currency-selector').value;
    
    // Format based on currency
    let formattedTotal;
    if (currency === 'IDR') {
        formattedTotal = 'Rp ' + total.toLocaleString('id-ID');
    } else if (currency === 'USD') {
        const usdTotal = total * 0.000064; // Approx conversion rate
        formattedTotal = '$' + usdTotal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    } else {
        const eurTotal = total * 0.000059; // Approx conversion rate
        formattedTotal = '€' + eurTotal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }
    
    document.getElementById('totalPrice').textContent = formattedTotal;
}

function resetCalculator() {
    document.getElementById('appCount').value = 1;
    document.getElementById('appComplexity').value = 2;
    document.getElementById('iotCount').value = 0;
    document.getElementById('scadaCount').value = 0;
    document.getElementById('scadaCriticality').value = 2;
    document.getElementById('serverCount').value = 0;
    document.getElementById('networkDeviceCount').value = 0;
    document.getElementById('workstationCount').value = 0;
    document.getElementById('juniorDays').value = 0;
    document.getElementById('seniorDays').value = 0;
    document.getElementById('burpDays').value = 0;
    document.getElementById('nessusDays').value = 0;
    document.getElementById('onsiteRequired').checked = false;
    document.getElementById('onsiteDays').value = 0;
    document.getElementById('onsiteDaysContainer').style.display = 'none';
    document.getElementById('totalPrice').textContent = 'Rp 0';
}

function saveEstimate() {
    const projectName = document.querySelector('input[placeholder="Enter project name"]').value || 'Unnamed Project';
    const total = document.getElementById('totalPrice').textContent;
    
    alert(`Estimate saved!\n\nProject: ${projectName}\nTotal: ${total}\n\nThis estimate can now be used to create a proposal.`);
}

// Toggle onsite days visibility
document.getElementById('onsiteRequired').addEventListener('change', function() {
    const container = document.getElementById('onsiteDaysContainer');
    if (this.checked) {
        container.style.display = 'block';
    } else {
        container.style.display = 'none';
        document.getElementById('onsiteDays').value = 0;
    }
});

// Auto-calculate when inputs change
document.querySelectorAll('input, select').forEach(element => {
    element.addEventListener('change', calculatePrice);
});

// Initial calculation
calculatePrice();
</script>
