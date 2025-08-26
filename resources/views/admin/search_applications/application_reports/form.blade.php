<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('trust_name') ? 'has-error' : '' }}">
        <label for="trust_name" class="control-label col-md-6">Trust Name</label>
        <div class="col-md-12">
          <input class="form-control" type="text" value="{{ $searchApplication->trust_name }}" disabled>
          <input type="hidden" name="trust_application_progress_id" value="{{ $trustApplicationProgressID }}">
          <input type="hidden" name="application_id" value="{{ $searchApplication->application_id }}">
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('trust_category_name') ? 'has-error' : '' }}">
        <label for="trust_category_name" class="control-label col-md-6">Trust Category </label>
        <div class="col-md-12">
          <textarea class="form-control" type="text" rows="1" disabled>{{ optional($searchApplication->trustCategory)->name }}"</textarea>
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('trust_postal_address') ? 'has-error' : '' }}">
        <label for="trust_postal_address" class="control-label col-md-6">Trust Postal Address </label>
        <div class="col-md-12">
          <textarea class="form-control" type="text" rows="2" disabled>{{ $searchApplication->trust_postal_address }}"</textarea>
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('trust_description') ? 'has-error' : '' }}">
        <label for="trust_description" class="control-label col-md-6">Trust Description</label>
        <div class="col-md-12">
          <textarea class="form-control" type="text" name="id" rows="2" disabled>{{ $searchApplication->description }}</textarea>
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('trust_incorporation_status') ? 'has-error' : '' }}">
        <label for="trust_incorporation_status" class="col-md-6 control-label">Does this Trust Exists?</label>
            <div class="checkbox">
                <label for="trust_incorporation_status_1" class="col-md-6">
                	<input id="trust_incorporation_status_1"  name="trust_incorporation_status" type="checkbox" value="1">
                    Yes
                </label>
            </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('trust_incorporation_id') ? 'has-error' : '' }}" id="trust_incorporation">
        <label for="trust_incorporation_id" class="control-label col-md-6">Search Trust Incorporation</label>
        <div class="col-md-12">
          <select class="form-control select2bs4" id="trust_incorporation_id" name="trust_incorporation_id" required>
            	@foreach ($trustIncorporations as $key => $value)
    			    <option value="{{ $key }}">
    			    	{{ $value }}
    			    </option>
    		    	@endforeach
            </select>

        </div>
    </div>
  </div>
</div>

<script>
$(function(){
   $('#trust_incorporation').hide();
   $('#trust_incorporation_id').attr('required', false);
});

$("#trust_incorporation_status_1").change(function() {
  if(this.checked) {
    $('#trust_incorporation').show();
    $('#trust_incorporation_id').attr('required', true);
  }else{
    $('#trust_incorporation').hide();
    $('#trust_incorporation_id').attr('required', false);
  }
})
</script>
