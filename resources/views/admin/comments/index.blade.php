<style>
    .table-active-row {
    background-color: #d4edda !important;   /* light green */
    color: #155724 !important;              /* dark green text */
     }

  /* put this in your stylesheet, not inline */
  .table-scroll-wrapper {
      max-height: 350px;   /* adjust as needed */
      overflow-y: auto;    /* vertical scroll */
      overflow-x: auto;    /* horizontal scroll if columns overflow */
  }
</style>

<div class="table-scroll-wrapper">

@php
use Carbon\Carbon;

/**
 * Robust parser for the messy date strings we receive.
 *
 * It first tries a whitelist of known (day / month / year) formats
 * and falls back to Carbon::parse() only if none match.
 */
function toCarbon(string $raw, string $tz = 'Africa/Dar_es_Salaam'): Carbon
{
    $formats = [
        // 19/1/2022 8:26 AM  |  3/9/2021 12:56 PM
        'j/n/Y g:i A',
        // 12/07/2021 08:40 AM (zero-padded)
        'd/m/Y h:i A',
        // 2021-07-12 08:40:00
        'Y-m-d H:i:s',
    ];

    foreach ($formats as $fmt) {
        try {
            return Carbon::createFromFormat($fmt, trim($raw), $tz);
        } catch (\Exception $e) {
            /* try next format */
        }
    }

    // Last-chance fallback (may be U.S.-style m/d/Y - be careful!)
    return Carbon::parse($raw, $tz);
}

$prevCreatedAt = null;   // used to compute day gaps
@endphp

{{--  quick CSS; put into your main CSS file if you prefer  --}}
<style>
.table-wrapper   { max-height: 65vh; overflow: auto; }
.table-success   { background: #d4edda !important; color: #155724 !important; }
</style>

<div class="table-wrapper">
<table id="datatable" class="table table-bordered table-striped mb-0" style="width:100%">
    <thead>
        <tr>
            <th>SNo</th>
            <th>From</th>
            <th>To</th>
            <th>Receiver Role</th>
            <th>Comment</th>
            <th>Received</th>
            <th>Days&nbsp;Elapsed</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($comments as $loopIndex => $comment)
            @php
                $currentCreatedAt = toCarbon($comment->created_at);
                $daysElapsed      = $prevCreatedAt
                    ? $prevCreatedAt->diffInDays($currentCreatedAt)
                    : null;

                // move the window forward for the next iteration
                $prevCreatedAt    = $currentCreatedAt;
            @endphp

            <tr class="{{ $comment->active ? 'table-success' : '' }}">
                <td>{{ $loop->iteration }}</td>
                <td>{{ $comment->sender }}</td>
                <td>{{ $comment->receiver }}</td>
                <td>{{ $comment->name }}</td>
                <td>{{ $comment->comments }}</td>
                <td>{{ $currentCreatedAt->format('d/m/Y h:i A') }}</td>
                <td>
                    @if(isset($daysElapsed))
                    {{ "Received after ". $daysElapsed." days" }}
                    @else
                       -
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
{{--  view ends here  --}}




    
</div>
