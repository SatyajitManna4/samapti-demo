<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$isEdit     = isset($employee);
$formAction = $isEdit ? base_url('employees/update/' . $employee['id']) : base_url('employees/store');
?>

<style>
    body { background-color: #f3f4f6; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; color: #1f2937; }
    .emp-container { max-width: 720px; margin: 30px auto; padding: 0 15px; }
    .emp-card { background: #ffffff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06); overflow: hidden; }
    .emp-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 24px; border-bottom: 1px solid #e5e7eb; }
    .emp-header h1 { margin: 0; font-size: 1.5rem; font-weight: 700; color: #111827; }
    .emp-body { padding: 24px; }
    .alert-error { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 0.9rem; }
    .alert-error ul { margin: 6px 0 0 18px; padding: 0; }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-group { display: flex; flex-direction: column; }
    .form-group.full-width { grid-column: span 2; }
    .form-group label { font-size: 0.875rem; font-weight: 600; margin-bottom: 6px; color: #374151; }
    .form-control { padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; font-family: inherit; }
    .form-control:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15); }
    .form-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px; padding-top: 16px; border-top: 1px solid #e5e7eb; }
    .btn-custom { display: inline-block; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: 500; font-size: 0.9rem; border: none; cursor: pointer; font-family: inherit; }
    .btn-back { background-color: #6b7280; color: #ffffff; }
    .btn-save { background-color: #10b981; color: #ffffff; }
    @media (max-width: 600px) { .form-grid { grid-template-columns: 1fr; } .form-group.full-width { grid-column: span 1; } }
</style>

<div class="emp-container">
    <div class="emp-card">
        <div class="emp-header">
            <h1><?= $isEdit ? 'Edit Employee' : 'Add New Employee' ?></h1>
            <a href="<?= base_url('employees') ?>" class="btn-custom btn-back">&larr; Back to List</a>
        </div>
        <div class="emp-body">
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert-error">
                    <strong>Please fix the following errors:</strong>
                    <ul>
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= $formAction ?>" method="post">
                <?= csrf_field() ?>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?= esc(old('name', $employee['name'] ?? '')) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?= esc(old('email', $employee['email'] ?? '')) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" class="form-control" value="<?= esc(old('phone', $employee['phone'] ?? '')) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="designation">Designation (Position)</label>
                        <input type="text" id="designation" name="designation" class="form-control" value="<?= esc(old('designation', $employee['designation'] ?? '')) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="salary">Salary</label>
                        <input type="number" step="0.01" id="salary" name="salary" class="form-control" value="<?= esc(old('salary', $employee['salary'] ?? '')) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="access_level">Access Level</label>
                        <?php $selectedAccess = old('access_level', $employee['access_level'] ?? 'EMPLOYEE'); ?>
                        <select id="access_level" name="access_level" class="form-control" required>
                            <option value="EMPLOYEE" <?= $selectedAccess === 'EMPLOYEE' ? 'selected' : '' ?>>Employee</option>
                            <option value="MANAGER" <?= $selectedAccess === 'MANAGER' ? 'selected' : '' ?>>Manager</option>
                            <option value="ADMIN" <?= $selectedAccess === 'ADMIN' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label for="status">Status</label>
                        <?php $selectedStatus = old('status', $employee['status'] ?? 'active'); ?>
                        <select id="status" name="status" class="form-control" required>
                            <option value="active" <?= $selectedStatus === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $selectedStatus === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="<?= base_url('employees') ?>" class="btn-custom btn-back">Cancel</a>
                    <button type="submit" class="btn-custom btn-save"><?= $isEdit ? 'Update Employee' : 'Save Employee' ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
