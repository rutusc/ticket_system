<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h2>My Tickets</h2>
    <a href="/user/tickets/create" class="btn">Create New Ticket</a>
</div>

<?php if (empty($tickets)): ?>
    <div class="empty-state">
        <h3>No tickets yet</h3>
        <p>Create your first support ticket to get started</p>
        <a href="/user/tickets/create" class="btn" style="margin-top: 20px;">Create Ticket</a>
    </div>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tickets as $ticket): ?>
            <tr>
                <td>#<?= $ticket['id'] ?></td>
                <td><?= esc($ticket['subject']) ?></td>
                <td>
                    <span class="badge badge-<?= $ticket['status'] ?>">
                        <?= ucfirst(str_replace('_', ' ', $ticket['status'])) ?>
                    </span>
                </td>
                <td><?= date('M d, Y H:i', strtotime($ticket['created_at'])) ?></td>
                <td>
                    <a href="/user/tickets/view/<?= $ticket['id'] ?>" class="btn" style="padding: 5px 15px; font-size: 14px;">View</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?= $this->endSection() ?>