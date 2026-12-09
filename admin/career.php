<?php
require_once __DIR__ . '/include/auth.php';

$activePage = 'career';

$result = $conn->query("SELECT id, name, email, phone, position, created_at, is_seen FROM career_applications ORDER BY created_at DESC");

include __DIR__ . '/include/header.php';
?>

<div class="admin-topbar">
    <h2 class="m-0" style="font-size:22px; font-weight:700; color:#232323;">Career Applications</h2>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Position</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="careerTableBody">
                <?php if ($result->num_rows === 0): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No career applications yet.</td></tr>
                <?php else: ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr id="career-row-<?php echo $row['id']; ?>">
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                            <td><?php echo htmlspecialchars($row['position']); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                            <td>
                                <button type="button"
                                    class="btn-view <?php echo $row['is_seen'] == 1 ? 'seen' : 'unseen'; ?>"
                                    data-id="<?php echo $row['id']; ?>"
                                    onclick="viewCareer(<?php echo $row['id']; ?>)">
                                    View
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="careerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Career Application</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="careerModalBody">
                <div class="text-center text-muted py-4">Loading...</div>
            </div>
        </div>
    </div>
</div>

<script>
function viewCareer(id) {
    var modalEl = document.getElementById('careerModal');
    var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    var body = document.getElementById('careerModalBody');
    body.innerHTML = '<div class="text-center text-muted py-4">Loading...</div>';
    modal.show();

    fetch('ajax/career-view.php?id=' + encodeURIComponent(id))
        .then(function (res) { return res.json(); })
        .then(function (res) {
            if (res.status === 'success') {
                var d = res.data;
                var resumeUrl = '../uploads/resumes/' + encodeURIComponent(d.resume_path);

                body.innerHTML =
                    '<p><strong>Name:</strong> ' + escapeHtml(d.name) + '</p>' +
                    '<p><strong>Email:</strong> <a href="mailto:' + escapeHtml(d.email) + '">' + escapeHtml(d.email) + '</a></p>' +
                    '<p><strong>Phone:</strong> <a href="tel:' + escapeHtml(d.phone) + '">' + escapeHtml(d.phone) + '</a></p>' +
                    '<p><strong>Position:</strong> ' + escapeHtml(d.position) + '</p>' +
                    '<p><strong>Message:</strong><br>' + escapeHtml(d.message).replace(/\n/g, '<br>') + '</p>' +
                    '<p><strong>Resume:</strong> <a href="' + resumeUrl + '" target="_blank" rel="noopener">Download / View Resume</a></p>' +
                    '<p class="text-muted small mb-0"><strong>Submitted:</strong> ' + escapeHtml(d.created_at) + ' (IST)</p>';

                // Update the row's button to "seen" (green) without a full page reload
                var btn = document.querySelector('#career-row-' + id + ' .btn-view');
                if (btn) {
                    btn.classList.remove('unseen');
                    btn.classList.add('seen');
                }
            } else {
                body.innerHTML = '<div class="alert alert-danger mb-0">' + escapeHtml(res.message || 'Something went wrong.') + '</div>';
            }
        })
        .catch(function () {
            body.innerHTML = '<div class="alert alert-danger mb-0">Unable to load this application right now.</div>';
        });
}

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
</script>

<?php include __DIR__ . '/include/footer.php'; ?>
