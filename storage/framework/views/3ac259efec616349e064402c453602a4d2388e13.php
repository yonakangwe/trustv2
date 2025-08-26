<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
     

           <h4>Application Request ID</h4>
           <dd><?php echo e($t14NotificationDeath->application_id); ?></dd>

           <h5><b>Payment Receipt</b> : <?php echo e($invoice->payment_receipt); ?></h5>
           <h5><b>Bill Amount</b> : <?php echo e(number_format($invoice->bill_amount)); ?>/=</h5>
           <h5><b>Paid Amount</b> : <?php echo e(number_format($invoice->paid_amount)); ?>/=</h5>
           <h5><b>Payment Date</b> : <?php echo e($invoice->payment_date); ?> </h5>
           <h5><b>Phone Number</b>: <?php echo e($invoice->pay_phone); ?></h5>
          <h5> <b>Death Certificate/Burial Permit</b> :  <a href="<?php echo e(asset($t14NotificationDeath->death_attachment)); ?>">Download Attachment</a></h5>

 

          <h4><b>Trustee Details</b></h4>


          <div class="table-responsive">
            <table class="table table-bordered table-striped" id="datatable">
                <thead>
                    <tr>   
                      <th>Photo</th>
                      <th>First Name</th>
                      <th>Last Name</th>
                      <th>Identity Card</th>
                      <th>CV</th>
                    </tr>
                </thead>
                <tbody>
          
                  <tr>
                    <td> <img class="profile-user-img img-fluid img-circle" src="<?php echo e(asset(optional($t14NotificationDeath->trustee)->photo)); ?>" alt="user image"/> </td>
                    <td><?php echo e(optional($t14NotificationDeath->trustee)->first_name); ?></td>
                    <td><?php echo e(optional($t14NotificationDeath->trustee)->last_name); ?></td>
                    <td> <a href="<?php echo e(asset(optional($t14NotificationDeath->trustee)->copy_identity)); ?>"> Preview </a></td>
                    <td> <a href="<?php echo e(asset(optional($t14NotificationDeath->trustee)->cv)); ?>"> Preview </a></td>
                  </tr>
              
                </tbody>
            </table>

        </dl>
    </div>
</div>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/admin/t14_notification_death/application_details/partials/t14_notification_death_application.blade.php ENDPATH**/ ?>