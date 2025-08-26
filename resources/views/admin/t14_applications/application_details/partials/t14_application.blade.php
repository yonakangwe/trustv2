<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
          <dt>{{ trans('t14_applications.application_id') }} Reuqest ID</dt>
          <dd>{{ $t14Application->application_id }}</dd>

          <dt>Form TI.4 </dt>
          <dd><a href="{{ asset($t14Application->formt14_attachment) }}">Download Form T1.4</a> </dd>
          <dt>Minutes of the meeting approving the change</dt>
          <dd><a href="{{ asset($t14Application->minute_attachment) }}">Download Minute</a> </dd>
        </dl>
    </div>
</div>
