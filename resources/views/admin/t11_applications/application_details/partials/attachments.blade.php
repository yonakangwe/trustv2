<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">


           <div id="accordion">
                @php
                    $index = 0;
                @endphp
                @foreach($trustAttachments as $key=>$path)
                @php
                    ++$index;
                @endphp
               <div class="card-header" id="heading{{$index}}">
                 <h5 class="mb-0">
                   <button class="btn btn-link" data-toggle="collapse" data-target="#collapse{{$index}}" aria-expanded="true" aria-controls="collapse{{$index}}">
                    {{$index}}. &nbsp; {{ $key }}
                   </button>
                 </h5>
               </div>

               <div id="collapse{{$index}}" class="collapse" aria-labelledby="heading{{$index}}" data-parent="#accordion">
                 <div class="card-body">
                  <iframe id="fred" style="border:1px solid #666CCC" title="PDF in an i-Frame" src="{{ asset($path) }}" frameborder="1" scrolling="auto" height="600" width="850" ></iframe>
                 </div>
               </div>
               @endforeach
           </div>

        </dl>
    </div>
</div>
