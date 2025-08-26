<style>
    .table-active-row {
    background-color: #d4edda !important;   /* light green */
    color: #155724 !important;              /* dark green text */
     }

  /* put this in your stylesheet, not inline */
  .table-scroll-wrapper {
      max-height: 350px;   /* adjust as needed */
      overflow-y: auto;    /* vertical scroll */
      overflow-x: auto;    /* horizontal scroll if columns overflow */
  }
</style>

<div class="table-scroll-wrapper">

<?php
use Carbon\Carbon;

/**
 * Robust parser for the messy date strings we receive.
 *
 * It first tries a whitelist of known (day / month / year) formats
 * and falls back to Carbon::parse() only if none match.
 */
function toCarbon(string $raw, string $tz = 'Africa/Dar_es_Salaam'): Carbon
{
    $formats = [
        // 19/1/2022 8:26 AM  |  3/9/2021 12:56 PM
        'j/n/Y g:i A',
        // 12/07/2021 08:40 AM (zero-padded)
        'd/m/Y h:i A',
        // 2021-07-12 08:40:00
        'Y-m-d H:i:s',
    ];

    foreach ($formats as $fmt) {
        try {
            return Carbon::createFromFormat($fmt, trim($raw), $tz);
        } catch (\Exception $e) {
            /* try next format */
        }
    }

    // Last-chance fallback (may be U.S.-style m/d/Y - be careful!)
    return Carbon::parse($raw, $tz);
}

$prevCreatedAt = null;   // used to compute day gaps
?>


<style>
.table-wrapper   { max-height: 65vh; overflow: auto; }
.table-success   { background: #d4edda !important; color: #155724 !important; }
</style>

<div class="table-wrapper">
<table id="datatable" class="table table-bordered table-striped mb-0" style="width:100%">
    <thead>
        <tr>
            <th>SNo</th>
            <th>From</th>
            <th>To</th>
            <th>Receiver Role</th>
            <th>Comment</th>
            <th>Received</th>
            <th>Days&nbsp;Elapsed</th>
        </tr>
    </thead>

    <tbody>
        <?php $__currentLoopData = $comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loopIndex => $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $currentCreatedAt = toCarbon($comment->created_at);
                $daysElapsed      = $prevCreatedAt
                    ? $prevCreatedAt->diffInDays($currentCreatedAt)
                    : null;

                // move the window forward for the next iteration
                $prevCreatedAt    = $currentCreatedAt;
            ?>

            <tr class="<?php echo e($comment->active ? 'table-success' : ''); ?>">
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($comment->sender); ?></td>
                <td><?php echo e($comment->receiver); ?></td>
                <td><?php echo e($comment->name); ?></td>
                <td><?php echo e($comment->comments); ?></td>
                <td><?php echo e($currentCreatedAt->format('d/m/Y h:i A')); ?></td>
                <td>
                    <?php if(isset($daysElapsed)): ?>
                    <?php echo e("Received after ". $daysElapsed." days"); ?>

                    <?php else: ?>
                       -
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
</div>





    
</div>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/admin/comments/index.blade.php ENDPATH**/ ?>