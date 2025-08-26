<div class="row">
  <div class="col-md-8">
    <div class="form-group {{ $errors->has('trustee_id') ? 'has-error' : '' }}">
        <label for="trustee_id" class="control-label">Select Trustee<span style="color:red;">***</span></label>
            <select class="form-control select2bs4" id="trustee_id" name="trustee_id">
            	    <option value="" style="display: none;" {{ old('trustee_id', optional($t14NotificationDeath)->trustee_id ?: '') == '' ? 'selected' : '' }} disabled selected>Choose trustee</option>
            	@foreach ($trustees as $key => $trustee)
    			    <option value="{{ $trustee->id }}" {{ old('trustee_id', optional($t14NotificationDeath)->trustee_id) == $trustee->id ? 'selected' : '' }}>
    			    	{{ $trustee->first_name }} &nbsp; {{ $trustee->last_name }}
    			    </option>
    			    @endforeach
            </select>
            {!! $errors->first('trustee_id', '<p class="help-block">:message</p>') !!}
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-8">
    <div class="form-group {{ $errors->has('date_of_death') ? 'has-error' : '' }}">
        <label for="date_of_death" class="control-label">Date of Death<span style="color:red;">***</span></label>
            <input class="form-control" name="date_of_death" type="date" id="date_of_death" value="{{ old('date_of_death', optional($t14NotificationDeath)->date_of_death) }}"  required="true" placeholder="">
            {!! $errors->first('date_of_death', '<p class="help-block">:message</p>') !!}
    </div>
  </div>
</div>

@if(optional($t14NotificationDeath)->death_attachment)
  <div class="row">
    <div class="col-md-8">
      <div class="form-group {{ $errors->has('death_attachment') ? 'has-error' : '' }}">
          <label for="death_attachment" class="control-label">Please attach certificate of death/burial permit<span style="color:red;">***</span></label>
              <input class="form-control" name="death_attachment" type="file" id="death_attachment" value="{{ old('death_attachment', optional($t14NotificationDeath)->death_attachment) }}" placeholder="{{ trans('consent_land_applications.death_attachment__placeholder') }}">
              {!! $errors->first('death_attachment', '<p class="help-block">:message</p>') !!}
              <label for="death_attachments" class="col-sm-6 col-form-label"> <a
                      href="/{{ optional($t14NotificationDeath)->death_attachment }}">Preview/Download attached document</a> </label>
            
      </div>
    </div>
  </div>
@else
  <div class="row">
    <div class="col-md-8">
      <div class="form-group {{ $errors->has('death_attachment') ? 'has-error' : '' }}">
          <label for="death_attachment" class="control-label">Please attach certificate of death/burial permit<span style="color:red;">***(pdf)</span></label>
              <input class="form-control" name="death_attachment" type="file" id="death_attachment" value="{{ old('death_attachment', optional($t14NotificationDeath)->death_attachment) }}"  required="true" placeholder="{{ trans('consent_land_applications.death_attachment__placeholder') }}">
              {!! $errors->first('death_attachment', '<p class="help-block">:message</p>') !!}
            <label for="death_attachments" class="col-sm-2 col-form-label"><span class="badge bg-danger">No file</span> </label>

      </div>
    </div>
  </div>
@endif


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
