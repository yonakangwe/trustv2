
<div class="form-group {{ $errors->has('trust_incorporation_id') ? 'has-error' : '' }}">
    <label for="trust_incorporation_id" class="col-md-2 control-label">{{ trans('trustees.trust_incorporation_id') }}</label>
    <div class="col-md-10">
      <select class="form-control select2bs4" id="trust_incorporation_id" name="trust_incorporation_id">
        	    <option value="" style="display: none;" {{ old('trust_incorporation_id', optional($trustee)->trust_incorporation_id ?: '') == '' ? 'selected' : '' }} disabled selected>{{ trans('trustees.trust_incorporation_id__placeholder') }}</option>
        	@foreach ($TrustIncorporations as $key => $TrustIncorporation)
			    <option value="{{ $key }}" {{ old('trust_incorporation_id', optional($trustee)->trust_incorporation_id) == $key ? 'selected' : '' }}>
			    	{{ $TrustIncorporation }}
			    </option>
			@endforeach
        </select>

        {!! $errors->first('trust_incorporation_id', '<p class="help-block">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('ward_id') ? 'has-error' : '' }}">
    <label for="ward_id" class="col-md-2 control-label">{{ trans('trustees.ward_id') }}</label>
    <div class="col-md-10">
      <select class="form-control select2bs4" id="ward_id" name="ward_id">
        	    <option value="" style="display: none;" {{ old('ward_id', optional($trustee)->ward_id ?: '') == '' ? 'selected' : '' }} disabled selected>{{ trans('trustees.ward_id__placeholder') }}</option>
        	@foreach ($Wards as $key => $Ward)
			    <option value="{{ $key }}" {{ old('ward_id', optional($trustee)->ward_id) == $key ? 'selected' : '' }}>
			    	{{ $Ward }}
			    </option>
			@endforeach
        </select>

        {!! $errors->first('ward_id', '<p class="help-block">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('first_name') ? 'has-error' : '' }}">
    <label for="first_name" class="col-md-2 control-label">{{ trans('trustees.first_name') }}</label>
    <div class="col-md-10">
        <input class="form-control" name="first_name" type="text" id="first_name" value="{{ old('first_name', optional($trustee)->first_name) }}" minlength="1" maxlength="20" required="true" placeholder="{{ trans('trustees.first_name__placeholder') }}">
        {!! $errors->first('first_name', '<p class="help-block">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('middle_name') ? 'has-error' : '' }}">
    <label for="middle_name" class="col-md-2 control-label">{{ trans('trustees.middle_name') }}</label>
    <div class="col-md-10">
        <input class="form-control" name="middle_name" type="text" id="middle_name" value="{{ old('middle_name', optional($trustee)->middle_name) }}" maxlength="20" placeholder="{{ trans('trustees.middle_name__placeholder') }}">
        {!! $errors->first('middle_name', '<p class="help-block">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('last_name') ? 'has-error' : '' }}">
    <label for="last_name" class="col-md-2 control-label">{{ trans('trustees.last_name') }}</label>
    <div class="col-md-10">
        <input class="form-control" name="last_name" type="text" id="last_name" value="{{ old('last_name', optional($trustee)->last_name) }}" minlength="1" maxlength="20" required="true" placeholder="{{ trans('trustees.last_name__placeholder') }}">
        {!! $errors->first('last_name', '<p class="help-block">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('postal_address') ? 'has-error' : '' }}">
    <label for="postal_address" class="col-md-2 control-label">{{ trans('trustees.postal_address') }}</label>
    <div class="col-md-10">
        <input class="form-control" name="postal_address" type="text" id="postal_address" value="{{ old('postal_address', optional($trustee)->postal_address) }}" minlength="1" maxlength="191" required="true" placeholder="{{ trans('trustees.postal_address__placeholder') }}">
        {!! $errors->first('postal_address', '<p class="help-block">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('phone_number') ? 'has-error' : '' }}">
    <label for="phone_number" class="col-md-2 control-label">{{ trans('trustees.phone_number') }}</label>
    <div class="col-md-10">
        <input class="form-control" name="phone_number" type="text" id="phone_number" value="{{ old('phone_number', optional($trustee)->phone_number) }}" min="1" max="15" required="true" placeholder="{{ trans('trustees.phone_number__placeholder') }}">
        {!! $errors->first('phone_number', '<p class="help-block">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('fax') ? 'has-error' : '' }}">
    <label for="fax" class="col-md-2 control-label">{{ trans('trustees.fax') }}</label>
    <div class="col-md-10">
        <input class="form-control" name="fax" type="text" id="fax" value="{{ old('fax', optional($trustee)->fax) }}" maxlength="20" placeholder="{{ trans('trustees.fax__placeholder') }}">
        {!! $errors->first('fax', '<p class="help-block">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('house_number') ? 'has-error' : '' }}">
    <label for="house_number" class="col-md-2 control-label">{{ trans('trustees.house_number') }}</label>
    <div class="col-md-10">
        <input class="form-control" name="house_number" type="text" id="house_number" value="{{ old('house_number', optional($trustee)->house_number) }}" min="0" max="20" placeholder="{{ trans('trustees.house_number__placeholder') }}">
        {!! $errors->first('house_number', '<p class="help-block">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('email_address') ? 'has-error' : '' }}">
    <label for="email_address" class="col-md-2 control-label">{{ trans('trustees.email_address') }}</label>
    <div class="col-md-10">
        <input class="form-control" name="email_address" type="text" id="email_address" value="{{ old('email_address', optional($trustee)->email_address) }}" maxlength="45" placeholder="{{ trans('trustees.email_address__placeholder') }}">
        {!! $errors->first('email_address', '<p class="help-block">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('photo') ? 'has-error' : '' }}">
    <label for="photo" class="col-md-2 control-label">{{ trans('trustees.photo') }}</label>
    <div class="col-md-10">
        <input class="form-control" name="photo" type="text" id="photo" value="{{ old('photo', optional($trustee)->photo) }}" maxlength="191">
        {!! $errors->first('photo', '<p class="help-block">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('national_identity') ? 'has-error' : '' }}">
    <label for="national_identity" class="col-md-2 control-label">{{ trans('trustees.national_identity') }}</label>
    <div class="col-md-10">
        <input class="form-control" name="national_identity" type="text" id="national_identity" value="{{ old('national_identity', optional($trustee)->national_identity) }}" maxlength="191" placeholder="{{ trans('trustees.national_identity__placeholder') }}">
        {!! $errors->first('national_identity', '<p class="help-block">:message</p>') !!}
    </div>
</div>

