<?php
  $uniqueID = sha1(time().uniqid());
?>
<div class="row">
  <div class="col-md-6">
      <div class="form-group clearfix">
       <div class="icheck-primary d-inline">
          <input type="radio" class="check-new" id="new" name="existing_status" value="0"  {{ old('existing_status', optional($trustIncorporation)->existing_status) == 0 ? 'checked' : '' }} required >
         <label for="staff">
           <h5>Register New Trust Incorporation &nbsp;<span class="badge badge-danger">New</span></h5>
         </label>
       </div>
     </div>
  </div>
  <div class="col-md-6">
    <div class="form-group clearfix">
       <div class="icheck-primary d-inline">
         <input type="radio" class="check-existing" id="existing"  name="existing_status" value="1" {{ old('existing_status', optional($trustIncorporation)->existing_status) == 1 ? 'checked' : '' }} required>
         <label for="student">
           <h5>Already Registered Trust Incorporation &nbsp;<span class="badge badge-success">Existing</span></h5>
         </label>
       </div>
      </div>
  </div>
</div>
<div class="row" id="existing_row">
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('certificate_number') ? 'has-error' : '' }}">
        <label for="certificate_number" class="control-label">Certificate Number<span style="color:red;">***</span></label>
        <input class="form-control" name="certificate_number" type="text" id="certificate_number" value="{{ old('certificate_number', optional($trustIncorporation)->certificate_number) }}">
        {!! $errors->first('certificate_number', '<p class="help-block">:message</p>') !!}
    </div>
  </div>

  <div class="col-md-4">
    <div class="form-group {{ $errors->has('year_registration') ? 'has-error' : '' }}">
        <label for="year_registration" class="control-label ">Year of Registrations<span style="color:red;">***</span></label>
        <select class="form-control select2bs4" id="year_registration" name="year_registration">
        <option value="" style="display: none;" {{ old('year', optional($trustIncorporation)->year_registration ?: '') == '' ? 'selected' : '' }} disabled selected>Select Year Of Registration</option>
            @foreach ($years as $key => $year)
            <option value="{{ $key }}" {{ old('year', optional($trustIncorporation)->year_registration) == $key ? 'selected' : '' }}>
              {{ $year }}
            </option>
            @endforeach
          </select>

          {!! $errors->first('year_registration', '<p class="help-block">:message</p>') !!}
      </div>
    </div>
    <div class="col-md-4">

    </div>
</div>


<div class="row">
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('trust_category_id') ? 'has-error' : '' }}">
        <label for="trust_category_id" class="control-label">{{ trans('trust_incorporations.trust_category_id') }}</label>
        <select class="form-control select2bs4" id="trust_category_id" name="trust_category_id" required>
        <option value="" style="display: none;" {{ old('trust_category_id', optional($trustIncorporation)->trust_category_id ?: '') == '' ? 'selected' : '' }} disabled selected>{{ trans('trust_incorporations.trust_category_id__placeholder') }}</option>
            @foreach ($trustCategories as $key => $trustCategory)
            <option value="{{ $key }}" {{ old('trust_category_id', optional($trustIncorporation)->trust_category_id) == $key ? 'selected' : '' }}>
              {{ $trustCategory }}
            </option>
        @endforeach
          </select>

          {!! $errors->first('trust_category_id', '<p class="help-block">:message</p>') !!}
      </div>
   </div>
    <div class="col-md-6 _trust_category_name" style="display:none;">
      <div class="form-group {{ $errors->has('trust_category_name') ? 'has-error' : '' }}">
            <label for="trust_category_name" class="control-label">{{ trans('trust_incorporations.trust_category_name') }}</label>
              <input class="form-control" name="trust_category_name" type="text" id="trust_category_name" value="{{ old('trust_category_name', optional($trustIncorporation)->trust_category_name) }}" maxlength="191" placeholder="" required>
              {!! $errors->first('trust_category_name', '<p class="help-block">:message</p>') !!}
      </div>
    </div>
</div>



<div class="row">

  @if(optional($trustIncorporation)->cert_registrar_political_parties)
      <div class="col-md-4" style="display:none;" id="cert_registrar_political_parties">
        <div class="form-group {{ $errors->has('path') ? 'has-error' : '' }}">
            <label for="path" class=" control-label">Attach Certificate of registration from Registrar of Political Parties<span style="color:red;">*(pdf)</span></label>
              <input type="file" class="form-control" id="cert_registrar_political_parties_id" name="cert_registrar_political_parties" value ="{{ asset(optional($trustIncorporation)->cert_registrar_political_parties) }}">
              @if(isset($trustIncorporation->cert_registrar_political_parties))
              <a href="{{ asset($trustIncorporation->cert_registrar_political_parties) }}">preview</a>
              @endif
        </div>
      </div>
  @else
    <div class="col-md-4" style="display:none;" id="cert_registrar_political_parties">
      <div class="form-group {{ $errors->has('path') ? 'has-error' : '' }}">
          <label for="path" class=" control-label">Attach Certificate of registration from Registrar of Political Parties<span style="color:red;">*(pdf)</span></label>
            <input type="file" class="form-control" id="cert_registrar_political_parties_id" name="cert_registrar_political_parties" value ="{{ asset(optional($trustIncorporation)->cert_registrar_political_parties) }}" required>
            <label for="attachments" class="col-sm-4 col-form-label"> <span class="badge bg-danger">No file</span> </label>
      </div>
    </div>
  @endif



  @if(optional($trustIncorporation)->cert_registrar_mha)
    <div class="col-md-4" style="display:none;" id="cert_registrar_mha">
      <div class="form-group {{ $errors->has('cert_registrar_mha') ? 'has-error' : '' }}">
          <label for="cert_registrar_mha" class=" control-label">Attach Certificate of registration from Registrar of Societies Ministry of  Home<span style="color:red;">*(pdf)</span></label>
            <input type="file" class="form-control" id="cert_registrar_mha_id" name="cert_registrar_mha" value ="{{ asset(optional($trustIncorporation)->cert_registrar_mha)}}">
            @if(isset($trustIncorporation->cert_registrar_mha))
            <a href="{{ asset($trustIncorporation->cert_registrar_mha) }}">preview</a>
            @endif
      </div>
    </div>

  @else
  <div class="col-md-4" style="display:none;" id="cert_registrar_mha">
    <div class="form-group {{ $errors->has('cert_registrar_mha') ? 'has-error' : '' }}">
        <label for="cert_registrar_mha" class=" control-label">Attach Certificate of registration from Registrar of Societies Ministry of  Home<span style="color:red;">*(pdf)</span></label>
          <input type="file" class="form-control" id="cert_registrar_mha_id" name="cert_registrar_mha" value ="{{ asset(optional($trustIncorporation)->cert_registrar_mha)}}" required="true">
          <label for="attachments" class="col-sm-4 col-form-label"> <span class="badge bg-danger">No file</span> </label>
    </div>
  </div>
@endif


@if(optional($trustIncorporation)->cert_registrar_mha)
  <div class="col-md-4" style="display:none;" id="cert_registration_bmt">
    <div class="form-group {{ $errors->has('cert_registration_bmt') ? 'has-error' : '' }}">
        <label for="cert_registration_bmt" class=" control-label">Attach Certificate of registration from National Sports Council (BMT)<span style="color:red;">*(pdf)</span></label>
          <input type="file" class="form-control" id="cert_registration_bmt_id" name="cert_registration_bmt" value ="{{ asset(optional($trustIncorporation)->cert_registration_bmt) }}">
          @if(isset($trustIncorporation->cert_registration_bmt))
          <a href="{{ asset($trustIncorporation->cert_registration_bmt) }}">preview</a>
          @endif
  </div>
  </div>
  @else
  <div class="col-md-4" style="display:none;" id="cert_registration_bmt">
    <div class="form-group {{ $errors->has('cert_registration_bmt') ? 'has-error' : '' }}">
        <label for="cert_registration_bmt" class=" control-label">Attach Certificate of registration from National Sports Council (BMT)<span style="color:red;">*(pdf)</span></label>
          <input type="file" class="form-control" id="cert_registration_bmt_id" name="cert_registration_bmt" value ="{{ asset(optional($trustIncorporation)->cert_registration_bmt) }}" required="true">
          <label for="attachments" class="col-sm-4 col-form-label"> <span class="badge bg-danger">No file</span> </label>
  </div>
  </div>
@endif
    

@if(optional($trustIncorporation)->cert_registration_basata)
  <div class="col-md-4" style="display:none;" id="cert_registration_basata">
    <div class="form-group {{ $errors->has('cert_registration_basata') ? 'has-error' : '' }}">
        <label for="cert_registration_basata" class=" control-label">Attach Certificate of registration from The National Arts Council (BASATA)<span style="color:red;">*(pdf)</span></label>
          <input type="file" class="form-control" id="cert_registration_basata_id" name="cert_registration_basata" value ="{{ asset(optional($trustIncorporation)->cert_registration_basata) }}">
          @if(isset($trustIncorporation->cert_registration_basata))
          <a href="{{ asset($trustIncorporation->cert_registration_basata) }}">preview</a>
          @endif
  </div>
  </div>
  @else
  <div class="col-md-4" style="display:none;" id="cert_registration_basata">
    <div class="form-group {{ $errors->has('cert_registration_basata') ? 'has-error' : '' }}">
        <label for="cert_registration_basata" class=" control-label">Attach Certificate of registration from The National Arts Council (BASATA)<span style="color:red;">*(pdf)</span></label>
          <input type="file" class="form-control" id="cert_registration_basata_id" name="cert_registration_basata" value ="{{ asset(optional($trustIncorporation)->cert_registration_basata) }}" required="true">
          <label for="attachments" class="col-sm-4 col-form-label"> <span class="badge bg-danger">No file</span> </label>
  </div>
  </div>
@endif


</div>


<div class="row">
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('proposed_title') ? 'has-error' : '' }}">
        <label for="proposed_title" class="control-label col-md-6">The Proposed title of the body corporate<span style="color:red;">***</span></label>
        <input class="form-control" name="proposed_title" type="text" id="proposed_title" value="{{ old('proposed_title', optional($trustIncorporation->trustProposedTitle)->title) }}" required>
        {!! $errors->first('proposed_title', '<p class="help-block">:message</p>') !!}
    </div>
  </div>


  <div class="col-md-6">
    <div class="form-group {{ $errors->has('proposed_title') ? 'has-error' : '' }}">
        <label for="supreme_authority" class="control-label ">Supreme Authority</label>
        <input class="form-control" name="supreme_authority" type="text" id="supreme_authority" value="{{ old('supreme_authority', optional($trustIncorporation)->supreme_authority) }}">
        {!! $errors->first('supreme_authority', '<p class="help-block">:message</p>') !!}
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6 ">
    <div class="form-group {{ $errors->has('country_id') ? 'has-error' : '' }}">
        <label for="country_id" class="control-label">We are ordinarly residence in the Territory<span style="color:red;">***</span></label>
        <div class="">
          <select class="form-control select2bs4" id="country_id" name="country_id" required>
            	<option value="220" selected>Tanzania</option>
            	@foreach ($countries as $key => $country)
    			    <option value="{{ $key }}" {{ old('country_id', optional($trustIncorporation->trustPostalAddress)->country_id) == $key ? 'selected' : '' }}>
    			    	{{ $country }}
    			    </option>
    		    	@endforeach
            </select>
            {!! $errors->first('country_id', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('dispute_settlement') ? 'has-error' : '' }}">
        <label for="dispute_settlement" class="control-label col-md-6">Trust Dispute Settlement</label>
            <input class="form-control" name="dispute_settlement" type="text" id="dispute_settlement" value="{{ old('dispute_settlement', optional($trustIncorporation)->dispute_settlement) }}" required>
            {!! $errors->first('dispute_settlement', '<p class="help-block">:message</p>') !!}
    </div>
  </div>
</div>

@if(!isset($wards))
<div class="row _location{{$uniqueID}}" style="display:none;">
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('region_id') ? 'has-error' : '' }}">
        <label for="region_id" class="control-label">Region</label>
        <div class="">
          <select class="form-control select2bs4" id="region_id{{$uniqueID}}"  onchange="getDistricts($(this).val())"><option value="" disabled="true" selected="true">---Select Region--</option>
            	@foreach ($regions as $key => $region)
    			    <option value="{{ $key }}" {{ old('region_id', optional($trustIncorporation)->region_id) == $key ? 'selected' : '' }}>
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
          <select class="form-control select2bs4" id="district_id{{$uniqueID}}"  onchange="getWards($(this).val())"><option value="" disabled="true" selected="true">Choose Region</option></select>

      </div>
   </div>

  <div class="col-md-4">
      <div class="form-group">
          <label for="ward_id{{$uniqueID}}" class="control-label">Ward<span style="color:red;">***</span></label>
              <select class="form-control select2bs4" id="ward_id{{$uniqueID}}" name="ward_id" ><option value="" disabled="true" selected="true">-----</option></select>
      </div>
  </div>
</div>
@else
<div class="row _location{{$uniqueID}}" style="display:none;">
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('region_id') ? 'has-error' : '' }}">
        <label for="region_id{{$uniqueID}}" class="control-label">Region</label>
        <div class="">
          <select class="form-control select2bs4" id="region_id{{$uniqueID}}"  onchange="getDistricts($(this).val())">
            	@foreach ($regions as $key => $region)
    			    <option value="{{ $key }}" {{ old('region_id', optional($trustIncorporation)->region_id) == $key ? 'selected' : '' }}>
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
          <option value="{{ $key }}" {{ old('district_id', optional($trustIncorporation)->district_id) == $key ? 'selected' : '' }}>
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
              <option value="{{ $key }}" {{ old('ward_id', optional($trustIncorporation)->ward_id) == $key ? 'selected' : '' }}>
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
            <input class="form-control" name="box_number" type="text" id="box_number" value="{{ old('box_number', optional($trustIncorporation->trustPostalAddress)->box_number) }}" minlength="1" maxlength="191" required="true" placeholder="">
            {!! $errors->first('box_number', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="form-group {{ $errors->has('trust_subject') ? 'has-error' : '' }}">
        <label for="trust_subject" class="control-label">The trust to which we are subject are those contained in <br> (Refer to constitution and rules or trust instrument or declaration of trust)<span style="color:red;">***</span></label>
        <div class="">
            <input class="form-control" name="trust_subject" rows="3" type="text" id="trust_subject" value="{{ old('trust_subject', optional($trustIncorporation)->trust_subject) }}" minlength="1" maxlength="191" required="true" placeholder="">
            {!! $errors->first('trust_subject', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('persons_cease_circumstances') ? 'has-error' : '' }}">
        <label for="persons_cease_circumstances" class="control-label col-md-12">Persons cease to be trustees in the following circumstances<span style="color:red;">***</span></label>
        <div class="col-md-12">
            <input class="form-control" name="persons_cease_circumstances" type="text" id="persons_cease_circumstances" value="{{ old('persons_cease_circumstances', optional($trustIncorporation)->persons_cease_circumstances) }}" minlength="1" maxlength="191" required="true" placeholder="">
            {!! $errors->first('persons_cease_circumstances', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('trustees_appointed_by') ? 'has-error' : '' }}">
        <label for="proposed_title" class="control-label col-md-12">New trustees may be appointed by/elected by<span style="color:red;">***</span></label>
        <div class="col-md-12">
            <input class="form-control" name="trustees_appointed_by" type="text" id="trustees_appointed_by" value="{{ old('trustees_appointed_by', optional($trustIncorporation)->trustees_appointed_by) }}" minlength="6" maxlength="45" required="true" placeholder="">
            {!! $errors->first('trustees_appointed_by', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('common_seal_affix') ? 'has-error' : '' }}">
        <label for="common_seal_affix" class="col-md-12 control-label">The Common Seal will be affixed to documents in the presence of<span style="color:red;">***</span></label>
        <div class="col-md-12">
            <input class="form-control" name="common_seal_affix" type="text" id="common_seal_affix"  value="{{ old('common_seal_affix', optional($trustIncorporation)->common_seal_affix) }}" maxlength="191" placeholder="" required>
            {!! $errors->first('common_seal_affix', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('lands_proposed_body') ? 'has-error' : '' }}">
        <label for="lands_proposed_body" class="col-md-12 control-label">The following lands will vest in the proposed body corporate if and when incorporated<span style="color:red;">***</span></label>
        <div class="col-md-12">
            <input class="form-control" name="lands_proposed_body" type="text" id="lands_proposed_body" value="{{ old('lands_proposed_body', optional($trustIncorporation)->lands_proposed_body) }}" maxlength="191" placeholder="" required>
            {!! $errors->first('lands_proposed_body', '<p class="help-block">:message</p>') !!}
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

$(".check-existing").click(function(){
   $("#existing").prop("checked", true);
   $("#new").prop("checked", false);
   $("#existing_row").show();
   $("#year_registration").prop('required',true);
   $("#certificate_number").prop('required',true);
});

 $(".check-new").click(function(){
   $("#existing").prop("checked", false);
   $("#new").prop("checked", true);
   $("#existing_row").hide();
   $("#year_registration").prop('required',false);
   $("#certificate_number").prop('required',false);
});

$(function(){
let status = document.getElementById('new').checked ;
 if(status){
   $("#existing").prop("checked", false);
   $("#new").prop("checked", true);
   $("#existing_row").hide();
   $("#year_registration").prop('required',false);
   $("#certificate_number").prop('required',false);

 }else{
   $("#existing").prop("checked", true);
   $("#new").prop("checked", false);
   $("#existing_row").show();
   $("#year_registration").prop('required',true);
   $("#certificate_number").prop('required',true);
 }
});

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


$('#trust_category_id').change(function(){
  if($(this).val() == 1){
     $("#cert_registrar_political_parties").show();
     $("#cert_registrar_mha").hide();
     $("#cert_registration_bmt").hide();
     $("#cert_registration_basata").hide();
     $('#cert_registrar_political_parties_id').attr('required', true);
  }else if($(this).val() == 2){
    $("#cert_registrar_political_parties").hide();
    $("#cert_registrar_mha").show();
    $("#cert_registration_bmt").show();
    $("#cert_registration_basata").hide();
    $('#cert_registrar_mha_id').attr('required', true);
    $('#cert_registration_bmt_id').attr('required', true);
  }else if($(this).val() == 3){
    $("#cert_registrar_political_parties").hide();
    $("#cert_registrar_mha").show();
    $("#cert_registration_bmt").hide();
    $("#cert_registration_basata").hide();
    $('#cert_registration_bmt_id').attr('required', true);
  }else   if($(this).val() == 4){
      $("#cert_registrar_political_parties").hide();
      $("#cert_registrar_mha").hide();
      $("#cert_registration_bmt").hide();
      $("#cert_registration_basata").show();
      $('#cert_registration_basata_id').attr('required', true);
  }else{
    $("#cert_registrar_political_parties").hide();
    $("#cert_registrar_mha").hide();
    $("#cert_registration_bmt").hide();
    $("#cert_registration_basata").hide();
    $('#cert_registrar_mha_id').attr('required',false);
    $('#cert_registration_bmt_id').attr('required',false);
    $('#cert_registrar_political_parties_id').attr('required',false);
    $('#cert_registration_basata_id').attr('required',false);
  }

})

$(function(){
  let selectedValue = $("#trust_category_id").children("option:selected").val();

    if(selectedValue == 1){
       $("#cert_registrar_political_parties").show();
       $("#cert_registrar_mha").hide();
       $("#cert_registration_bmt").hide();
       $("#cert_registration_basata").hide();
       $('#cert_registrar_political_parties_id').attr('required', true);
    }else if(selectedValue == 2){
      $("#cert_registrar_political_parties").hide();
      $("#cert_registrar_mha").show();
      $("#cert_registration_bmt").show();
      $("#cert_registration_basata").hide();
      $('#cert_registrar_mha_id').attr('required', true);
      $('#cert_registration_bmt_id').attr('required', true);
    }else if(selectedValue == 3){
      $("#cert_registrar_political_parties").hide();
      $("#cert_registrar_mha").show();
      $("#cert_registration_bmt").hide();
      $("#cert_registration_basata").hide();
      $('#cert_registration_bmt_id').attr('required', true);
    }else   if(selectedValue == 4){
        $("#cert_registrar_political_parties").hide();
        $("#cert_registrar_mha").hide();
        $("#cert_registration_bmt").hide();
        $("#cert_registration_basata").show();
        $('#cert_registration_basata_id').attr('required', true);
    }else{
      $("#cert_registrar_political_parties").hide();
      $("#cert_registrar_mha").hide();
      $("#cert_registration_bmt").hide();
      $("#cert_registration_basata").hide();
      $('#cert_registrar_mha_id').attr('required',false);
      $('#cert_registration_bmt_id').attr('required',false);
      $('#cert_registrar_political_parties_id').attr('required',false);
      $('#cert_registration_basata_id').attr('required',false);
    }

  });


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
