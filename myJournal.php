<?php
require_once 'connection.php';

// Fetch all journal entries
try {
    $stmt = $pdo->query("SELECT * FROM journal ORDER BY entry_date DESC");
    $entries = $stmt->fetchAll();
} catch(PDOException $e) {
    $entries = [];
    $error = "Error fetching entries: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Journal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="journalStyles.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>My Journal</h1>
            <p>A place to reflect and document your thoughts</p>
        </div>

        <!-- Add New Entry Card -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus-circle"></i> Add New Journal Entry
            </div>
            <div class="card-body">
                <form id="journalForm" method="POST" action="add_entry.php">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required placeholder="Enter a title for your entry">
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea class="form-control" id="content" name="content" rows="5" required placeholder="Write your thoughts here..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary-custom btn-custom">
                        Save Entry
                    </button>
                </form>
            </div>
        </div>

        <!-- Display Entries Card -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-list"></i> All Journal Entries
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if (empty($entries)): ?>
                    <div class="empty-state">
                        <h4>No entries yet</h4>
                        <p>What's on your mind? Start writing your first journal entry!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($entries as $entry): ?>
                        <div class="journal-entry" id="entry-<?php echo $entry['id']; ?>">
                            <h4><?php echo htmlspecialchars($entry['title']); ?></h4>

                            <div class="entry-date">
                                <i class="fas fa-calendar-alt"></i>
                                <?php 
                                if ($entry['updated_at']) {
                                    echo date('F j, Y, g:i a', strtotime($entry['updated_at']));
                                } else {
                                    echo date('F j, Y, g:i a', strtotime($entry['entry_date']));
                                }
                                ?>
                                <?php if ($entry['updated_at']): ?>
                                    <span class="badge ms-2" title="Created: <?php echo date('F j, Y, g:i a', strtotime($entry['entry_date'])); ?>">
                                        <i class="fas fa-edit"></i> Updated
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="entry-content">
                                <?php echo nl2br(htmlspecialchars($entry['content'])); ?>
                            </div>

                            <div class="action-buttons">
                                <button class="btn btn-edit btn-sm btn-custom" onclick="editEntry(<?php echo $entry['id']; ?>, '<?php echo addslashes($entry['title']); ?>', '<?php echo addslashes($entry['content']); ?>')">
                                    Edit
                                </button>
                                <button class="btn btn-delete btn-sm btn-custom" onclick="deleteEntry(<?php echo $entry['id']; ?>)">
                                    Delete
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">
                        <i class="fas fa-edit"></i> Edit Journal Entry
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editForm" method="POST" action="update_entry.php">
                    <div class="modal-body">
                        <input type="hidden" id="edit_id" name="id">
                        <div class="mb-3">
                            <label for="edit_title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="edit_title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_content" class="form-label">Content</label>
                            <textarea class="form-control" id="edit_content" name="content" rows="5" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-cancel btn-custom" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary-custom btn-custom">
                            Update Entry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header text-white">
                    <h5 class="modal-title" id="deleteModalLabel">
                        <i class="fas fa-exclamation-triangle"></i> Confirm Deletion
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-center pt-5 mb-0">
                        <strong>Are you sure you want to delete this journal entry?</strong>
                    </p>
                    <p class="text-center text-muted small mb-5">
                        This action cannot be undone.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel btn-custom" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="button" class="btn btn-custom" onclick="confirmDelete()" data-bs-dismiss="modal">
                        Yes, Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
