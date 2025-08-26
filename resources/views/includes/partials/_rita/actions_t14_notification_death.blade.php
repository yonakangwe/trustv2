<?php
  $uniqueID = sha1(time().uniqid());
?>

@if($editable)
<div class="btn-group btn-group-xs pull-right" role="group">
  <a href="{{ route('t14notification_death.step1.edit',['applicationID' => $applicationID]) }}" class="btn btn-info btn-sm"
              title="Edit Application">
      <span class="fas fa-edit" aria-hidden="true"> </span>
  </a>
@endif
