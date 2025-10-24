<?php

namespace App\Http\Controllers\backend;
use Illuminate\Support\Facades\File;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = Contact::select([
            'id',
            'name',
            'phone',
            'title',
            'content',
            'status',
        ])
           
            ->paginate(5);

        return view('backend.contact.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $contact = new Contact();
        $contact->user_id = Auth::id() ?? 1;
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->phone = $request->phone;
        $contact->title = $request->title;
        $contact->content = $request->content;
        $contact->status = 1;
        $contact->created_at = date('d-m-Y H:i:s');
        $contact->created_by = Auth::id() ?? 1;
        $contact->save();
        return redirect()->route('site.contact')->with('success', 'Đã gửi liên hệ thành công');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
        $contact = Contact::find($id);

        if ($contact) {
            $contactArray = $contact->toArray();
        } else {
            return redirect()->route('contact.index')->with('error', 'Liên hệ không tồn tại');
        }
        return view('backend.contact.show', compact('contactArray'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $contact = Contact::onlyTrashed()->find($id);
      

        if ($contact == null) {
            return redirect()->route('contact.trash')->with('error', 'Liên hệ không tồn tại');
        };

         $contact->forceDelete();

        return redirect()->route('contact.trash')->with('success', 'Đã xóa vĩnh viễn ');
    }

    public function status(string $id)
    {
        $contact = Contact::find($id);

        if (!$contact) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy liên hệ']);
            }
            return redirect()->route('contact.index')->with('error', 'Không tìm thấy liên hệ');
        }
        $contact->status = ($contact->status == 1) ? 0 : 1;
        $contact->updated_at = date('d-m-Y H:i:s');
        $contact->updated_by = Auth::id() ?? 1;
        $contact->save();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $contact->status,
                'message' => 'Cập nhật thành công'
            ]);
        }
        
        return redirect()->route('contact.index')->with('success', 'Đã cập nhật trạng thái');
    }

    public function delete(string $id)
    {
        $contact = Contact::find($id);
        if (!$contact) {
            return redirect()->route('contact.index')->with('error', 'Liên hệ không tòn tại');
        }

        $contact->delete();

        return redirect()->route('contact.index')->with('success', 'Đã chuyển vào thùng rác!');
    }


    public function trash()
    {
        $list = Contact::onlyTrashed()
        ->select([
            'id',
            'name',
            'phone',
            'title',
            'content',
            'status',
        ])
        ->paginate(5);

        return view('backend.contact.trash', compact('list'));
    }

    public function restore(string $id)
    {
        $contact = Contact::onlyTrashed()->find($id);

        if ($contact == null) {
            return redirect()->route('contact.trash')->with('error', 'Liên hệ không tồn tại');
        }

        $contact->status = 0;
        $contact->updated_at = date('d-m-Y H:i:s');
        $contact->updated_by = Auth::id() ?? 1;
        $contact->restore();
        $contact->save();

        return redirect()->route('contact.trash')->with('success', 'Đã khôi phục liên hệ');
    }
}
