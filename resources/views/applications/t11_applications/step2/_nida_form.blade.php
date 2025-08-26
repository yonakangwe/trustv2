<div class="row">
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('nationality') ? 'has-error' : '' }}">
      <label for="nationality" class="control-label">Nationality<span class="help-block" style="color:red;">***</span></label>
      <select class="form-control select2bs4" id="nationality" name="nationality" onchange="getNationalitySelection($(this).val())" required>

        @foreach ([1 =>"Tanzanian",2=>"Non Tanzanian"] as $key => $value)
        <option value="{{ $key }}" {{ old('nationality', optional($trustee)->nationality) == $key ? 'selected' : '' }}>
          {{ $value }}
        </option>
        @endforeach
      </select>
      {!! $errors->first('nationality', '<p class="help-block">:message</p>') !!}
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group {{ $errors->has('country_id') ? 'has-error' : '' }}">
      <label for="country_id" class="control-label">Country<span class="help-block" style="color:red;">***</span></label>
      <select class="form-control select2bs4" id="country_id" name="country_id" required>
        <option value="" style="display: none;" {{ old('country_id', optional($trustee)->country_id ?: '') == '' ? 'selected' : '' }} disabled selected>Choose country of Origin</option>
        @foreach ($countries as $key => $value)
        <option value="{{ $key }}" {{ old('country_id', optional($trustee)->country_id) == $key ? 'selected' : '' }}>
          {{ $value }}
        </option>
        @endforeach
      </select>
      {!! $errors->first('country_id', '<p class="help-block">:message</p>') !!}
    </div>
  </div>

</div>

<div class="row align-items-end" id="nin-tz">
  <div class="col-md-6">
    <div class="form-group {{ $errors->has('nin') ? 'has-error' : '' }}">
      <label for="nin" class="control-label">NIDA Number</label>
      <input class="form-control" name="nin" type="text" id="nin{{$uniqueID}}" value="{{ old('nin', optional($trustee)->nin) }}" minlength="20" placeholder="Enter NIDA Number">
      <input class="form-control" type="hidden" id="is_verified{{$uniqueID}}" value="{{ old('is_verified', optional($trustee)->is_verified) }}">
      {!! $errors->first('nin', '<p class="help-block">:message</p>') !!}
      <input type="hidden" name="trust_incorporation_id" value="{{$trustIncorporationID}}">
    </div>
  </div>
  <div class="col-md-4 d-flex align-items-end">
    <div class="form-group">
      <button class="btn btn-primary" id="verifyNinBtn" onclick="VerifyNIDA(event)">Iniate NIDA Verification</button>
    </div>
  </div>
</div>


<div id="qn{{$uniqueID}}">

</div>




<div id="trustee-details">
    <div class="row">
      <div class="col-md-4">
        <div class="form-group {{ $errors->has('first_name') ? 'has-error' : '' }}">
          <label for="first_name" class="control-label">{{ trans('trustees.first_name') }}<span class="help-block" style="color:red;">***</span></label>
          <input class="form-control" name="first_name" type="text" id="first_name" value="{{ old('first_name', optional($trustee)->first_name) }}" minlength="2" maxlength="20" required="true" placeholder="">
          {!! $errors->first('first_name', '<p class="help-block">:message</p>') !!}
          <input type="hidden" name="trust_incorporation_id" value="{{$trustIncorporationID}}">
        </div>

      </div>
      <div class="col-md-4">
        <div class="form-group {{ $errors->has('middle_name') ? 'has-error' : '' }}">
          <label for="middle_name" class="control-label">{{ trans('trustees.middle_name') }}</label>
          <input class="form-control" name="middle_name" type="text" id="middle_name" value="{{ old('middle_name', optional($trustee)->middle_name) }}" minlength="2" maxlength="20" placeholder="">
          {!! $errors->first('middle_name', '<p class="help-block">:message</p>') !!}
        </div>
      </div>
      <div class="col-md-4">
        <div class="form-group {{ $errors->has('last_name') ? 'has-error' : '' }}">
          <label for="last_name" class="control-label">{{ trans('trustees.last_name') }}<span class="help-block" style="color:red;">***</span></label>
          <input class="form-control" name="last_name" type="text" id="last_name" value="{{ old('last_name', optional($trustee)->last_name) }}" minlength="2" maxlength="20" required="true" placeholder="">
          {!! $errors->first('last_name', '<p class="help-block">:message</p>') !!}
        </div>
      </div>
    </div>



  <div class="row">
    <div class="col-md-4">
      <div class="form-group {{ $errors->has('identity_type_id') ? 'has-error' : '' }}">
        <label for="identity_type_id" class="control-label">Choose Identity Type<span class="help-block" style="color:red;">***</span></label>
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
      <div class="form-group {{ $errors->has('identity_number') ? 'has-error' : '' }}">
        <label for="national_identity" class="control-label">ID Number<span class="help-block" style="color:red;">***</span></label>
        <input class="form-control" name="identity_number" type="text" id="identity_number" value="{{ old('identity_number', optional($trustee)->identity_number) }}" minlength="2" maxlength="20" required="true" placeholder="">
        {!! $errors->first('identity_number', '<p class="help-block">:message</p>') !!}
      </div>
    </div>
    @if($trustee)
    <div class="col-md-4">
      <div class="form-group {{ $errors->has('copy_identity') ? 'has-error' : '' }}">
        <label for="national_identity" class="control-label">Copy Of Identity<span class="help-block"><a href="{{ asset($trustee->copy_identity) }}">Preview attachment</a></span></label>
        <input class="form-control" name="copy_identity" type="file" id="copy_identity" value="{{ old('copy_identity', optional($trustee)->copy_identity) }}">
        {!! $errors->first('copy_identity', '<p class="help-block">:message</p>') !!}
      </div>
    </div>
    @else
    <div class="col-md-4">
      <div class="form-group {{ $errors->has('copy_identity') ? 'has-error' : '' }}">
        <label for="national_identity" class="control-label">Copy Of Identity<span class="help-block" style="color:red;">***(pdf)</span></label>
        <input class="form-control" name="copy_identity" type="file" id="copy_identity" value="{{ old('copy_identity', optional($trustee)->copy_identity) }}" required="true">
        {!! $errors->first('copy_identity', '<p class="help-block">:message</p>') !!}
      </div>
    </div>
    @endif

  </div>



  <div class="row" id="location-tz">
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
      <div class="form-group">
        <label for="district_id{{$uniqueID}}" class="control-label">District<span style="color:red;">***</span></label>
        <select class="form-control select2bs4" id="district_id{{$uniqueID}}" name="district_id" onchange="getWards($(this).val())" required="true">
          <option value="" disabled="true" selected="true">Choose Region</option>
        </select>

      </div>
    </div>

    <div class="col-md-4">
      <div class="form-group">
        <label for="ward_id{{$uniqueID}}" class="control-label">Ward<span style="color:red;">***</span></label>
        <select class="form-control select2bs4" id="ward_id{{$uniqueID}}" name="ward_id" required="true"> ><option value="" disabled="true" selected="true">-----</option></select>
      </div>
    </div>
  </div>






  <div class="row">
    <div class="col-md-4">
      <div class="form-group {{ $errors->has('postal_address') ? 'has-error' : '' }}">
        <label for="postal_address" class="control-label">{{ trans('trustees.postal_address') }}<span class="help-block" style="color:red;">***</span></label>
        <input class="form-control" name="postal_address" type="text" id="postal_address" value="{{ old('postal_address', optional($trustee)->postal_address) }}" required="true" placeholder="">
        {!! $errors->first('postal_address', '<p class="help-block">:message</p>') !!}
      </div>
    </div>
    <div class="col-md-4">
      <div class="form-group {{ $errors->has('phone_number') ? 'has-error' : '' }}">
        <label for="phone_number" class="control-label">{{ trans('trustees.phone_number') }}<span class="help-block" style="color:red;">***</span></label>
        <input class="form-control" name="phone_number" type="text" id="phone_number" value="{{ old('phone_number', optional($trustee)->phone_number) }}" minlength="10" maxlength="15" required="true" placeholder="">
        {!! $errors->first('phone_number', '<p class="help-block">:message</p>') !!}
      </div>
    </div>
    <div class="col-md-4">
      <div class="form-group {{ $errors->has('house_number') ? 'has-error' : '' }}">
        <label for="house_number" class="control-label">{{ trans('trustees.house_number') }}</label>
        <input class="form-control" name="house_number" type="text" id="house_number" value="{{ old('house_number', optional($trustee)->house_number) }}" minlength="1" minlength="20" placeholder="">
        {!! $errors->first('house_number', '<p class="help-block">:message</p>') !!}
      </div>
    </div>
  </div>





  <div class="row">

    <div class="col-md-4">
      <div class="form-group {{ $errors->has('email_address') ? 'has-error' : '' }}">
        <label for="email_address" class="control-label">{{ trans('trustees.email_address') }}<span class="help-block" style="color:red;">***</span></label>
        <input class="form-control" name="email_address" type="text" id="email_address" value="{{ old('email_address', optional($trustee)->email_address) }}" maxlength="60" placeholder="" required="true">
        {!! $errors->first('email_address', '<p class="help-block">:message</p>') !!}
      </div>
    </div>
    @if($trustee)
    <div class="col-md-4">
      <div class="form-group {{ $errors->has('cv') ? 'has-error' : '' }}">
        <label for="cv" class="control-label">Copy Of CV<span class="help-block">*(pdf) <a href="{{ asset($trustee->cv) }}">Preview attachment</a></span></label>
        <input class="form-control" name="cv" type="file" id="cv" value="{{ old('cv', optional($trustee)->cv) }}">
        {!! $errors->first('cv', '<p class="help-block">:message</p>') !!}
      </div>
    </div>
    <div class="col-md-4">
      <div class="form-group {{ $errors->has('photo') ? 'has-error' : '' }}">
        <label for="photo" class="control-label">Copy Of Photo<span class="help-block">*(png,jpg,jpeg) <a href="{{ asset($trustee->photo) }}">Preview attachment</a></span></label>
        <input class="form-control" name="photo" type="file" id="photo" value="{{ old('photo', optional($trustee)->photo) }}">
        {!! $errors->first('photo', '<p class="help-block">:message</p>') !!}
      </div>
    </div>
    @else
    <div class="col-md-4">
      <div class="form-group {{ $errors->has('cv') ? 'has-error' : '' }}">
        <label for="cv" class="control-label">Copy Of CV<span class="help-block" style="color:red;">***(pdf)</span></label>
        <input class="form-control" name="cv" type="file" id="cv" value="{{ old('cv', optional($trustee)->cv) }}" required="true">
        {!! $errors->first('cv', '<p class="help-block">:message</p>') !!}
      </div>
    </div>
    <div class="col-md-4">
      <div class="form-group {{ $errors->has('photo') ? 'has-error' : '' }}">
        <label for="photo" class="control-label">Copy Of Photo<span class="help-block" style="color:red;">***(png,jpg,jpeg)</span></label>
        <input class="form-control" name="photo" type="file" id="photo" value="{{ old('photo', optional($trustee)->photo) }}" required="true">
        {!! $errors->first('photo', '<p class="help-block">:message</p>') !!}
      </div>
    </div>
    @endif

  </div>

  <div class="form-group">
      <div class="col-md-offset-2 col-md-10">
          <input class="btn btn-primary" type="submit" value="{{ trans('trustees.add') }}">
      </div>
  </div>

</div>


<script>

 function VerifyNIDA(event){
    if(event){event.preventDefault()}
    nin = $("#nin{{$uniqueID}}").val();
    if (nin.length === 20) {
        $("#qn{{$uniqueID}}").html('<div class="loader"></div>');
        $.post("{{route('admin.nin.startsession')}}", {
          nin: nin,
          _token: "{{csrf_token()}}"
        },
        function(data) {
          $("#qn{{$uniqueID}}").html("");
          $("#qn{{$uniqueID}}").html(data);
        });
      } else {
        alert("NIDA Number must be exactly 20 characters!");
      }

 }



  function SubmitQuestion(){

     rid = $("#rid").val();
     sid = $("#sid").val();
     rqCode = $("#rqCode").val();
     answer = $("#answer").val().trim();
     nida = $("#nida").val();


      if (answer === "") {
        alert("Answer cannot be empty!");
      } else {
        $("#qn{{$uniqueID}}").html("");
        $("#qn{{$uniqueID}}").html('<div class="loader"></div>');

        $.post("{{route('admin.nin.submitquestion')}}", {
           rid:rid,
           sid:sid,
           rqCode:rqCode,
           answer:answer,
           nida:nida,
           _token: "{{csrf_token()}}"
         },
         function(data) {
         if (data.hasOwnProperty('firstName')) {
           $("#qn{{$uniqueID}}").html("<h5><span class='badge bg-success'> VERIFIED :"+data.firstName +" "+data.middleName+" "+data.surName+"</span></h5>");
           $("#first_name").val(data.firstName);
           $("#last_name").val(data.surName);
           $("#middle_name").val(data.middleName);

           $("#nin{{$uniqueID}}").prop("readonly", true);



           $("#verifyNinBtn").hide();
           $("#trustee-details").show();
         }else{
            $("#qn{{$uniqueID}}").html(data);
         }

         });
      }
  }

  function getDistricts(id) {
    $.post("{{route('admin.district.partial.index')}}", {
        regionID: id,
        _token: "{{csrf_token()}}"
      },
      function(data) {
        $("#district_id{{$uniqueID}}").html(data);
        $("#ward_id{{$uniqueID}}").html("<option value=''>Choose District</option>");
      });
  }

  function getWards(id) {
    $.post("{{route('admin.ward.partial.index')}}", {
        districtID: id,
        _token: "{{csrf_token()}}"
      },
      function(data) {
        $("#ward_id{{$uniqueID}}").html(data);
      });
  }



  function getNationalitySelection(option) {
    if (option == 1) {
      $("#location-tz").show();
      $("#nin-tz").show();
      $("#district_id{{$uniqueID}}").prop("required", true);
      $("#region_id{{$uniqueID}}").prop("required", true);
      $("#ward_id{{$uniqueID}}").prop("required", true);
      $("#nin{{$uniqueID}}").prop("required", true);
      $("#first_name").prop("readonly", true);
      $("#middle_name").prop("readonly", true);
      $("#last_name").prop("readonly", true);

    } else {
      $("#location-tz").hide();
      $("#nin-tz").hide();
      $("#district_id{{$uniqueID}}").prop("required", false);
      $("#region_id{{$uniqueID}}").prop("required", false);
      $("#ward_id{{$uniqueID}}").prop("required", false);
      $("#nin{{$uniqueID}}").prop("required", false);
      $("#first_name").prop("readonly", false);
      $("#middle_name").prop("readonly", false);
      $("#last_name").prop("readonly", false);
    }
  }

  (function() {
    selectedNationality = $("#nationality").val();
    isVerified = $("#is_verified{{$uniqueID}}").val();
    if(isVerified =="" && selectedNationality == 1){
      $("#trustee-details").hide();
    }
    if(isVerified == 0 && selectedNationality == 1){
      $("#trustee-details").hide();
    }


    if (selectedNationality == 1) {
      $("#location-tz").show();
      $("#nin-tz").show();
      $("#district_id{{$uniqueID}}").prop("required", true);
      $("#region_id{{$uniqueID}}").prop("required", true);
      $("#ward_id{{$uniqueID}}").prop("required", true);
      $("#nin{{$uniqueID}}").prop("required", true);
      $("#first_name").prop("readonly", true);
      $("#middle_name").prop("readonly", true);
      $("#last_name").prop("readonly", true);

    } else {
      $("#location-tz").hide();
      $("#nin-tz").hide();
      $("#district_id{{$uniqueID}}").prop("required", false);
      $("#region_id{{$uniqueID}}").prop("required", false);
      $("#ward_id{{$uniqueID}}").prop("required", false);
      $("#nin{{$uniqueID}}").prop("required", false);
      $("#first_name").prop("readonly", false);
      $("#middle_name").prop("readonly", false);
      $("#last_name").prop("readonly", false);

    }
  })();
</script>
