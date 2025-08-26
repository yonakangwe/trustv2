<div class="row">
  <div class="col-md-6 ">
    <div class="form-group {{ $errors->has('country_id') ? 'has-error' : '' }}">
        <label for="country_id" class="control-label">We are ordinarly residence in the Territory <span style="color:red;">***</span></label>
        <div class="">
          <select class="form-control select2bs4" id="country_id" name="country_id" required>
            	<option value="220" selected>Tanzania</option>
            	@foreach ($countries as $key => $country)
    			    <option value="{{ $key }}" {{ old('country_id', optional($t16Application->trustPostalAddress)->country_id) == $key ? 'selected' : '' }}>
    			    	{{ $country }}
    			    </option>
    		    	@endforeach
            </select>
            {!! $errors->first('country_id', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>
@if(!isset($wards))
<div class="row _location{{$uniqueID}}" style="display:none;">
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('region_id') ? 'has-error' : '' }}">
        <label for="region_id" class="control-label">Region<span style="color:red;">***</span></label>
        <div class="">
          <select class="form-control select2bs4" id="region_id{{$uniqueID}}"  onchange="getDistricts($(this).val())"><option value="" disabled="true" selected="true">Select Region</option>
            	@foreach ($regions as $key => $region)
    			    <option value="{{ $key }}" {{ old('region_id', optional($t16Application)->region_id) == $key ? 'selected' : '' }}>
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
      <label for="district_id{{$uniqueID}}" class="control-label">District<span style="color:red;">***</span></label>
          <select class="form-control select2bs4" id="district_id{{$uniqueID}}"  onchange="getWards($(this).val())"><option value="" disabled="true" selected="true">Choose Region First</option></select>

      </div>
   </div>

  <div class="col-md-4">
      <div class="form-group">
          <label for="ward_id{{$uniqueID}}" class="control-label">Ward<span style="color:red;">***</span></label>
              <select class="form-control select2bs4" id="ward_id{{$uniqueID}}" name="ward_id" ><option value="" disabled="true" selected="true">Choose District First</option></select>
      </div>
  </div>
</div>
@else

<div class="row _location{{$uniqueID}}" style="display:none;">
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('region_id') ? 'has-error' : '' }}">
        <label for="region_id{{$uniqueID}}" class="control-label">Region<span style="color:red;">***</span></label>
        <div class="">
          <select class="form-control select2bs4" id="region_id{{$uniqueID}}"  onchange="getDistricts($(this).val())">
            	@foreach ($regions as $key => $region)
    			    <option value="{{ $key }}" {{ old('region_id', optional($t16Application)->region_id) == $key ? 'selected' : '' }}>
    			    	{{ $region }}
    			    </option>
    		     	@endforeach
          </select>
        </div>
    </div>
   </div>
<div class="col-md-4">
  <div class="form-group" >
      <label for="district_id{{$uniqueID}}" class="control-label">District<span style="color:red;">***</span></label>
          <select class="form-control select2bs4" id="district_id{{$uniqueID}}"  onchange="getWards($(this).val())">
          @foreach ($districts as $key => $district)
          <option value="{{ $key }}" {{ old('district_id', optional($t16Application)->district_id) == $key ? 'selected' : '' }}>
            {{ $district }}
          </option>
          @endforeach
        </select>
      </div>
   </div>
  <div class="col-md-4">
      <div class="form-group">
          <label for="ward_id{{$uniqueID}}" class="control-label">Ward<span style="color:red;">***</span></label>
              <select class="form-control select2bs4" name="ward_id" id="ward_id{{$uniqueID}}">
              @foreach ($wards as $key => $ward)
              <option value="{{ $key }}" {{ old('ward_id', optional($t16Application)->ward_id) == $key ? 'selected' : '' }}>
                {{ $ward }}
              </option>
              @endforeach
            </select>
      </div>
  </div>
</div>
@endif
<div class="row">
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('box_number') ? 'has-error' : '' }}">
        <label for="box_number" class="control-label">P.O Box Number<span style="color:red;">***</span></label>
        <div class="">
            <input class="form-control" name="box_number" type="text" id="box_number" value="{{ old('box_number', optional($t16Application)->box_number) }}" minlength="1" maxlength="191" required="true" placeholder="">
            {!! $errors->first('box_number', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12 ">
    <div class="form-group {{ $errors->has('date_of_minute') ? 'has-error' : '' }}">
        <label for="date_of_minute" class="control-label col-md-6">Date of Minutes approving the change<span style="color:red;">***</span></label>
        <div class="col-md-6">
            <input class="form-control" name="date_of_minute" type="date" id="date_of_minute" value="{{ old('date_of_minute', optional($t16Application)->date_of_minute) }}" required="true" placeholder="">
            {!! $errors->first('date_of_minute', '<p class="help-block">:message</p>') !!}
        </div>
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

$('#trust_category_id').change(function(){
  if($(this).val() == 6){
    $("._trust_category_name").show();
     $('#trust_category_name').attr('required', true);
  }else{
    $("._trust_category_name").hide();
    $('#trust_category_name').attr('required',false);
  }
})

$('#country_id').change(function(){
  if($(this).val() == 220){
    $("._location{{$uniqueID}}").show();
    $('#region_id{{$uniqueID}}').attr('required', true);
    $('#district_id{{$uniqueID}}').attr('required', true);
    $('#ward_id{{$uniqueID}}').attr('required', true);
  }else{
    $("._location{{$uniqueID}}").hide();
    $('#region_id{{$uniqueID}}').attr('required',false);
    $('#district_id{{$uniqueID}}').attr('required',false);
    $('#ward_id{{$uniqueID}}').attr('required',false);
  }
})


$(function(){
  let selectedValue = $("#trust_category_id").children("option:selected").val();
  if(selectedValue == 6){
    $("._trust_category_name").show();
    $('#trust_category_name').attr('required', true);
  }else{
    $("._trust_category_name").hide();
    $('#trust_category_name').attr('required',false);
  }
});

$(function(){
  let selectedValue = $("#country_id").children("option:selected").val();
  if(selectedValue == 220){
    $("._location{{$uniqueID}}").show();
    $('#region_id{{$uniqueID}}').attr('required', true);
    $('#district_id{{$uniqueID}}').attr('required', true);
    $('#ward_id{{$uniqueID}}').attr('required', true);
  }else{
    $("._location{{$uniqueID}}").hide();
    $('#region_id{{$uniqueID}}').attr('required',false);
    $('#district_id{{$uniqueID}}').attr('required',false);
    $('#ward_id{{$uniqueID}}').attr('required',false);
  }
});
</script>
@endpush
