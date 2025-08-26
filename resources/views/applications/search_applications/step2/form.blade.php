<div class="row">
<div class="col-md-6">
  <div class="form-group {{ $errors->has('trust_category_id') ? 'has-error' : '' }}">
      <label for="trust_category_id" class="control-label">{{ trans('search_applications.trust_category_id') }}</label><text style="color:red;"><b> *</b></text>

          <select class="form-control select2bs4" id="trust_category_id" name="trust_category_id">
          	    <option value="" style="display: none;" {{ old('trust_category_id', optional($searchApplication)->trust_category_id ?: '') == '' ? 'selected' : '' }} disabled selected>{{ trans('search_applications.trust_category_id__placeholder') }}</option>
          	@foreach ($trustCategories as $key => $trustCategory)
  			    <option value="{{ $key }}" {{ old('trust_category_id', optional($searchApplication)->trust_category_id) == $key ? 'selected' : '' }}>
  			    	{{ $trustCategory }}
  			    </option>
  		    	@endforeach
          </select>

          {!! $errors->first('trust_category_id', '<p class="help-block">:message</p>') !!}
      </div>
  </div>
<div class="col-md-6">
  <div class="form-group {{ $errors->has('trust_name') ? 'has-error' : '' }}">
      <label for="trust_name" class="control-label">{{ trans('search_applications.trust_name') }}</label><text style="color:red;"><b> *</b></text>
          <input class="form-control" name="trust_name" type="text" id="trust_name" value="{{ old('trust_name', optional($searchApplication)->trust_name) }}" minlength="10" maxlength="191" required="true" placeholder="">
          {!! $errors->first('trust_name', '<p class="help-block">:message</p>') !!}
      </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
  <div class="form-group {{ $errors->has('trust_postal_address') ? 'has-error' : '' }}">
      <label for="trust_postal_address" class="control-label">{{ trans('search_applications.trust_postal_address') }}</label><text style="color:red;"><b> *</b></text>

          <input class="form-control" name="trust_postal_address" type="text" id="trust_postal_address" value="{{ old('trust_postal_address', optional($searchApplication)->trust_postal_address) }}" minlength="10" maxlength="191" required="true" placeholder="">
          {!! $errors->first('trust_postal_address', '<p class="help-block">:message</p>') !!}
      </div>
  </div>
<div class="col-md-6">
  <div class="form-group {{ $errors->has('description') ? 'has-error' : '' }}">
      <label for="description" class="control-label">{{ trans('search_applications.description') }}</label><text style="color:red;"><b> *</b></text>

          <textarea class="form-control" name="description" cols="50" rows="5" id="description" required="true"></textarea>
          {!! $errors->first('description', '<p class="help-block">:message</p>') !!}
      </div>
  </div>
</div>
