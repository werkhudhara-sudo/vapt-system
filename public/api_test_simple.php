<!DOCTYPE html>
<html>
<head>
    <title>API Test - VAPT System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h1>API Test Page</h1>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Test 1: Basic API Endpoint</h5>
            </div>
            <div class="card-body">
                <button class="btn btn-primary" onclick="testBasicAPI()">Test /api/test</button>
                <div id="result1" class="mt-3"></div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Test 2: Submit Questionnaire</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Test Data</label>
                    <textarea class="form-control" rows="5" id="testData">
{
    "company_name": "Test Company",
    "contact_person": "John Doe",
    "email": "test@example.com",
    "phone": "+62123456789",
    "scope": ["web", "network"]
}
                    </textarea>
                </div>
                <button class="btn btn-success" onclick="testSubmitAPI()">Submit Test Data</button>
                <div id="result2" class="mt-3"></div>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="/dashboard" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
    
    <script>
    function testBasicAPI() {
        const resultDiv = document.getElementById('result1');
        resultDiv.innerHTML = '<div class="alert alert-info">Testing...</div>';
        
        fetch('/api/test')
            .then(response => response.json())
            .then(data => {
                resultDiv.innerHTML = `
                    <div class="alert alert-success">
                        <h5>✓ Success!</h5>
                        <pre>${JSON.stringify(data, null, 2)}</pre>
                    </div>
                `;
            })
            .catch(error => {
                resultDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <h5>✗ Error</h5>
                        <p>${error.message}</p>
                    </div>
                `;
                console.error(error);
            });
    }
    
    function testSubmitAPI() {
        const resultDiv = document.getElementById('result2');
        resultDiv.innerHTML = '<div class="alert alert-info">Submitting...</div>';
        
        const testData = JSON.parse(document.getElementById('testData').value);
        
        fetch('/api/questionnaire/submit', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(testData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                resultDiv.innerHTML = `
                    <div class="alert alert-success">
                        <h5>✓ Submission Successful!</h5>
                        <p>${data.message}</p>
                        <p>Reference ID: ${data.reference_id}</p>
                        <p>ID: ${data.id}</p>
                    </div>
                `;
            } else {
                resultDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <h5>✗ Submission Failed</h5>
                        <p>${data.message}</p>
                        ${data.error ? `<small>${data.error}</small>` : ''}
                    </div>
                `;
            }
        })
        .catch(error => {
            resultDiv.innerHTML = `
                <div class="alert alert-danger">
                    <h5>✗ Error</h5>
                    <p>${error.message}</p>
                </div>
            `;
            console.error(error);
        });
    }
    
    // Test basic API on page load
    document.addEventListener('DOMContentLoaded', testBasicAPI);
    </script>
</body>
</html>
