<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="content-wrapper p-5">
    <h1 class="mb-4">Resolved Applications</h1>

    <!-- Completed Applications -->
    <h3 class="mt-5">Completed Applications</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-success">
            <tr>
                <th>Student ID</th>
                <th>Latest Update</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($completed)): ?>
                <tr><td colspan="3" class="text-center">No completed applications.</td></tr>
            <?php else: ?>
                <?php foreach ($completed as $row): ?>
                    <tr>
                        <td><?= esc($row['student_id']) ?></td>
                        <td><?= esc(date('Y-m-d', strtotime($row['date_applied']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Cancelled Applications -->
    <h3 class="mt-5">Cancelled Applications</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-danger">
            <tr>
                <th>Student ID</th>
                <th>Latest Update</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($cancelled)): ?>
                <tr><td colspan="4" class="text-center">No cancelled applications.</td></tr>
            <?php else: ?>
                <?php foreach ($cancelled as $row): ?>
                    <tr>
                        <td><?= esc($row['student_id']) ?></td>
                        <td><?= esc(date('Y-m-d', strtotime($row['date_applied']))) ?></td>
                        <td><?= esc($row['description']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
