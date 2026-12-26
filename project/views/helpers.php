<?php
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function postFields(string $token, string $action): string
{
    return '<input type="hidden" name="token" value="' . e($token) . '">'
        . '<input type="hidden" name="action" value="' . e($action) . '">';
}

function fieldError(array $errors, string $field): string
{
    return isset($errors[$field])
        ? '<small class="field-error" role="alert">' . e($errors[$field]) . '</small>'
        : '';
}

function initials(string $name): string
{
    preg_match_all('/(?:^|\s)(\p{L})/u', $name, $matches);
    return strtoupper(implode('', array_slice($matches[1], 0, 2)));
}

function statusClass(string $status): string
{
    if ($status === 'Active' || $status === 'Approved') {
        return 'status-active';
    }
    if ($status === 'Rejected') {
        return 'status-rejected';
    }
    return 'status-pending';
}

function tablePagination(int $page, int $pages, array $query): void
{
    $links = [];
    for ($number = 1; $number <= $pages; $number++) {
        $links[$number] = e('a_app.php?' . http_build_query($query + ['list' => $number]));
    }
    ?>
    <nav class="table-pagination" aria-label="Table pages">
      <?php if ($page > 1): ?><a class="pagination-button" href="<?= $links[$page - 1] ?>" aria-label="Previous page">←</a>
      <?php else: ?><button class="pagination-button" disabled>←</button><?php endif; ?>
      <?php for ($number = 1; $number <= $pages; $number++): ?>
        <a class="pagination-button<?= $number === $page ? ' current' : '' ?>" <?= $number === $page ? 'aria-current="page"' : '' ?> href="<?= $links[$number] ?>"><?= $number ?></a>
      <?php endfor; ?>
      <?php if ($page < $pages): ?><a class="pagination-button" href="<?= $links[$page + 1] ?>" aria-label="Next page">→</a>
      <?php else: ?><button class="pagination-button" disabled>→</button><?php endif; ?>
    </nav>
    <?php
}
function h(string $value): string { return e($value); }
