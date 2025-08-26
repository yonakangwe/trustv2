<div class="row">
  <div class="col-md-8">
    <div class="form-group {{ $errors->has('district_id') ? 'has-error' : '' }}">
        <label for="district_id" class="control-label">{{ trans('consent_land_applications.district_id') }} Where the land is located<span style="color:red;">***</span></label>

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
  <div class="col-md-8">
    <div class="form-group {{ $errors->has('place') ? 'has-error' : '' }}">
        <label for="place" class="control-label">Land Location(e.g Town council,Municipal council,District Council)<span style="color:red;">***</span></label>
            <input class="form-control" name="place" type="text" id="place" value="{{ old('place', optional($consentApplication)->place) }}" minlength="1" maxlength="60" required="true" placeholder="">
            {!! $errors->first('place', '<p class="help-block">:message</p>') !!}

    </div>
  </div>
</div>


<div class="row">
  <div class="col-md-8">
    <div class="form-group {{ $errors->has('attachment') ? 'has-error' : '' }}">
        <label for="attachment" class="control-label">Attach application letter and relevant land acquisition documents(Combine them in single file)<span style="color:red;">***</span></label>
            <input class="form-control" name="attachment" type="file" id="attachment" value="{{ old('attachment', optional($consentApplication)->attachment) }}" minlength="1" maxlength="90" required="true" placeholder="{{ trans('consent_land_applications.attachment__placeholder') }}">
            {!! $errors->first('attachment', '<p class="help-block">:message</p>') !!}

            @if(optional($consentApplication)->attachment)
            <label for="attachments" class="col-sm-6 col-form-label"> <a
                    href="/{{ optional($consentApplication)->attachment }}">Preview/Download attached document</a> </label>
          @else
          <label for="attachments" class="col-sm-2 col-form-label"><span class="badge bg-danger">No
              file</span> </label>
          @endif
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
