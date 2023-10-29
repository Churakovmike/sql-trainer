<div class="breadcrumbs">
    <ul>
        @foreach ($crumbs as $crumb)
            <li>
                @if (!empty($crumb['url']))
                    <a href="{{ $crumb['url'] }}">{{ $crumb['name'] }}</a>
                @else
                    {{ $crumb['name'] }}
                @endif
            </li>
            @unless ($loop->last)
                <li> &gt; </li>
            @endunless
        @endforeach
    </ul>
</div>
