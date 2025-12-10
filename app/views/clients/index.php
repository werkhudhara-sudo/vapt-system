<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Clients</h5>
        <div>
            <a href="/clients/create" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Add Client
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>Company Name</th>
                        <th>Contact Person</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Country</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Sample data - in real app, this would come from database
                    $clients = [
                        ['id' => 1, 'company_name' => 'ABC Corporation', 'contact_person' => 'John Doe', 'email' => 'john@abccorp.com', 'phone' => '+62123456789', 'country' => 'Indonesia', 'created_at' => '2024-01-15'],
                        ['id' => 2, 'company_name' => 'Global Tech Inc', 'contact_person' => 'Jane Smith', 'email' => 'jane@globaltech.com', 'phone' => '+1-234-567-8900', 'country' => 'USA', 'created_at' => '2024-01-20']
                    ];
                    
                    foreach ($clients as $client):
                    ?>
                    <tr>
                        <td><?php echo $client['company_name']; ?></td>
                        <td><?php echo $client['contact_person']; ?></td>
                        <td><?php echo $client['email']; ?></td>
                        <td><?php echo $client['phone']; ?></td>
                        <td>
                            <span class="badge bg-info"><?php echo $client['country']; ?></span>
                        </td>
                        <td><?php echo Helper::formatDate($client['created_at']); ?></td>
                        <td>
                            <a href="/clients/view/<?php echo $client['id']; ?>" class="btn btn-sm btn-outline-primary me-1">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="/clients/edit/<?php echo $client['id']; ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
