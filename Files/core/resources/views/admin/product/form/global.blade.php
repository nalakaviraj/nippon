<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">@lang('Global')</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <label for="name">@lang('Name')</label>
                    <input type="text" name="name" id="name" class="form-control">
                </div>
                <div class="col-md-6">
                    <label for="category">@lang('Category')</label>
                    <input type="text" name="category" id="category" class="form-control">
                </div>
                <div class="col-md-6">
                    <label for="description">@lang('Description')</label>
                    <textarea name="description" id="description" class="form-control nicEdit"></textarea>
                </div>
                <div class="col-md-6">
                    <label for="short_description">@lang('Short Description')</label>
                    <textarea name="short_description" id="short_description" class="form-control"></textarea>
                </div>
                <div class="col-md-6">
                    <label for="keywords">@lang('Keywords')</label>
                    <input type="text" name="keywords" id="keywords" class="form-control">
                </div>
                <div class="col-md-6">
                    <label for="status">@lang('Status')</label>
                    <select name="status" id="status" class="form-control">
                        <option value="active">@lang('Active')</option>
                        <option value="inactive">@lang('Inactive')</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>
