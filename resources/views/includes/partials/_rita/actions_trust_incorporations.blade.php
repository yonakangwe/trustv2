<?php
$uniqueID = sha1(time().uniqid());
?>

<div class="btn-group btn-group-xs pull-right" role="group">
        <a href="{{ route('admin.trust_incorporation.show',$id) }}" class="btn btn-info btn-sm" title="View Incorporation Details">
            <span>View More Details</span>
        </a>
</div>
