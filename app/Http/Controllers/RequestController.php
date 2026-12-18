<?php

namespace App\Http\Controllers;

use App\Models\Request as ModelsRequest;
use App\Models\RequestActivity;
use App\Models\RequestTeam;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Carbon\Carbon;

class RequestController extends Controller
{
    public function getRequests(Request $request): Response
    {
        $query = ModelsRequest::query()->with(['user' => function ($q) {
            $q->bootMeta(true);
        }])->where('user_id', auth()->id());

        // Search
        if ($search = $request->get('search')) {
            $query->where('request_id', 'like', "%$search%")->orWhere('title', 'like', "%$search%")->orWhere('short_description', 'like', "%$search%");
        }

        // Sort
        if ($sort = $request->get('sort')) {
            $dir = $request->get('direction', 'desc');
            $query->orderBy($sort, $dir);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $requests = $query->paginate($request->get('perPage', 10))->withQueryString();

        return Inertia::render('Request/List', [
            'requests' => $requests,
            'filters' => $request->only(['search', 'sort', 'direction', 'perPage']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string|max:255',
            'description' => 'required|string',
            'images.*' => 'nullable|image|max:2048',
        ]);


        $images = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('requests', 'public');
                $images[] = $path;
            }
        }

        $data = [
            'request_id' => "REQ-" . time(),
            'title' => $request->title,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'user_id' => $request->user()->id,
            'attachments' => join(',', $images)
        ];

        $data = ModelsRequest::create($data);

        RequestTeam::create([
            'request_id' => $data->id,
            'user_id' => $request->user()->id,
        ]);

        $request_activity = RequestActivity::AddActivity($data->id, "New Request raiseded by " . $request->user()->name . "to " . $data->title);
        $request_activity->short_description = $data->short_description;
        $request_activity->description = $data->description;
        $request_activity->attachments = $data->attachments;
        $request_activity->save();

        return returnRedirect('success', 'Request created successfully');
    }

    public function update(Request $request, ModelsRequest $item)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string|max:255',
            'description' => 'required|string',
            'images.*' => 'nullable|image|max:2048',
        ]);


        if ($item->created_at->lt(now()->subMinutes(5))) {
            return returnRedirect('error', 'You can only edit this image within 5 minutes from request raised time.');
        }


        $images = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('requests', 'public');
                $images[] = $path;
            }
        }

        $data = [
            'title' => $request->title,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'attachments' => count($images) > 0 ? join(',', $images) : $item->attachments
        ];

        $item->update($data);

        $request_activity = RequestActivity::AddActivity($item->id, "Request updated by " . $request->user()->name . "to " . $item->title);
        $request_activity->short_description = $item->short_description;
        $request_activity->description = $item->description;
        $request_activity->attachments = $item->attachments;
        $request_activity->save();

        return returnRedirect('success', 'Request updated successfully');
    }

    public function delete(ModelsRequest $request, Request $req)
    {
        if ($request->created_at->lt(now()->subMinutes(5))) {
            return returnRedirect('error', 'You can only delete this image within 5 minutes from request raised time.');
        }

        RequestActivity::AddActivity($request->id, "Request delted by " . $req->user()->name . "to " . $request->title);

        $request->delete();

        return returnRedirect('success', 'Request deleted successfully');
    }

    public function getRequestDetails(Request $request, $id): Response
    {
        $data = ModelsRequest::with(['activity' => function ($q) {
            $q->with(['user' => function ($q) {
                $q->bootMeta(true)->with(['employee' => function ($q1) {
                    $q1->with('department');
                }]);
            }]);
        }, 'user' => function ($q) {
            $q->bootMeta(true)->with(['employee' => function ($q1) {
                $q1->with('department');
            }]);
        }, 'users' => function ($q) {
            $q->bootMeta(true)->with(['employee' => function ($q1) {
                $q1->with('department');
            }]);
        },])->find($id);

        return Inertia::render('Request/Details', [
            'request' => $data,
        ]);
    }


    public function addRequestData(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string|max:255',
            'description' => 'required|string',
            'images.*' => 'nullable|image|max:2048',
        ]);


        $images = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('requests', 'public');
                $image[] = $path;
            }
        }

        $data = [
            'title' => $request->title,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'user_id' => $request->user()->id,
            'attachments' => join(',', $images)
        ];

        $data = RequestActivity::create($data);

        return returnRedirect('success', 'Record created successfully');
    }

    public function updateRequestData(Request $request, ModelsRequest $item)
    {

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string|max:255',
            'description' => 'required|string',
            'images.*' => 'nullable|image|max:2048',
        ]);


        if ($item->created_at->lt(now()->subMinutes(5))) {
            return returnRedirect('error', 'You can only edit this image within 5 minutes from request raised time.');
        }


        $images = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('requests', 'public');
                $image[] = $path;
            }
        }

        $data = [
            'title' => $request->title,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'attachments' => count($images) > 0 ? join(',', $images) : $item->attachments
        ];

        $item->update($data);

        return returnRedirect('success', 'Record updated successfully');
    }

    public function deleteRequestData(ModelsRequest $request_activity,  Request $request)
    {
        if ($request_activity->created_at->lt(now()->subMinutes(5))) {
            return returnRedirect('error', 'You can only delete this image within 5 minutes from request_activity raised time.');
        }

        $request_activity->delete();

        return returnRedirect('success', 'Record deleted successfully');
    }


    public function addRequestDetails(Request $request)
    {
        $data = $request->validate([
            'request_id' => 'required',
            'title' => 'required|string|max:255',
            'short_description' => 'required|string|max:255',
            'description' => 'required|string',
            'images.*' => 'nullable|image|max:2048',
        ]);


        $images = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('requests', 'public');
                $images[] = $path;
            }
        }

        $request_activity = RequestActivity::AddActivity($request->request_id, $request->title);
        $request_activity->short_description = $request->short_description;
        $request_activity->description = $request->description;
        $request_activity->attachments = $request->attachments;
        $request_activity->save();

        return returnRedirect('success', 'Progress added successfully');
    }

    public function updateRequestDetails(Request $request, RequestActivity $item)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string|max:255',
            'description' => 'required|string',
            'images.*' => 'nullable|image|max:2048',
        ]);


        if ($item->created_at->lt(now()->subMinutes(5))) {
            return returnRedirect('error', 'You can only edit this item within 5 minutes from its raised time.');
        }


        $images = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('requests', 'public');
                $images[] = $path;
            }
        }

        $data = [
            'title' => $request->title,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'attachments' => count($images) > 0 ? join(',', $images) : $item->attachments
        ];

        $item->update($data);

        return returnRedirect('success', 'Progress updated successfully');
    }

    public function deleteRequestDetails(RequestActivity $request)
    {
        if ($request->created_at->lt(now()->subMinutes(5))) {
            return returnRedirect('error', 'You can only delete this record within 5 minutes from its raised time.');
        }

        $request->delete();

        return returnRedirect('success', 'Record deleted successfully');
    }

    public function statusRequestDetails(RequestActivity $request,  Request $req)
    {
        $request->publicly = $req->publicly;
        $request->status = $req->status;
        $request->save();

        return returnRedirect('success', 'Record status changed successfully');
    }


    public function getSiteRequests(Request $request): Response
    {
        $data = ModelsRequest::with(['user' => function ($q) {
            $q->bootMeta(true);
        },])->where('status', 'completed')->latest()->limit(12)->get();

        return Inertia::render('Request', [
            'data' => $data,
        ]);
    }

    public function getSiteRequestDetails(Request $request, $id): Response
    {
        $data = ModelsRequest::with(['activity' => function ($q) {
            $q->with(['user' => function ($q) {
                $q->bootMeta(true)->with(['employee' => function ($q1) {
                    $q1->with('department');
                }]);
            }]);
        }, 'user' => function ($q) {
            $q->bootMeta(true)->with(['employee' => function ($q1) {
                $q1->with('department');
            }]);
        }, 'users' => function ($q) {
            $q->bootMeta(true)->with(['employee' => function ($q1) {
                $q1->with('department');
            }]);
        },])->find($id);

        return Inertia::render('RequestDetails', [
            'request' => $data,
        ]);
    }
}


