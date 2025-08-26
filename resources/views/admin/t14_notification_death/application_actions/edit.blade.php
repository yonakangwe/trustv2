<form action="{{ route('admin.t14_notification_death_action.send') }}" method="POST">
                             @csrf
    @include('admin.t14_notification_death.application_actions.form',[
                               'roles' => $roles,
                               'trustApplicationProgressID' => $trustApplicationProgressID
                        ])
       <button type="submit" class="btn btn-block btn-primary">Send<i class="fa fa-angle-double-right"></i> </button>

</form>
