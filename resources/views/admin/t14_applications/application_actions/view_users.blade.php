@if($users)
  <option value="" disabled="true" selected="true">Select user</option>
    @foreach ($users as $user)
      <option value="{{ $user->id }}">
       {{ $user->name }}
      </option>
     @endforeach
   @else
  <option value="" disabled="true" selected="true">No user found</option>
 @endif
