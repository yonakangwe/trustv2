<form action="{{ route('admin.consent_land_application_action.send') }}" method="POST">
                             @csrf
    @include('admin.consent_land_applications.application_actions.form',[
                               'roles' => $roles,
                               'trustApplicationProgressID' => $trustApplicationProgressID
                        ])
       <button type="submit" class="btn btn-block btn-primary">Send<i class="fa fa-angle-double-right"></i> </button>

</form>
