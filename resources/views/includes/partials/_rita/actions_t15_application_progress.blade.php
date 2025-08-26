<?php
$uniqueID = sha1(time().uniqid());
?>
<!-- @if($payment_status)
<div class="btn-group btn-group-xs pull-right" role="group">
      <form  action="{{ route('admin.response_letter.request_response_letter') }}" method="post">
        <input type="hidden" name="serviceTypeID" value="{{ $serviceTypeID }}">
        <input type="hidden" name="applicationID" value="{{ $applicationID }}">
        @csrf
        <input type="hidden" name="id" value="{{ $id }}">
        <button class="btn btn-primary btn-sm" title="Download Response Letter" type="submit">
            Reponse Letter
        </button>
      </form>
  </div>
@endif -->


@if($payment_status)
<div class="btn-group btn-group-xs pull-right" role="group">
      <form  action="{{ route('admin.response_letter.request_response_letter') }}" method="post">
        <input type="hidden" name="serviceTypeID" value="51">
        <input type="hidden" name="applicationID" value="{{ $applicationID }}">
        @csrf
        <input type="hidden" name="id" value="{{ $id }}">
        <button class="btn btn-primary btn-sm" title="Download Receipt" type="submit">
            Receipt
        </button>
      </form>

      <form  action="{{ route('admin.response_letter.request_response_letter') }}" method="post">
        <input type="hidden" name="serviceTypeID" value="5">
        <input type="hidden" name="applicationID" value="{{ $applicationID }}">
        @csrf
        <input type="hidden" name="id" value="{{ $id }}">
        <button class="btn btn-secondary btn-sm" title="Download Response Letter" type="submit">
            Reponse Letter
        </button>
      </form>
  </div>
@endif
