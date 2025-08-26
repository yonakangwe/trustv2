
<div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
    <label for="name" class="col-md-2 control-label"> Name</label>
    <div class="col-md-10">
        <input class="form-control" name="name" type="text" id="name" value="{{ old('name', optional($user)->name) }}" required="true" placeholder="">
        {!! $errors->first('name', '<p class="help-block"  style="color:red;">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('phone_number') ? 'has-error' : '' }}">
    <label for="name" class="col-md-2 control-label">Phone Number</label>
    <div class="col-md-10">
        <input class="form-control" name="phone_number" type="text" id="phone_number" value="{{ old('phone_number', optional($user)->phone_number) }}" minlength="1" maxlength="30" required="true" placeholder="255789XXXXXX">
        {!! $errors->first('phone_number', '<p class="help-block"  style="color:red;">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">
    <label for="email" class="col-md-2 control-label">{{ trans('users.email') }}</label>
    <div class="col-md-10">
        <input class="form-control" name="email" type="text" id="email" value="{{ old('email', optional($user)->email) }}" minlength="5" maxlength="60" required="true" placeholder="">
        {!! $errors->first('email', '<p class="help-block"  style="color:red;">:message</p>') !!}
    </div>
</div>
<div class="form-group {{ $errors->has('password') ? 'has-error' : '' }}">
    <label for="password" class="col-md-2 control-label">{{ trans('users.password') }}</label>
    <div class="col-md-10">
        <input class="form-control" name="password" type="password" id="password" value="" placeholder=" {{ $password_required == 'false' ? 'Optional(Retain Current Password)':'' }}">
        {!! $errors->first('password', '<p class="help-block"  style="color:red;">:message</p>') !!}
    </div>
</div>
<!-- Roles Form Input -->
<div class="form-group {{ $errors->has('label') ? 'has-error' : '' }} ml-1 mr-1">
    <label for="label" class="col-md-2 control-label">{{ trans('users.roles') }}</label>
    <div class="col-md-10">
        @foreach ($roles as $role)
            <input id="user_role{{$role->id}}" {{ isset($user)? $user->hasRole($role->name)? 'checked': '' :""}} name="roles[]" type="checkbox" value="{{$role->id}}">
            <label for="{{$role->name}}">{{ucfirst($role->name)}}</label><br>
        @endforeach
    </div>
</div>
