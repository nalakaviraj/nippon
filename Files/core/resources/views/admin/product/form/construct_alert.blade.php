@if (property_exists($segment, 'alerts'))
    @foreach ($segment->alerts as $alert)
        @php echo $alert->render() @endphp
    @endforeach
@endif
