<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    body {
        background-color: #f3f4f6;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #1f2937;
    }
    .emp-container { max-width: 1200px; margin: 30px auto; padding: 0 15px; }
    .emp-card { background: #ffffff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06); overflow: hidden; }
    .emp-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 24px; border-bottom: 1px solid #e5e7eb; }
    .emp-header h1 { margin: 0; font-size: 1.5rem; font-weight: 700; color: #111827; }
    .emp-body { padding: 20px 24px; overflow-x: auto; }
    .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; font-size: 0.9rem; font-weight: 500; }
    .alert-success { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
    .alert-error { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .emp-table { width: 100%; border-collapse: collapse; font-size: 0.92rem; }
    .emp-table thead th { background-color: #1f2937; color: #ffffff; text-align: left; padding: 12px 14px; font-weight: 600; white-space: nowrap; }
    .emp-table tbody td { padding: 12px 14px; border-bottom: 1px solid #e5e7eb; white-space: nowrap; }
    .emp-table tbody tr:nth-child(even) { background-color: #f9fafb; }
    .emp-table tbody tr:hover { background-color: #eef2ff; }
    .btn-custom { display: inline-block; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-weight: 500; font-size: 0.875rem; border: none; cursor: pointer; font-family: inherit; transition: opacity 0.2s ease; }
    .btn-custom:hover { opacity: 0.88; }
    .btn-add { background-color: #10b981; color: #ffffff; }
    .btn-edit { background-color: #3b82f6; color: #ffffff; padding: 5px 10px; font-size: 0.8rem; }
    .btn-delete { background-color: #ef4444; color: #ffffff; padding: 5px 10px; font-size: 0.8rem; margin-left: 4px; }
    .delete-form { display: inline; }
    .empty-row { text-align: center; color: #6b7280; padding: 24px !important; }
</style>

<div class="emp-container">
    <div class="emp-card">
        <div class="emp-header">
            <h1>Employee List</h1>
            <a href="<?= base_url('employees/create') ?>" class="btn-custom btn-add">+ Add Employee</a>
        </div>
        <div class="emp-body">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <table class="emp-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Designation</th>
                        <th>Salary</th>
                        <th>Access Level</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (! empty($employees)): ?>
                        <?php foreach ($employees as $employee): ?>
                            <tr>
                                <td><?= esc($employee['id']) ?></td>
                                <td><strong><?= esc($employee['name']) ?></strong></td>
                                <td><?= esc($employee['email']) ?></td>
                                <td><?= esc($employee['phone']) ?></td>
                                <td><?= esc($employee['designation']) ?></td>
                                <td><?= number_format((float) $employee['salary'], 2) ?></td>
                                <td><?= esc($employee['access_level']) ?></td>
                                <td><?= esc($employee['status']) ?></td>
                                <td><?= esc($employee['created_at']) ?></td>
                                <td>
                                    <a href="<?= base_url('employees/edit/' . $employee['id']) ?>" class="btn-custom btn-edit">Edit</a>
                                    <form action="<?= base_url('employees/delete/' . $employee['id']) ?>" method="post" class="delete-form" onsubmit="return confirm('Delete this employee?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-custom btn-delete">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="empty-row">No employees found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
