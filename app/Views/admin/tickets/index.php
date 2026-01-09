<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h2 style="margin-bottom: 30px;">All Tickets</h2>

<div class="filters">
    <a href="/admin/tickets" class="btn <?= !$currentStatus ? 'btn-primary' : 'btn-secondary' ?>">All</a>
    <a href="/admin/tickets?status=pending" class="btn <?= $currentStatus === 'pending' ? 'btn-primary' : 'btn-secondary' ?>">Pending</a>
    <a href="/admin/tickets?status=in_progress" class="btn <?= $currentStatus === 'in_progress' ? 'btn-primary' : 'btn-secondary' ?>">In Progress</a>
    <a href="/admin/tickets?status=resolved" class="btn <?= $currentStatus === 'resolved' ? 'btn-primary' : 'btn-secondary' ?>">Resolved</a>
</div>

<?php if (empty($tickets)): ?>
    <div class="empty-state">
        <h3>No tickets found</h3>
        <p>There are no tickets matching your filter</p>
    </div>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Subject</th>
                <th>User</th>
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
                <td><?= esc($ticket['username']) ?></td>
                <td>
                    <span class="badge badge-<?= $ticket['status'] ?>">
                        <?= ucfirst(str_replace('_', ' ', $ticket['status'])) ?>
                    </span>
                </td>
                <td><?= date('M d, Y H:i', strtotime($ticket['created_at'])) ?></td>
                <td>
                    <a href="/admin/tickets/view/<?= $ticket['id'] ?>" class="btn" style="padding: 5px 15px; font-size: 14px;">View</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?= $this->endSection() ?>