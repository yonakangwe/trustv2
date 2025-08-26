<div class="row">
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('district_id') ? 'has-error' : '' }}">
        <label for="district_id" class="control-label">{{ trans('consent_land_applications.district_id') }}<span style="color:red;">***</span></label>

            <select class="form-control select2bs4" id="district_id" name="district_id">
            	    <option value="" style="display: none;" {{ old('district_id', optional($consentApplication)->district_id ?: '') == '' ? 'selected' : '' }} disabled selected>{{ trans('consent_land_applications.district_id__placeholder') }}</option>
            	@foreach ($districts as $key => $district)
    			    <option value="{{ $key }}" {{ old('district_id', optional($consentApplication)->district_id) == $key ? 'selected' : '' }}>
    			    	{{ $district }}
    			    </option>
    			@endforeach
            </select>

            {!! $errors->first('district_id', '<p class="help-block">:message</p>') !!}

    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('place') ? 'has-error' : '' }}">
        <label for="place" class="control-label">Property Location<span style="color:red;">***</span></label>
            <input class="form-control" name="place" type="text" id="place" value="{{ old('place', optional($consentApplication)->place) }}" minlength="1" maxlength="60" required="true" placeholder="">
            {!! $errors->first('place', '<p class="help-block">:message</p>') !!}

    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('district_id') ? 'has-error' : '' }}">
        <label for="property_type" class="control-label">Property Type<span style="color:red;">***</span></label>

            <select class="form-control select2bs4" id="property_type" name="property_type">
            	    <option value="" style="display: none;" {{ old('property_type', optional($consentApplication)->property_type ?: '') == '' ? 'selected' : '' }} disabled selected>Property Type</option>
            	@foreach (["Movable"=>"Movable (i.e Vehicles)","IMMovable"=>"IMMovable"] as $key => $value)
    			    <option value="{{ $key }}" {{ old('property_type', optional($consentApplication)->property_type) == $key ? 'selected' : '' }}>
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
        <label for="description" class="control-label">{{ trans('consent_land_applications.description') }} (If Vehicle specify Vehicle Type,Plate No,Color,Name) If any specify description<span style="color:red;">***</span></label>
            <textarea class="form-control" name="description" cols="50" rows="3" id="description" required="true">{{ old('description', optional($consentApplication)->description) }}</textarea>
            {!! $errors->first('description', '<p class="help-block">:message</p>') !!}

    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('attachment') ? 'has-error' : '' }}">
        <label for="attachment" class="control-label">{{ trans('consent_land_applications.attachment') }}<span style="color:red;">***</span></label>
            <input class="form-control" name="attachment" type="file" id="attachment" value="{{ old('attachment', optional($consentApplication)->attachment) }}" minlength="1" maxlength="90" required="true" placeholder="{{ trans('consent_land_applications.attachment__placeholder') }}">
            {!! $errors->first('attachment', '<p class="help-block">:message</p>') !!}

    </div>
  </div>
</div>

@push('script')
<script src="{{ asset('admin-lte/plugins/select2/js/select2.full.min.js') }}"></script>
<script>
$(function () {
    //Initialize Select2 Elements
    $('.select2bs4').select2({
    theme: 'bootstrap4'
    })
});
</script>
@endpush
