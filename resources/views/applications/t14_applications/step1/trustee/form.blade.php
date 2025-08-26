<div class="row">
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('first_name') ? 'has-error' : '' }}">
        <label for="first_name" class="control-label">{{ trans('trustees.first_name') }}<span class="help-block"  style="color:red;">***</span></label>
        <div class="col-md-10">
            <input class="form-control" name="first_name" type="text" id="first_name" value="{{ old('first_name', optional($trustee)->first_name) }}" minlength="2" maxlength="20" required="true" placeholder="">
            {!! $errors->first('first_name', '<p class="help-block">:message</p>') !!}
              <input type="hidden" name="t14_application_id" value="{{$t14ApplicationID}}">
        </div>
    </div>

  </div>
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('middle_name') ? 'has-error' : '' }}">
        <label for="middle_name" class="control-label">{{ trans('trustees.middle_name') }}</label>
        <div class="col-md-10">
            <input class="form-control" name="middle_name" type="text" id="middle_name" value="{{ old('middle_name', optional($trustee)->middle_name) }}" minlength="2"  maxlength="20" placeholder="">
            {!! $errors->first('middle_name', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('last_name') ? 'has-error' : '' }}">
        <label for="last_name" class="control-label">{{ trans('trustees.last_name') }}<span class="help-block"  style="color:red;">***</span></label>
        <div class="col-md-10">
            <input class="form-control" name="last_name" type="text" id="last_name" value="{{ old('last_name', optional($trustee)->last_name) }}" minlength="2" maxlength="20" required="true" placeholder="">
            {!! $errors->first('last_name', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>


<div class="row">
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('nationality') ? 'has-error' : '' }}">
        <label for="nationality" class="control-label">Nationality<span class="help-block"  style="color:red;">***</span></label>
          <select class="form-control select2bs4" id="nationality" name="nationality" required>
          <option value="" style="display: none;" {{ old('ward_id', optional($trustee)->ward_id ?: '') == '' ? 'selected' : '' }} disabled selected>Choose Nationality</option>
            	@foreach ([1 =>"Tanzanian",2=>"Non Tanzanian"] as $key => $value)
    			    <option value="{{ $key }}" {{ old('nationality', optional($trustee)->nationality) == $key ? 'selected' : '' }}>
    			    	{{ $value }}
    			    </option>
    		    	@endforeach
            </select>
            {!! $errors->first('nationality', '<p class="help-block">:message</p>') !!}
      </div>
  </div>

</div>


<div class="row">
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('region_id') ? 'has-error' : '' }}">
        <label for="region_id" class="control-label">Residence-Region</label>
        <div class="">
          <select class="form-control select2bs4" id="region_id{{$uniqueID}}" name="region_id" onchange="getDistricts($(this).val())" required="true">><option value="" disabled="true" selected="true" ---Select Region--</option>
            	@foreach ($regions as $key => $region)
    			    <option value="{{ $key }}" {{ old('region_id', optional($trustee)->region_id) == $key ? 'selected' : '' }}>
    			    	{{ $region }}
    			    </option>
    		     	@endforeach
            </select>
            {!! $errors->first('region_id', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
   </div>
<div class="col-md-4">
  <div class="form-group" >
      <label for="district_id{{$uniqueID}}" class="control-label">District(Choose region first)<span style="color:red;">***</span></label>
          <select class="form-control select2bs4" id="district_id{{$uniqueID}}"  name="district_id" onchange="getWards($(this).val())" required="true"><option value="" disabled="true" selected="true" >Choose Region</option></select>

      </div>
   </div>

  <div class="col-md-4">
      <div class="form-group">
          <label for="ward_id{{$uniqueID}}" class="control-label">Ward(Choose district first)<span style="color:red;">***</span></label>
              <select class="form-control select2bs4" id="ward_id{{$uniqueID}}" name="ward_id" required="true"> ><option value="" disabled="true" selected="true">-----</option></select>
      </div>
  </div>
</div>

<div class="row">
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('identity_type_id') ? 'has-error' : '' }}">
        <label for="identity_type_id" class="control-label">Choose Identity Type<span class="help-block"  style="color:red;">***</span></label>
          <select class="form-control select2bs4" id="identity_type_id" name="identity_type_id" required>
          <option value="" style="display: none;" {{ old('identity_type_id', optional($trustee)->identity_type_id ?: '') == '' ? 'selected' : '' }} disabled selected>Choose Nationality</option>
              @foreach ($identity_types as $key => $value)
              <option value="{{ $key }}" {{ old('identity_type_id', optional($trustee)->identity_type_id) == $key ? 'selected' : '' }}>
                {{ $value }}
              </option>
              @endforeach
            </select>
            {!! $errors->first('identity_type_id', '<p class="help-block">:message</p>') !!}
      </div>
  </div>

  <div class="col-md-4">
    <div class="form-group {{ $errors->has('national_identity') ? 'has-error' : '' }}">
        <label for="national_identity" class="control-label">{{ trans('trustees.national_identity') }}<span class="help-block"  style="color:red;">***</span></label>
            <input class="form-control" name="identity_number" type="text" id="identity_number" value="{{ old('identity_number', optional($trustee)->identity_number) }}" minlength="2" maxlength="20" required="true" placeholder="">
            {!! $errors->first('identity_number', '<p class="help-block">:message</p>') !!}
    </div>
  </div>

    @if(optional($trustee)->copy_identity)

      <div class="col-md-4">
        <div class="form-group {{ $errors->has('copy_identity') ? 'has-error' : '' }}">
            <label for="copy_identity" class="control-label">Copy Of Identity<span class="help-block"  style="color:red;">***(pdf)</span></label>
                <input class="form-control" name="copy_identity" type="file" id="copy_identity" value="{{ old('copy_identity', optional($trustee)->copy_identity) }}" placeholder="">
                {!! $errors->first('copy_identity', '<p class="help-block">:message</p>') !!}
                <label for="attachments" class="col-sm-4 col-form-label"> <a  href="/{{ optional($trustee)->copy_identity }}">Preview</a> </label>
        </div>
      </div>

    @else
        <div class="col-md-4">
          <div class="form-group {{ $errors->has('copy_identity') ? 'has-error' : '' }}">
              <label for="copy_identity" class="control-label">Copy Of Identity<span class="help-block"  style="color:red;">***(pdf)</span></label>
                  <input class="form-control" name="copy_identity" type="file" id="copy_identity" value="{{ old('copy_identity', optional($trustee)->copy_identity) }}" required="true" placeholder="">
                  {!! $errors->first('copy_identity', '<p class="help-block">:message</p>') !!}
                  <label for="attachments" class="col-sm-4 col-form-label"><span class="badge bg-danger">No file</span> </label>
          </div>
        </div>
    @endif
  
</div>

<div class="row">
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('postal_address') ? 'has-error' : '' }}">
        <label for="postal_address" class="control-label">{{ trans('trustees.postal_address') }}</label>
        <div class="col-md-10">
            <input class="form-control" name="postal_address" type="text" id="postal_address" value="{{ old('postal_address', optional($trustee)->postal_address) }}" minlength="5" maxlength="191" required="true" placeholder="">
            {!! $errors->first('postal_address', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('phone_number') ? 'has-error' : '' }}">
        <label for="phone_number" class="control-label">{{ trans('trustees.phone_number') }}<span class="help-block"  style="color:red;">***</span></label>
        <div class="col-md-10">
            <input class="form-control" name="phone_number" type="text" id="phone_number" value="{{ old('phone_number', optional($trustee)->phone_number) }}"minlength="10" maxlength="15" required="true" placeholder="">
            {!! $errors->first('phone_number', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('fax') ? 'has-error' : '' }}">
        <label for="fax" class="control-label">{{ trans('trustees.fax') }}</label>
        <div class="col-md-10">
            <input class="form-control" name="fax" type="text" id="fax" value="{{ old('fax', optional($trustee)->fax) }}" maxlength="20" placeholder="">
            {!! $errors->first('fax', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>

</div>

<div class="row">
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('house_number') ? 'has-error' : '' }}">
        <label for="house_number" class="control-label">{{ trans('trustees.house_number') }}</label>
        <div class="col-md-10">
            <input class="form-control" name="house_number" type="text" id="house_number" value="{{ old('house_number', optional($trustee)->house_number) }}"  minlength="1" minlength="20" placeholder="">
            {!! $errors->first('house_number', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('email_address') ? 'has-error' : '' }}">
        <label for="email_address" class="control-label">{{ trans('trustees.email_address') }}</label>
        <div class="col-md-10">
            <input class="form-control" name="email_address" type="text" id="email_address" value="{{ old('email_address', optional($trustee)->email_address) }}" maxlength="45" placeholder="">
            {!! $errors->first('email_address', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
  

 @if(optional($trustee)->photo)

  <div class="col-md-4">
    <div class="form-group {{ $errors->has('photo') ? 'has-error' : '' }}">
        <label for="photo" class="control-label">{{ trans('trustees.photo') }}<span class="help-block"  style="color:red;">***(Recent photo taken in 3months)</span></label>
        <div class="col-md-10">
            <input class="form-control" name="photo" type="file" id="photo" value="{{ old('photo', optional($trustee)->photo) }}">
            {!! $errors->first('photo', '<p class="help-block">:message</p>') !!}
            <label for="attachments" class="col-sm-4 col-form-label"> <a  href="/{{ optional($trustee)->photo }}">Preview</a> </label>

        </div>
    </div>
  </div>

@else
<div class="col-md-4">
  <div class="form-group {{ $errors->has('photo') ? 'has-error' : '' }}">
      <label for="photo" class="control-label">{{ trans('trustees.photo') }}<span class="help-block"  style="color:red;">***(png,jpg,jpeg)</span></label>
      <div class="col-md-10">
          <input class="form-control" name="photo" type="file" id="photo" value="{{ old('photo', optional($trustee)->photo) }}" required>
          {!! $errors->first('photo', '<p class="help-block">:message</p>') !!}
          <label for="attachments" class="col-sm-4 col-form-label"> <span class="badge bg-danger">No file</span> </label>

      </div>
  </div>
</div>
@endif

</div>


<div class="row">
    @if(optional($trustee)->cv)
      <div class="col-md-4">
        <div class="form-group {{ $errors->has('cv') ? 'has-error' : '' }}">
            <label for="cv" class="control-label">Copy Of CV<span class="help-block"  style="color:red;">***(pdf)</span></label>
                <input class="form-control" name="cv" type="file" id="cv" value="{{ old('cv', optional($trustee)->cv) }}">
                {!! $errors->first('cv', '<p class="help-block">:message</p>') !!}
                <label for="attachments" class="col-sm-4 col-form-label"> <a  href="/{{ optional($trustee)->cv }}">Preview</a> </label>
        </div>
      </div>
    @else
    <div class="col-md-4">
      <div class="form-group {{ $errors->has('cv') ? 'has-error' : '' }}">
          <label for="cv" class="control-label">Copy Of CV<span class="help-block"  style="color:red;">***(pdf)</span></label>
              <input class="form-control" name="cv" type="file" id="cv" value="{{ old('cv', optional($trustee)->cv) }}" required="true">
              {!! $errors->first('cv', '<p class="help-block">:message</p>') !!}
              <label for="attachments" class="col-sm-4 col-form-label"><span class="badge bg-danger">No file</span></label>
      </div>
    </div>
    @endif
        
</div>


<script>

function getDistricts(id){
  $.post("{{route('admin.district.partial.index')}}",
    {regionID: id,_token:"{{csrf_token()}}"},
    function(data){
        $("#district_id{{$uniqueID}}").html(data);
        $("#ward_id{{$uniqueID}}").html("<option value=''>Choose District</option>");
    });
}

function getWards(id){
  $.post("{{route('admin.ward.partial.index')}}",
    {districtID: id,_token:"{{csrf_token()}}"},
    function(data){
        $("#ward_id{{$uniqueID}}").html(data);
    });
}
</script>
