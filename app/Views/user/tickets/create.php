<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h2 style="margin-bottom: 30px;">Create New Ticket</h2>

<form action="/user/tickets/store" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="form-group">
        <label for="subject">Subject *</label>
        <input type="text" id="subject" name="subject" value="<?= old('subject') ?>" required>
        <?php if (session()->getFlashdata('errors')['subject'] ?? false): ?>
            <div class="error-text"><?= session()->getFlashdata('errors')['subject'] ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="description">Description *</label>
        <textarea id="description" name="description" required><?= old('description') ?></textarea>
        <?php if (session()->getFlashdata('errors')['description'] ?? false): ?>
            <div class="error-text"><?= session()->getFlashdata('errors')['description'] ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="attachment">Attachment (Optional)</label>
        <input type="file" id="attachment" name="attachment" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
        <small style="color: #718096; display: block; margin-top: 5px;">Max 2MB. Allowed: PDF, DOC, DOCX, JPG, PNG</small>
        <?php if (session()->getFlashdata('errors')['attachment'] ?? false): ?>
            <div class="error-text"><?= session()->getFlashdata('errors')['attachment'] ?></div>
        <?php endif; ?>
    </div>

    <div style="display: flex; gap: 10px;">
        <button type="submit" class="btn">Create Ticket</button>
        <a href="/user/tickets" class="btn btn-secondary">Cancel</a>
    </div>
</form>

<?= $this->endSection() ?>