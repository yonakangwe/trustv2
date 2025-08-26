
<div class="row">
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('form_change') ? 'has-error' : '' }}">
        <label for="form_change" class="control-label">{{ trans('t17_applications.form_change') }} <span style="color:red;">***</span></label>
        <div class="">
            <textarea class="form-control" name="form_change" cols="50" rows="4" id="form_change" required="true" placeholder="">{{ old('form_change', optional($t17Application)->form_change) }}</textarea>
            {!! $errors->first('form_change', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('effect_change') ? 'has-error' : '' }}">
        <label for="effect_change" class="control-label">{{ trans('t17_applications.effect_change') }} <span style="color:red;">***</span></label>
        <div class="">
            <textarea class="form-control" name="effect_change" cols="50" rows="4" id="effect_change" required="true" placeholder="">{{ old('effect_change', optional($t17Application)->effect_change) }}</textarea>
            {!! $errors->first('effect_change', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('date_change') ? 'has-error' : '' }}">
        <label for="date_change" class="control-label">{{ trans('t17_applications.date_change') }}<span style="color:red;">***(Date of the meeting approving the change)</span></label>
        <div class="">
            <input class="form-control" name="date_change" type="date" id="date_change" value="{{ old('date_change', optional($t17Application)->date_change) }}" required="true" placeholder="">
            {!! $errors->first('date_change', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
</div>
</div>
