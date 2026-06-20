<?php

namespace App\Http\Controllers\Admin;


use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Documentation;
use App\Models\DocumentationFile;
use App\Models\DocumentationImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;




class DocumentationController extends Controller
{

    public function index()
    {
        try {
            $documents = Documentation::with(['images', 'files'])->get();

            // Map documents to include images array
            $documents = $documents->map(function ($doc) {
                return [
                    'id' => $doc->id,
                    'title' => $doc->title,
                    'description' => $doc->description,
                    'images' => $doc->images->pluck('image')->toArray(),
                    'documents' => $doc->files->pluck('name')->toArray(),
                ];
            });

            return response()->json([
                'status' => true,
                'data' => $documents,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while fetching documents.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }



    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'images'        => 'nullable|array',
            'images.*'      => 'image|mimes:jpeg,png,jpg|max:2048',
            'documents'     => 'nullable|array',
            'documents.*'   => 'file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();

        try {
            $doc = Documentation::create([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    $path = $file->store('images/admin/documents', 'public');

                    DocumentationImage::create([
                        'documentation_id' => $doc->id,
                        'image' => $path,
                    ]);
                }
            }

            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $docFile) {

                    $docPath = $docFile->store('documents/documentation', 'public');

                    // Optionally: save document path in related table
                    DocumentationFile::create([
                        'documentation_id' => $doc->id,
                        'name' => $docPath,
                    ]);
                }
            }
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Document created successfully.',
                'data' => $doc->load('images'),
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while saving the document.',
                'error' => $th->getMessage(),
            ], 500);
        }
    }




    public function show($id)
    {
        try {
            // Eager load images relationship
            $document = Documentation::with(['images', 'files'])->findOrFail($id);

            return response()->json([
                'status' => true,
                'message' => 'Document retrieved successfully.',
                'data' => $document,

            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while retrieving the document.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    // public function edit($id)
    // {



    // }


    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'images.*' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'documents.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
        ]);
        DB::beginTransaction();
        try {
            $documentation = Documentation::findOrFail($id);

            // Update basic fields
            $documentation->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            // Handle new image uploads
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    $path = $file->store('images/admin/documents', 'public');

                    // Save in documentation_images table
                    DocumentationImage::create([
                        'documentation_id' => $documentation->id,
                        'image' => $path,
                    ]);
                }
            }


            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $docFile) {

                    $docPath = $docFile->store('documents/documentation', 'public');

                    // Optionally: save document path in related table
                    DocumentationFile::create([
                        'documentation_id' => $documentation->id,
                        'name' => $docPath,
                    ]);
                }
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Documentation updated successfully.',
                'data' => $documentation->load('images'),
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while updating documentation.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        $document = Documentation::with(['images', 'files'])->findOrFail($id);

        // Delete single cover image if any
        if ($document->image) {
            Storage::disk('public')->delete($document->image);
        }

        // Delete associated images
        foreach ($document->images as $img) {
            if ($img->image && Storage::disk('public')->exists($img->image)) {
                Storage::disk('public')->delete($img->image);
            }
            $img->delete();
        }

        // Delete associated files
        foreach ($document->files as $file) {
            if ($file->name && Storage::disk('public')->exists($file->name)) {
                Storage::disk('public')->delete($file->name);
            }
            $file->delete();
        }

        // Delete the documentation record
        $document->delete();

        return response()->json([
            'status' => true,
            'message' => 'Documentation and related files/images deleted successfully',
        ]);
    }

    public function singleImageDelete($id)
    {
        try {
            $file = DocumentationImage::find($id);

            if ($file) {
                if (Storage::disk('public')->exists($file->name)) {
                    Storage::disk('public')->delete($file->name);
                }

                $file->delete();

                return response()->json([
                    'status' => true,
                    'message' => 'Image deleted',
                ]);
            }

            return response()->json([
                'status' => false,
                'message' => 'Image not found',
            ], 404);
        } catch (\Throwable $e) {
            Log::error('Error deleting documentation image: ' . $e->getMessage(), [
                'exception' => $e,
                'user_id' => auth()->id() ?? null,
                'image_id' => $id,
            ]);

            return response()->json([
                'status' => false,
                'message' => 'An unexpected error occurred while deleting the image.',
            ], 500);
        }
    }

    public function singleDocumentDelete($id)
    {
        try {
            // Find the document file
            $file = DocumentationFile::find($id);

            if (!$file) {
                return response()->json(['status' => false, 'message' => 'File not found.'], 404);
            }

            // Delete the file from storage if it exists
            if (Storage::disk('public')->exists($file->name)) {
                Storage::disk('public')->delete($file->name);
            }

            // Delete the database record
            $file->delete();

            return response()->json(['status' => true, 'message' => 'Document deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('Error deleting documentation file: ' . $e->getMessage(), [
                'exception' => $e,
                'user_id' => auth()->id() ?? null,
                'file_id' => $id,
            ]);
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while deleting the document.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
