<?php
  $uniqueID = sha1(time().uniqid());
?>
<div class="row">
  <div class="col-md-12">
    @if(optional($trustIncorporation)->formt11_attachment)
    <div class="form-group {{ $errors->has('formt11_attachment') ? 'has-error' : '' }}">
      <div class="col-md-6">
        <input type="file" class="form-control" id="formt11_attachment" name="formt11_attachment" value ="{{optional($trustIncorporation)->formt11_attachment}}">
        <a href="{{ asset($trustIncorporation->formt11_attachment) }}">preview</a>  </div>
    </div>
    @else
    <div class="form-group {{ $errors->has('formt11_attachment') ? 'has-error' : '' }}">
      <div class="col-md-6">
        <input type="file" class="form-control" id="formt11_attachment" name="formt11_attachment" value ="{{optional($trustIncorporation)->formt11_attachment}}" required="true">
        <label for="attachments" class="col-sm-4 col-form-label"> <span class="badge bg-danger">No file</span> </label>
      </div>
    </div>
    @endif
  </div>
</div>


