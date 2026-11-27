@include('admin.product.form.construct_alert')
<div data-field-wrapper>
    @foreach ($segment->fields() as $field)
        {{ $field->render() }}
    @endforeach
</div>
