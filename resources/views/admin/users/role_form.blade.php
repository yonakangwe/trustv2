
<div class="form-group {{ $errors->has('first_name') ? 'has-error' : '' }}">
    <label for="name" class="col-md-2 control-label">First Name</label>
    <div class="col-md-10">
        <input class="form-control" name="first_name" type="text" id="first_name" value="{{ old('first_name', optional($user)->first_name) }}" minlength="1" maxlength="30" required="true" placeholder="">
        {!! $errors->first('first_name', '<p class="help-block"  style="color:red;">:message</p>') !!}
    </div>
</div>
<div class="form-group {{ $errors->has('middle_name') ? 'has-error' : '' }}">
    <label for="name" class="col-md-2 control-label">Middle Name</label>
    <div class="col-md-10">
        <input class="form-control" name="middle_name" type="text" id="middle_name" value="{{ old('middle_name', optional($user)->middle_name) }}" minlength="1" maxlength="30"  placeholder="">
        {!! $errors->first('middle_name', '<p class="help-block"  style="color:red;">:message</p>') !!}
    </div>
</div>
<div class="form-group {{ $errors->has('last_name') ? 'has-error' : '' }}">
    <label for="name" class="col-md-2 control-label">Last Name</label>
    <div class="col-md-10">
        <input class="form-control" name="last_name" type="text" id="last_name" value="{{ old('last_name', optional($user)->last_name) }}" minlength="1" maxlength="30" required="true" placeholder="">
        {!! $errors->first('last_name', '<p class="help-block"  style="color:red;">:message</p>') !!}
    </div>
</div>
<div class="form-group {{ $errors->has('phone_number') ? 'has-error' : '' }}">
    <label for="name" class="col-md-2 control-label">Phone Number</label>
    <div class="col-md-10">
        <input class="form-control" name="phone_number" type="text" id="phone_number" value="{{ old('phone_number', optional($user)->phone_number) }}" minlength="1" maxlength="30" required="true"  placeholder="255789XXXXXX">
        {!! $errors->first('phone_number', '<p class="help-block"  style="color:red;">:message</p>') !!}
    </div>
</div>


<div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">
    <label for="email" class="col-md-2 control-label">{{ trans('users.email') }}</label>
    <div class="col-md-10">
        <input class="form-control" name="email" type="text" id="email" value="{{ old('email', optional($user)->email) }}" minlength="1" maxlength="255" required="true" placeholder="{{ trans('users.email__placeholder') }}">
        {!! $errors->first('email', '<p class="help-block"  style="color:red;">:message</p>') !!}
    </div>
</div>

<!-- Roles Form Input -->
<div class="form-group {{ $errors->has('label') ? 'has-error' : '' }} ml-1 mr-1">
        <label for="label" class="col-md-2 control-label">{{ trans('users.roles') }}</label>
        <div class="col-md-10">
            @foreach ($roles as $role)

            <input {{ isset($user)? $user->hasRole($role->name)? 'checked': '' :""}} name="roles[]" type="checkbox" value="{{$role->id}}">
            <label for="{{$role->name}}">{{ucfirst($role->name)}}</label><br>

            @endforeach
        </div>
    </div>
