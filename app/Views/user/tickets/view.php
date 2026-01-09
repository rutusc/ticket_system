<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div style="margin-bottom: 30px;">
    <a href="/user/tickets" class="btn btn-secondary">← Back to Tickets</a>
</div>

<div class="card" style="background: white; padding: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
        <div>
            <h2 style="margin-bottom: 10px;"><?= esc($ticket['subject']) ?></h2>
            <p style="color: #718096; margin-bottom: 10px;">
                Ticket #<?= $ticket['id'] ?> • Created on <?= date('M d, Y H:i', strtotime($ticket['created_at'])) ?>
            </p>
        </div>
        <span class="badge badge-<?= $ticket['status'] ?>" style="font-size: 14px;">
            <?= ucfirst(str_replace('_', ' ', $ticket['status'])) ?>
        </span>
    </div>

    <div style="background: #f7fafc; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
        <p style="white-space: pre-wrap;"><?= esc($ticket['description']) ?></p>
    </div>

    <?php if ($ticket['attachment']): ?>
        <div style="margin-bottom: 20px;">
            <strong>Attachment:</strong> 
            <a href="/writable/uploads/tickets/<?= $ticket['attachment'] ?>" target="_blank" style="color: #667eea;">
                📎 <?= $ticket['attachment'] ?>
            </a>
        </div>
    <?php endif; ?>
</div>

<h3 style="margin: 30px 0 20px 0;">Replies</h3>

<?php if (empty($replies)): ?>
    <div class="card">
        <p style="color: #718096; text-align: center;">No replies yet</p>
    </div>
<?php else: ?>
    <?php foreach ($replies as $reply): ?>
        <div class="card">
            <div class="card-header">
                <strong>
                    <?= esc($reply['username']) ?>
                    <?php if ($reply['role'] === 'admin'): ?>
                        <span style="background: #667eea; color: white; padding: 2px 8px; border-radius: 10px; font-size: 12px; margin-left: 5px;">Admin</span>
                    <?php endif; ?>
                </strong>
                <small><?= date('M d, Y H:i', strtotime($reply['created_at'])) ?></small>
            </div>
            <p style="white-space: pre-wrap;"><?= esc($reply['message']) ?></p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<h3 style="margin: 30px 0 20px 0;">Add Reply</h3>

<form action="/user/tickets/reply/<?= $ticket['id'] ?>" method="POST">
    <?= csrf_field() ?>
    
    <div class="form-group">
        <textarea name="message" placeholder="Type your message here..." required style="min-height: 120px;"></textarea>
    </div>

    <button type="submit" class="btn">Send Reply</button>
</form>

<?= $this->endSection() ?>