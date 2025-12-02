<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<h1 class="h3 mb-4">Add New Contact</h1>

<form action="<?= site_url('contacts/store'); ?>" method="post">
    <?= csrf_field(); ?>

    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input 
            type="text" 
            name="name" 
            id="name" 
            class="form-control" 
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
        ></textarea>
    </div>

    <a href="<?= site_url('contacts'); ?>" class="btn btn-secondary">Back</a>
    <button type="submit" class="btn btn-success">Save</button>
</form>

<?= $this->endSection(); ?>
