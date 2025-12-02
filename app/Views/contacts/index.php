<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Contacts</h1>
    <a href="<?= site_url('contacts/create'); ?>" class="btn btn-primary">Add New Contact</a>
</div>

<?php if (! empty($contacts) && is_array($contacts)) : ?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th style="width: 60px;">ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th style="width: 160px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $contact): ?>
                <tr>
                    <td><?= esc($contact['id']); ?></td>
                    <td><?= esc($contact['name']); ?></td>
                    <td><?= esc($contact['email']); ?></td>
                    <td><?= esc($contact['phone']); ?></td>
                    <td><?= esc($contact['address']); ?></td>
                    <td>
                        <a href="<?= site_url('contacts/edit/' . $contact['id']); ?>" class="btn btn-sm btn-warning">
                            Edit
                        </a>
                        <a href="<?= site_url('contacts/delete/' . $contact['id']); ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Are you sure you want to delete this contact?');">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else : ?>
    <div class="alert alert-info">
        No contacts found. Click "Add New Contact" to create one.
    </div>
<?php endif; ?>

<?= $this->endSection(); ?>
