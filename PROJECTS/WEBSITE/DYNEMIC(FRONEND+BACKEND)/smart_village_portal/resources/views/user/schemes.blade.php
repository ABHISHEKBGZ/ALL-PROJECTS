<h1>Government Schemes</h1>
<ul>
    @foreach($schemes as $scheme)
        <li>
            <strong>{{ $scheme->title }}</strong><br>
            {{ $scheme->description }}<br>
            <em>Eligibility:</em> {{ $scheme->eligibility }}<br>
            @if($scheme->document)
                <a href="{{ Storage::url($scheme->document) }}" target="_blank">View Document</a>
            @endif
        </li>
    @endforeach
</ul>
