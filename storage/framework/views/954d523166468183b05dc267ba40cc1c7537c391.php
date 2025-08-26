<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
          <?php if($trustIncorporation->existing_status): ?>
            <h6><span class="badge badge-success">Existing</span> &nbsp; Already Registered Trust Incorporation</h6>
            <h6>Certificate Number: <?php echo e($trustIncorporation->certificate_number); ?></h6>
            <h6>Year Of Registration: <?php echo e($trustIncorporation->year_registration); ?> </h6>
            <h6>Trust Foundation Name: <?php echo e(isset($trustFoundation->name) ? $trustFoundation->name :" Unknown-certificate number didnt match"); ?></h6>

          <?php else: ?>
              <h6><span class="badge badge-danger">New</span>&nbsp; Registered Trust Incorporation </h6>
          <?php endif; ?>

          <dt>Proposed Title</dt>
          <dd><?php echo e(optional($trustIncorporation->trustProposedTitle)->title); ?></dd>


          <dt><?php echo e(trans('trust_incorporations.trust_category_id')); ?></dt>
          <dd><?php echo e(optional($trustIncorporation->TrustCategory)->name); ?></dd>


           <?php if($trustIncorporation->trust_category_name): ?>
              <dt><?php echo e(trans('trust_incorporations.trust_category_name')); ?></dt>
              <dd><?php echo e($trustIncorporation->trust_category_name); ?></dd>
           <?php endif; ?>

           <div id="accordion">
               <div class="card-header" id="headingOne">
                 <h5 class="mb-0">
                   <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    FORM T11 Attachment
                   </button>
                 </h5>
               </div>

               <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
                 <div class="card-body">
                  <iframe id="fred" style="border:1px solid #666CCC" title="PDF in an i-Frame" src="<?php echo e(asset($trustIncorporation->formt11_attachment)); ?>" frameborder="1" scrolling="auto" height="600" width="850" ></iframe>
                 </div>
               </div>
           </div>

        </dl>
    </div>
</div>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/admin/t11_applications/application_details/partials/incorporations.blade.php ENDPATH**/ ?>