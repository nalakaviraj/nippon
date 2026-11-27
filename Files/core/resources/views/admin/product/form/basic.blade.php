@include('admin.product.form.construct_alert')
@foreach ($segment->fields() as $field)
    {{ $field->render() }}
@endforeach
