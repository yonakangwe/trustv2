
<!-- Profile Image -->
 <div class="card card-primary card-outline">
   <div class="card-body box-profile">
     <div class="text-center">
       <img class="profile-user-img img-fluid img-circle"
            src="{{ asset($trustee->photo) }}"
            alt="User profile picture">
     </div>

     <h3 class="profile-username text-center">{{ $trustee->name }}</h3>

     <ul class="list-group list-group-unbordered mb-3">
       <li class="list-group-item">
         <b>Nationality</b> <a class="float-right">{{ $trustee->nationality==1? "Tanzanian":"Non Tanzanian" }}</a>
       </li>
       <li class="list-group-item">
         <b>Location</b> <a class="float-right">{{ optional($trustee->ward->district->region)->name}},{{ optional($trustee->ward->district)->name}},{{ $trustee->ward->name }}</a>
       </li>
       <li class="list-group-item">
         <b>Postal Address</b> <a class="float-right">{{ $trustee->postal_address }}</a>
       </li>
       <li class="list-group-item">
         <b>Phone Number</b> <a class="float-right">{{ $trustee->phone_number }}</a>
       </li>
       <li class="list-group-item">
         <b>Email Address</b> <a class="float-right">{{ trans('trustees.email_address') }}</a>
       </li>

       <li class="list-group-item">
         <b>CV</b> <a class="float-right" href="{{ asset($trustee->cv) }}">Preview</a>
       </li>
       <li class="list-group-item">
         <b>Identity Card</b> <a class="float-right" href="{{ asset($trustee->copy_identity) }}"> Preview </a>
       </li>

     </ul>


   </div>
   <!-- /.card-body -->
 </div>
