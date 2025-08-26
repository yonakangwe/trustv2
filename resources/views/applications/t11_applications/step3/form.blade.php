@if(optional($trustApplicationAttachment)->recommendation_letter_dc)
  <div class="form-group {{ $errors->has('path') ? 'has-error' : '' }}">
    <label for="path" class="col-md-12 control-label">Recommendation Letter from District Commissioner Office of the District in which the intended body corporate has its headquarters.<span class="help-block"  style="color:red;">***(.pdf)</span></label>
    <div class="col-md-6">
      <input type="file" class="form-control" id="recommendation_letter_dc" name="recommendation_letter_dc" value ="{{optional($trustApplicationAttachment)->recommendation_letter_dc}}">
      <a href="{{ asset($trustApplicationAttachment->recommendation_letter_dc) }}">preview</a>
    </div>
  </div>
@else
  <div class="form-group {{ $errors->has('path') ? 'has-error' : '' }}">
    <label for="path" class="col-md-12 control-label">Recommendation Letter from District Commissioner Office of the District in which the intended body corporate has its headquarters.<span class="help-block"  style="color:red;">***(.pdf)</span></label>
    <div class="col-md-6">
      <input type="file" class="form-control" id="recommendation_letter_dc" name="recommendation_letter_dc" value ="{{optional($trustApplicationAttachment)->recommendation_letter_dc}}" required="true">
      <label for="attachments" class="col-sm-4 col-form-label"> <span class="badge bg-danger">No file</span> </label>
    </div>
  </div>
@endif

@if(optional($trustApplicationAttachment)->minute_meeting)
<div class="form-group {{ $errors->has('minute_meeting') ? 'has-error' : '' }}">
  <label for="minute_meeting" class="col-md-10 control-label">Minutes of the meeting which elected the trustees and approved your Trust Deed<span class="help-block"  style="color:red;">***(.pdf)</span></label>
  <div class="col-md-6">
    <input type="file" class="form-control" id="minute_meeting" name="minute_meeting" value ="{{optional($trustApplicationAttachment)->minute_meeting}}">
    <a href="{{ asset($trustApplicationAttachment->minute_meeting) }}">preview</a>  </div>
</div>
@else
<div class="form-group {{ $errors->has('minute_meeting') ? 'has-error' : '' }}">
  <label for="minute_meeting" class="col-md-10 control-label">Minutes of the meeting which elected the trustees and approved your Trust Deed<span class="help-block"  style="color:red;">***(.pdf)</span></label>
  <div class="col-md-6">
    <input type="file" class="form-control" id="minute_meeting" name="minute_meeting" value ="{{optional($trustApplicationAttachment)->minute_meeting}}" required="true">
    <label for="attachments" class="col-sm-4 col-form-label"> <span class="badge bg-danger">No file</span> </label>
  </div>
</div>
@endif


@if(optional($trustApplicationAttachment)->trust_deeds)
<div class="form-group {{ $errors->has('trust_deeds') ? 'has-error' : '' }}">
  <label for="trust_deeds" class="col-md-10 control-label">Trust Deeds or Constitutions of the bodies seeking incorporation (in English language).<span class="help-block"  style="color:red;">***(.pdf)</span></label>
  <div class="col-md-6">
    <input type="file" class="form-control" id="trust_deeds" name="trust_deeds" value ="{{optional($trustApplicationAttachment)->trust_deeds}}">
    <a href="{{ asset($trustApplicationAttachment->trust_deeds) }}">preview</a>  </div>
  </div>
</div>
@else
<div class="form-group {{ $errors->has('trust_deeds') ? 'has-error' : '' }}">
  <label for="trust_deeds" class="col-md-10 control-label">Trust Deeds or Constitutions of the bodies seeking incorporation (in English language).<span class="help-block"  style="color:red;">***(.pdf)</span></label>
  <div class="col-md-6">
    <input type="file" class="form-control" id="trust_deeds" name="trust_deeds" value ="{{optional($trustApplicationAttachment)->trust_deeds}}" required="true">
    <label for="attachments" class="col-sm-4 col-form-label"> <span class="badge bg-danger">No file</span> </label>
  </div>
</div>
@endif



