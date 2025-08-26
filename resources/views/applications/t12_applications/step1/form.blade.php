
<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('proposed_title') ? 'has-error' : '' }}">
        <label for="old_proposed_title" class="control-label col-md-8">Old Proposed title of the body corporate<span style="color:red;">***</span></label>
        <div class="col-md-8">
            <input class="form-control" name="old_proposed_title" type="text" id="old_proposed_title" value="{{ old('proposed_title', optional($trustIncorporation->trustProposedTitle)->title) }}" disabled>

        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('proposed_title') ? 'has-error' : '' }}">
        <label for="proposed_title" class="control-label col-md-8">New Proposed title of the body corporate(The proposed title should start with "The Registered Trustees of ....")<span style="color:red;">***</span></label>
        <div class="col-md-8">
            <input class="form-control" name="proposed_title" type="text" id="proposed_title" value="{{ old('proposed_title', optional($t12Application)->proposed_title) }}" minlength="3" maxlength="120" required="true" placeholder="">
            {!! $errors->first('proposed_title', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12 ">
    <div class="form-group {{ $errors->has('date_of_minute') ? 'has-error' : '' }}">
        <label for="date_of_minute" class="control-label col-md-8">Date of Change<span style="color:red;">***(Date of the meeting approving the change)</span></label>
        <div class="col-md-8">
            <input class="form-control" name="date_of_minute" type="date" id="date_of_minute" value="{{ old('date_of_minute', optional($t12Application)->date_of_minute) }}" required="true" placeholder="">
            {!! $errors->first('date_of_minute', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>
