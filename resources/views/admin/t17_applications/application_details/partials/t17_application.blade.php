<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
          <dt>{{ trans('t17_applications.application_id') }}</dt>
          <dd>{{ $t17Application->application_id }}</dd>

          <dt>{{ trans('t17_applications.form_change') }}</dt>
          <dd>{{ $t17Application->form_change }}</dd>

          <dt>{{ trans('t17_applications.effect_change') }}</dt>
          <dd>{{ $t17Application->effect_change }}</dd>



          <dt>{{ trans('t17_applications.date_change') }}</dt>
          <dd>{{ $t17Application->date_change }}</dd>

          <dt>{{ trans('t17_applications.formt17_attachment') }}</dt>
          <dd><a href="{{ asset($t17Application->formt17_attachment) }}">Download Form T1.7</a> </dd>
          <dt>{{ trans('t17_applications.letter_attachment') }}</dt>
          <dd><a href="{{ asset($t17Application->letter_attachment) }}">Download Letter Attachment</a> </dd>
          @if(isset($t17Application->constitution_attachment))
          <dt>Constitution attachment</dt>
          <dd><a href="{{ asset($t17Application->constitution_attachment) }}">Download Constitution</a> </dd>
          @endif



        </dl>
    </div>
</div>
