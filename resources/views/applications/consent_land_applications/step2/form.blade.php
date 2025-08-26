<div class="row">
    <div class="col-md-6">
      <div class="form-group {{ $errors->has('district_id') ? 'has-error' : '' }}">

        <input type="hidden" name="consent_land_application_id"  value="{{ $consentLandApplicationID }}">

          <label for="property_type" class="control-label">Property Type<span style="color:red;">***</span></label>
              <select class="form-control select2bs4" id="property_type" name="property_type" required>
                      <option value="" style="display: none;" {{ old('property_type', optional($landDetail)->property_type ?: '') == '' ? 'selected' : '' }} disabled selected>Property Type</option>
                  @foreach (["IMMovable"=>"IMMovable (i.e Land)"] as $key => $value)
                      <option value="{{ $key }}" {{ old('property_type', optional($landDetail)->property_type) == $key ? 'selected' : '' }}>
                          {{ $value }}
                      </option>
                  @endforeach
              </select>
          {!! $errors->first('property_type', '<p class="help-block">:message</p>') !!}
      </div>
    </div>
  </div>
  
  <div class="row">
    <div class="col-md-6">
      <div class="form-group {{ $errors->has('description') ? 'has-error' : '' }}">
          <label for="description" class="control-label">{{ trans('consent_land_applications.description') }} Specify Plot No,  Block, Area,Size <span style="color:red;">***</span></label>
              <textarea class="form-control" name="description" cols="50" rows="6" id="description" required="true">{{ old('description', optional($landDetail)->description) }}</textarea>
              {!! $errors->first('description', '<p class="help-block">:message</p>') !!}
  
      </div>
    </div>

    <div class="col-md-6">
          <label for="description" class="control-label"> Example</label>
          <p>Plot 2, Block C, Yombo,Makangarawe, SQM 3200</p>
          <p>Land description details should be filled in English</p>
    </div>
  </div>
  