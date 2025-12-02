<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<h1 class="h3 mb-4">Edit Contact</h1>

<form action="<?= site_url('contacts/update/' . $contact['id']); ?>" method="post">
    <?= csrf_field(); ?>

    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input 
            type="text" 
            name="name" 
            id="name" 
            class="form-control" 
            value="<?= esc($contact['name']); ?>" 
            required
        >
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input 
            type="email" 
            name="email" 
            id="email" 
            class="form-control" 
            value="<?= esc($contact['email']); ?>" 
            required
        >
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Phone</label>
        <input 
            type="text" 
            name="phone" 
            id="phone" 
            class="form-control" 
            value="<?= esc($contact['phone']); ?>" 
            required
        >
    </div>

    <div class="mb-3">
        <label for="address" class="form-label">Address</label>
        <textarea 
            name="address" 
            id="address" 
            class="form-control" 
            rows="3" 
            required
        ><?= esc($contact['address']); ?></textarea>
    </div>

    <a href="<?= site_url('contacts'); ?>" class="btn btn-secondary">Back</a>
    <button type="submit" class="btn btn-primary">Update</button>
</form>

<?= $this->endSection(); ?>
