<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Test - VAPT System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .test-result {
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .error {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h1 class="mb-4">VAPT System API Test</h1>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Test 1: Basic API Test Endpoint</h5>
            </div>
            <div class="card-body">
                <button class="btn btn-primary" onclick="testApi()">Test API Endpoint</button>
                <div id="test1Result" class="test-result mt-3"></div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Test 2: Submit Questionnaire</h5>
            </div>
            <div class="card-body">
                <form id="testForm">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Company Name</label>
                            <input type="text" class="form-control" name="company_name" value="Test Company Ltd" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact Person</label>
                            <input type="text" class="form-control" name="contact_person" value="John Smith" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="test@company.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone" value="+62123456789">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">Submit Test Data</button>
                </form>
                <div id="test2Result" class="test-result mt-3"></div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Test 3: Check Database</h5>
            </div>
            <div class="card-body">
                <button class="btn btn-info" onclick="checkDatabase()">Check Submissions</button>
                <div id="test3Result" class="test-result mt-3"></div>
            </div>
        </div>
    </div>
    
    <script>
    function testApi() {
        const resultDiv = document.getElementById('test1Result');
        resultDiv.innerHTML = 'Testing...';
        resultDiv.className = 'test-result';
        
        fetch('/api/test')
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                resultDiv.innerHTML = `
                    <strong>✓ Success!</strong><br>
                    <pre>${JSON.stringify(data, null, 2)}</pre>
                `;
                resultDiv.className = 'test-result success';
            })
            .catch(error => {
                resultDiv.innerHTML = `
                    <strong>✗ Error:</strong> ${error.message}<br>
                    <small>Check browser console for details</small>
                `;
                resultDiv.className = 'test-result error';
                console.error('Test failed:', error);
            });
    }
    
    document.getElementById('testForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const resultDiv = document.getElementById('test2Result');
        resultDiv.innerHTML = 'Submitting...';
        resultDiv.className = 'test-result';
        
        const formData = new FormData(this);
        const data = {};
        for (let [key, value] of formData.entries()) {
            data[key] = value;
        }
        
        // Add additional test data
        data.scope = ['web', 'network'];
        data.methodology = 'blackbox';
        data.timeline = 'Within 2 weeks';
        
        fetch('/api/questionnaire/submit', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            const contentType = response.headers.get("content-type");
            if (!contentType || !contentType.includes("application/json")) {
                return response.text().then(text => {
                    throw new Error(`Expected JSON, got: ${text.substring(0, 100)}...`);
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                resultDiv.innerHTML = `
                    <strong>✓ Submission Successful!</strong><br>
                    Message: ${data.message}<br>
                    Reference ID: ${data.reference_id}<br>
                    Submission ID: ${data.submission_id}<br>
                    <a href="/questionnaire" class="btn btn-sm btn-primary mt-2">View in System</a>
                `;
                resultDiv.className = 'test-result success';
            } else {
                resultDiv.innerHTML = `
                    <strong>✗ Submission Failed</strong><br>
                    Error: ${data.message}<br>
                    ${data.error ? `Details: ${data.error}` : ''}
                `;
                resultDiv.className = 'test-result error';
            }
        })
        .catch(error => {
            resultDiv.innerHTML = `
                <strong>✗ Error:</strong> ${error.message}<br>
                <small>Check browser console for details</small>
            `;
            resultDiv.className = 'test-result error';
            console.error('Submission failed:', error);
        });
    });
    
    function checkDatabase() {
        const resultDiv = document.getElementById('test3Result');
        resultDiv.innerHTML = 'Checking...';
        resultDiv.className = 'test-result';
        
        // Simple check by trying to get submission #1
        fetch('/api/questionnaire/get/1')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const submission = data.data;
                    const details = JSON.parse(submission.submission_data);
                    
                    resultDiv.innerHTML = `
                        <strong>✓ Database Check Successful!</strong><br>
                        Found submission ID: ${submission.id}<br>
                        Company: ${details.company_name}<br>
                        Status: ${submission.status}<br>
                        Submitted: ${submission.submitted_at}
                    `;
                    resultDiv.className = 'test-result success';
                } else {
                    resultDiv.innerHTML = `
                        <strong>⚠️ No submissions found</strong><br>
                        Message: ${data.message}<br>
                        Try submitting a test first.
                    `;
                    resultDiv.className = 'test-result';
                }
            })
            .catch(error => {
                resultDiv.innerHTML = `
                    <strong>✗ Database Check Failed</strong><br>
                    Error: ${error.message}
                `;
                resultDiv.className = 'test-result error';
            });
    }
    
    // Test the API on page load
    document.addEventListener('DOMContentLoaded', testApi);
    </script>
</body>
</html>
