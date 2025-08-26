<?php
  $uniqueID = sha1(time().uniqid());
?>
@if($editable)
<div class="btn-group btn-group-xs pull-right" role="group">
        <a href="{{ route('t12application.step1.edit') }}" class="btn btn-info btn-sm"
                    title="Edit Application">
            <span class="fas fa-edit" aria-hidden="true"> </span>
        </a>
</div>
@endif
