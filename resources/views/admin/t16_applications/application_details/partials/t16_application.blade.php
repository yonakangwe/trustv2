<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
          <dt>{{ trans('t16_applications.application_id') }}</dt>
          <dd>{{ $t16Application->application_id }}</dd>

          <dt>{{ trans('t16_applications.country_id') }}</dt>
          <dd>{{ optional($t16Application->Country)->name }}</dd>

          <dt>Region</dt>
          <dd>{{ optional($t16Application->ward->district->region)->name }}</dd>

          <dt>District</dt>
          <dd>{{ optional($t16Application->Ward->district)->name }}</dd>

          <dt>{{ trans('t16_applications.ward_id') }}</dt>
          <dd>{{ optional($t16Application->Ward)->name }}</dd>

          <dt>New P.O BOX {{ trans('t16_applications.box_number') }}</dt>
          <dd>{{ $t16Application->box_number }}</dd>

          <dt>{{ trans('t16_applications.formt16_attachment') }}</dt>
          <dd><a href="{{ asset($t16Application->formt16_attachment) }}">Download Form T1.6</a> </dd>
          <dt>Minutes of the meeting approving the change of postal address</dt>
          <dd><a href="{{ asset($t16Application->minute_attachment) }}">Download Minute</a> </dd>

        </dl>
    </div>
</div>
