<?php
// Test the questionnaire submission API
require_once '/var/www/vapt-system/app/config/config.php';
require_once '/var/www/vapt-system/app/lib/Database.php';

echo "<h2>Questionnaire API Test</h2>";

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
    
    echo "✓ Database connection successful<br><br>";
    
    // Check if table exists
    $result = $conn->query("SHOW TABLES LIKE 'questionnaire_submissions'");
    if ($result->num_rows > 0) {
        echo "✓ Table 'questionnaire_submissions' exists<br>";
        
        // Count existing submissions
        $countResult = $conn->query("SELECT COUNT(*) as count FROM questionnaire_submissions");
        $row = $countResult->fetch_assoc();
        echo "✓ Existing submissions: " . $row['count'] . "<br>";
    } else {
        echo "✗ Table 'questionnaire_submissions' does not exist<br>";
    }
    
    echo "<br><hr><br>";
    
    // Test API endpoint
    echo "<h3>Test API Submission</h3>";
    echo "<button onclick='testSubmission()' class='btn btn-primary'>Test Submission</button>";
    echo "<div id='testResult' class='mt-3'></div>";
    
    echo "<br><hr><br>";
    
    // Manual test form
    echo "<h3>Manual Test Form</h3>";
    echo "<form id='manualTestForm'>";
    echo "<div class='mb-3'>";
    echo "<label class='form-label'>Company Name</label>";
    echo "<input type='text' name='company_name' class='form-control' value='Test Company' required>";
    echo "</div>";
    echo "<div class='mb-3'>";
    echo "<label class='form-label'>Contact Person</label>";
    echo "<input type='text' name='contact_person' class='form-control' value='John Doe' required>";
    echo "</div>";
    echo "<div class='mb-3'>";
    echo "<label class='form-label'>Email</label>";
    echo "<input type='email' name='email' class='form-control' value='test@example.com' required>";
    echo "</div>";
    echo "<button type='submit' class='btn btn-success'>Submit Test</button>";
    echo "</form>";
    echo "<div id='manualResult' class='mt-3'></div>";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "<br>";
}
?>

<script>
function testSubmission() {
    const testData = {
        company_name: "Test Corporation",
        contact_person: "Jane Smith",
        email: "jane@testcorp.com",
        phone: "+62123456789",
        address: "Jakarta, Indonesia",
        scope: ["web", "mobile"],
        methodology: "blackbox",
        requirements: "Test requirements",
        timeline: "Within 2 weeks"
    };
    
    fetch('/api/questionnaire/submit', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(testData)
    })
    .then(response => response.json())
    .then(data => {
        const resultDiv = document.getElementById('testResult');
        if (data.success) {
            resultDiv.innerHTML = `<div class="alert alert-success">
                <h5>✓ Test Successful!</h5>
                <p>Message: ${data.message}</p>
                <p>Reference ID: ${data.reference_id}</p>
                <p>Submission ID: ${data.submission_id}</p>
            </div>`;
        } else {
            resultDiv.innerHTML = `<div class="alert alert-danger">
                <h5>✗ Test Failed</h5>
                <p>Error: ${data.message}</p>
                ${data.debug ? `<small>${data.debug}</small>` : ''}
            </div>`;
        }
    })
    .catch(error => {
        document.getElementById('testResult').innerHTML = `<div class="alert alert-danger">
            <h5>✗ Network Error</h5>
            <p>${error}</p>
        </div>`;
    });
}

document.getElementById('manualTestForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = {};
    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }
    
    // Add some additional test data
    data.scope = ["web", "network"];
    data.methodology = "greybox";
    
    fetch('/api/questionnaire/submit', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        const resultDiv = document.getElementById('manualResult');
        if (data.success) {
            resultDiv.innerHTML = `<div class="alert alert-success">
                <h5>✓ Submission Successful!</h5>
                <p>${data.message}</p>
                <p>Reference ID: ${data.reference_id}</p>
                <a href="/questionnaire" class="btn btn-sm btn-primary mt-2">View in Questionnaire Page</a>
            </div>`;
        } else {
            resultDiv.innerHTML = `<div class="alert alert-danger">
                <h5>✗ Submission Failed</h5>
                <p>${data.message}</p>
            </div>`;
        }
    })
    .catch(error => {
        document.getElementById('manualResult').innerHTML = `<div class="alert alert-danger">
            <h5>✗ Network Error</h5>
            <p>${error}</p>
        </div>`;
    });
});
</script>

<style>
.alert { margin-top: 10px; }
</style>
