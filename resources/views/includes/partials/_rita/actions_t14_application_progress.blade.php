<?php
  $uniqueID = sha1(time().uniqid());
?>
@if($editable)
<div class="btn-group btn-group-xs pull-right" role="group">
        <a href="{{ route('t14application.step1.index') }}" class="btn btn-info btn-sm"
                    title="Edit Application">
            <span class="fas fa-edit" aria-hidden="true"> </span>
        </a>
</div>
@endif

@if($paymentStatus && $approvalStatus)
<form  action="{{ route('admin.response_letter.request_response_letter') }}" method="post">
  <input type="hidden" name="serviceTypeID" value="4">
  <input type="hidden" name="applicationID" value="{{ $applicationID }}">
  @csrf
  <input type="hidden" name="id" value="{{ $id }}">
  <button class="btn btn-secondary btn-sm" title="Download Response Letter" type="submit">
      Reponse Letter
  </button>
</form>
@endif
