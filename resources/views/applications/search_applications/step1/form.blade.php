<div class="row">
  <div class="col-md-4">
  <div class="form-group {{ $errors->has('title') ? 'has-error' : '' }}">
      <label for="title" class="control-label">{{ trans('search_applications.title') }}</label><text style="color:red;"><b> *</b></text>
          <select class="form-control select2bs4" id="title" name="title" required="true">
          	    <option value="" style="display: none;" {{ old('title', optional($searchApplication)->title ?: '') == '' ? 'selected' : '' }} disabled selected>{{ trans('search_applications.title__placeholder') }}</option>
          	@foreach (['Mr' => trans('search_applications.title_mr'),
                      'Mrs' => trans('search_applications.title_mrs'),
                      'Ms' => trans('search_applications.title_ms')] as $key => $text)
  			    <option value="{{ $key }}" {{ old('title', optional($searchApplication)->title) == $key ? 'selected' : '' }}>
  			    	{{ $text }}
  			    </option>
  			   @endforeach
          </select>
          {!! $errors->first('title', '<p class="help-block">:message</p>') !!}
      </div>
  </div>
<div class="col-md-4">
  <div class="form-group {{ $errors->has('first_name') ? 'has-error' : '' }}">
      <label for="first_name" class="control-label">{{ trans('search_applications.first_name') }}</label><text style="color:red;"><b> *</b></text>
          <input class="form-control" name="first_name" type="text" id="first_name" value="{{ old('first_name', optional($searchApplication)->first_name) }}" minlength="3" maxlength="30" required="true" placeholder="">
          {!! $errors->first('first_name', '<p class="help-block">:message</p>') !!}
      </div>
  </div>
<div class="col-md-4">
  <div class="form-group {{ $errors->has('middle_name') ? 'has-error' : '' }}">
      <label for="middle_name" class="control-label">{{ trans('search_applications.middle_name') }}</label><text style="color:red;"><b> *</b></text>
          <input class="form-control" name="middle_name" type="text" id="middle_name" value="{{ old('middle_name', optional($searchApplication)->middle_name) }}" minlength="3" maxlength="30" required="true" placeholder="">
          {!! $errors->first('middle_name', '<p class="help-block">:message</p>') !!}
      </div>
  </div>
</div>

<div class="row">
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('last_name') ? 'has-error' : '' }}">
        <label for="last_name" class="control-label">{{ trans('search_applications.last_name') }}</label><text style="color:red;"><b> *</b></text>

            <input class="form-control" name="last_name" type="text" id="last_name" value="{{ old('last_name', optional($searchApplication)->last_name) }}" minlength="3" maxlength="30" required="true" placeholder="">
            {!! $errors->first('last_name', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('gender') ? 'has-error' : '' }}">
        <label for="gender" class="control-label">{{ trans('search_applications.gender') }}</label><text style="color:red;"><b> *</b></text>
            <select class="form-control select2bs4" id="gender" name="gender" required="true">
            	    <option value="" style="display: none;" {{ old('gender', optional($searchApplication)->gender ?: '') == '' ? 'selected' : '' }} disabled selected>{{ trans('search_applications.gender__placeholder') }}</option>
            	@foreach (['Male' => trans('search_applications.gender_male'),
                         'Female' => trans('search_applications.gender_female')] as $key => $text)
    			    <option value="{{ $key }}" {{ old('gender', optional($searchApplication)->gender) == $key ? 'selected' : '' }}>
    			    	{{ $text }}
    			    </option>
    			@endforeach
            </select>

            {!! $errors->first('gender', '<p class="help-block">:message</p>') !!}
        </div>
    </div>

    <div class="col-md-4">
    <div class="form-group {{ $errors->has('marital_status') ? 'has-error' : '' }}">
        <label for="marital_status" class="control-label">{{ trans('search_applications.marital_status') }}</label><text style="color:red;"><b> *</b></text>
            <select class="form-control select2bs4" id="marital_status" name="marital_status" required="true">
            	    <option value="" style="display: none;" {{ old('marital_status', optional($searchApplication)->marital_status ?: '') == '' ? 'selected' : '' }} disabled selected>{{ trans('search_applications.marital_status__placeholder') }}</option>
            	@foreach (['Single' => trans('search_applications.marital_status_single'),
                         'Married' => trans('search_applications.marital_status_married')] as $key => $text)
    			    <option value="{{ $key }}" {{ old('marital_status', optional($searchApplication)->marital_status) == $key ? 'selected' : '' }}>
    			    	{{ $text }}
    			    </option>
    			@endforeach
            </select>

            {!! $errors->first('marital_status', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
</div>

<div class="row">
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('date_of_birth') ? 'has-error' : '' }}">
        <label for="date_of_birth" class="control-label">{{ trans('search_applications.date_of_birth') }}</label><text style="color:red;"><b> *</b></text>
            <input class="form-control" name="date_of_birth" type="date" id="date_of_birth" value="{{ old('date_of_birth', optional($searchApplication)->date_of_birth) }}" required="true" placeholder="">
            {!! $errors->first('date_of_birth', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('identity_type') ? 'has-error' : '' }}">
        <label for="identity_type" class="control-label">{{ trans('search_applications.identity_type') }}</label><text style="color:red;"><b> *</b></text>
            <select class="form-control select2bs4" id="identity_type" name="identity_type" required="true">
            	    <option value="" style="display: none;" {{ old('identity_type', optional($searchApplication)->identity_type ?: '') == '' ? 'selected' : '' }} disabled selected>{{ trans('search_applications.identity_type__placeholder') }}</option>
            	@foreach (['Driving License' => trans('search_applications.identity_type_driving_license'),
                        'National Identity Card' => trans('search_applications.identity_type_national_identity_card'),
                        'Voters Identity Card' => trans('search_applications.identity_type_voters_identity_card')] as $key => $text)
    			    <option value="{{ $key }}" {{ old('identity_type', optional($searchApplication)->identity_type) == $key ? 'selected' : '' }}>
    			    	{{ $text }}
    			    </option>
    			@endforeach
            </select>

            {!! $errors->first('identity_type', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('identity_number') ? 'has-error' : '' }}">
        <label for="identity_number" class="control-label">{{ trans('search_applications.identity_number') }}</label><text style="color:red;"><b> *</b></text>
            <input class="form-control" name="identity_number" type="text" id="identity_number" value="{{ old('identity_number', optional($searchApplication)->identity_number) }}"  required="true" placeholder="">
            {!! $errors->first('identity_number', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
</div>


<div class="row">
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('country_id') ? 'has-error' : '' }}">
        <label for="country_id" class="control-label">{{ trans('search_applications.country_id') }}</label><text style="color:red;"><b> *</b></text>
            <select class="form-control select2bs4" id="country_id" name="country_id" required="true">
            	    <option value="" style="display: none;" {{ old('country_id', optional($searchApplication)->country_id ?: '') == '' ? 'selected' : '' }} disabled selected>{{ trans('search_applications.country_id__placeholder') }}</option>
            	@foreach ($countries as $key => $country)
    			    <option value="{{ $key }}" {{ old('country_id', optional($searchApplication)->country_id) == $key ? 'selected' : '' }}>
    			    	{{ $country }}
    			    </option>
    			@endforeach
            </select>

            {!! $errors->first('country_id', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('region_id') ? 'has-error' : '' }}">
        <label for="region_id" class="control-label">{{ trans('search_applications.region_id') }}</label>
            <select class="form-control select2bs4" id="region_id" name="region_id">
            	    <option value="" style="display: none;" {{ old('region_id', optional($searchApplication)->region_id ?: '') == '' ? 'selected' : '' }} disabled selected>{{ trans('search_applications.region_id__placeholder') }}</option>
            	@foreach ($regions as $key => $region)
    			    <option value="{{ $key }}" {{ old('region_id', optional($searchApplication)->region_id) == $key ? 'selected' : '' }}>
    			    	{{ $region }}
    			    </option>
    			@endforeach
            </select>

            {!! $errors->first('region_id', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
   <div class="col-md-4">
    <div class="form-group {{ $errors->has('district_id') ? 'has-error' : '' }}">
        <label for="district_id" class="control-label">{{ trans('search_applications.district_id') }}</label>
            <select class="form-control select2bs4" id="district_id" name="district_id">
            	    <option value="" style="display: none;" {{ old('district_id', optional($searchApplication)->district_id ?: '') == '' ? 'selected' : '' }} disabled selected>{{ trans('search_applications.district_id__placeholder') }}</option>
            	@foreach ($districts as $key => $district)
    			    <option value="{{ $key }}" {{ old('district_id', optional($searchApplication)->district_id) == $key ? 'selected' : '' }}>
    			    	{{ $district }}
    			    </option>
    			@endforeach
            </select>

            {!! $errors->first('district_id', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
</div>


<div class="row">
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('email_address') ? 'has-error' : '' }}">
        <label for="email_address" class="control-label">{{ trans('search_applications.email_address') }}</label>
            <input class="form-control" name="email_address" type="text" id="email_address" value="{{ old('email_address', optional($searchApplication)->email_address) }}" maxlength="191" placeholder="">
            {!! $errors->first('email_address', '<p class="help-block">:message</p>') !!}
        </div>
  </div>
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('mobile_number') ? 'has-error' : '' }}">
        <label for="mobile_number" class="control-label">{{ trans('search_applications.mobile_number') }}</label><text style="color:red;"><b> * 07XXXXXXXX</b></text>
            <input class="form-control" name="mobile_number" type="text" id="mobile_number" value="{{ old('mobile_number', optional($searchApplication)->mobile_number) }}" required="true" placeholder="07XXXXXXXX">
            {!! $errors->first('mobile_number', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
</div>
