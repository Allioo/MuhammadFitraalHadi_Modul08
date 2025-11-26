<?php

namespace App\Http\Controllers;

use App\Models\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log; 

class UploadController extends Controller
{
    /**
     * Display a listing of the resource. (Just returns the view)
     */
    public function index()
    {
        return view('dashboard');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png|max:50000', 
            ]);

            
            if ($request->hasFile('file')) {
                $file = $request->file('file');     
                $path = $file->store('uploads/' . auth()->id(), 'public');

                
                Upload::create([
                    'user_id' => auth()->id(),
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'filename' => $file->getClientOriginalName(),
                    'filepath' => $path, 
                ]);

                return redirect()->route('dashboard')->with('success', 'Berkas berhasil diunggah!');
            }

            
            return redirect()->route('dashboard')->with('error', 'Gagal mengunggah berkas: File tidak ditemukan.');

        } catch (ValidationException $e) {
            
            return back()->withErrors($e->errors())->withInput();

        } catch (\Exception $e) {
            
            Log::error("Upload Failed: " . $e->getMessage());
            return redirect()->route('dashboard')->with('error', 'Terjadi kesalahan sistem saat mengunggah berkas.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Upload $upload)
    {
        
        if (auth()->user()->isAdmin() || $upload->user_id === auth()->id()) {
            
            
            if (Storage::disk('public')->exists($upload->filepath)) {
                Storage::disk('public')->delete($upload->filepath);
            }

            
            $upload->delete();

            return redirect()->route('dashboard')->with('success', 'Berkas berhasil dihapus.');
        }

        
        return back()->with('error', 'Anda tidak memiliki izin untuk menghapus berkas ini.');
    }
}