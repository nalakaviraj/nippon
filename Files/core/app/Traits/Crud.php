<?php

namespace App\Traits;

use Illuminate\Http\Request;

trait Crud
{
    protected $hasImage      = false;
    protected $requestData   = null;
    protected $orderByColumn = "id";
    protected $orderByValue  = "desc";
    public $relationalData = [];

    public function index()
    {
        $data['pageTitle'] = $this->title;
        $data['data']      = $this->model::searchable($this->searchable)->orderBy($this->orderByColumn, $this->orderByValue)->with(array_column($this->relationalData,'relation_name'))->paginate(getPaginate());
        $data['relationalData'] = $this->relationalData;
        return view($this->view . 'index', $data);
    }

    public function create()
    {
        $pageTitle = 'Add New ' . $this->operationFor;
        return view($this->view . '.form', compact('pageTitle'));
    }

    public function store(Request $request, $id = 0)
    {
        if (isset($this->id)) {
            $id = $this->id;
        }

        $this->validation($request, $id);
        $reqData = $this->requestData;
        if (!$reqData) {
            $reqData = $request->except('_token', 'image');
        }

        if ($id) {
            $model        = $this->model::findOrFail($id);
            $old          = $model->image;
            $notification = $this->operationFor . ' updated successfully';
        } else {
            $model        = new $this->model;
            $old          = null;
            $notification = $this->operationFor . ' added successfully';
        }

        if ($this->hasImage && $request->hasFile('image')) {
            try {
                $model->image = fileUploader($request->image, getFilePath(strtolower($this->operationFor)), getFileSize(strtolower($this->operationFor)), $old);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload your image'];
                return back()->withNotify($notify);
            }
        }

        foreach ($reqData as $key => $data) {
            $model->$key = $data;
        }

        $model->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    public function edit($id)
    {
        $pageTitle = 'Edit ' . $this->operationFor;
        $data = $this->model::findOrFail($id);
        return view($this->view . 'form', compact('pageTitle', 'data'));
    }

    public function changeStatus($id)
    {
        return $this->model::changeStatus($id);
    }
}
