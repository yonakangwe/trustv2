<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">


           <div id="accordion">
                <?php
                    $index = 0;
                ?>
                <?php $__currentLoopData = $trustAttachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    ++$index;
                ?>
               <div class="card-header" id="heading<?php echo e($index); ?>">
                 <h5 class="mb-0">
                   <button class="btn btn-link" data-toggle="collapse" data-target="#collapse<?php echo e($index); ?>" aria-expanded="true" aria-controls="collapse<?php echo e($index); ?>">
                    <?php echo e($index); ?>. &nbsp; <?php echo e($key); ?>

                   </button>
                 </h5>
               </div>

               <div id="collapse<?php echo e($index); ?>" class="collapse" aria-labelledby="heading<?php echo e($index); ?>" data-parent="#accordion">
                 <div class="card-body">
                  <iframe id="fred" style="border:1px solid #666CCC" title="PDF in an i-Frame" src="<?php echo e(asset($path)); ?>" frameborder="1" scrolling="auto" height="600" width="850" ></iframe>
                 </div>
               </div>
               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
           </div>

        </dl>
    </div>
</div>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/admin/t11_applications/application_details/partials/attachments.blade.php ENDPATH**/ ?>