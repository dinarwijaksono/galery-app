<?php

namespace App\Livewire\Item;

use App\Models\ItemFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class UploadFileForm extends Component
{
    use WithFileUploads;

    public $isHidden = true;

    public $file;
    public $fileName;

    public function getRules()
    {
        return [
            'file' => 'required|extensions:jpg,jpeg,png,img'
        ];
    }

    public function getListeners()
    {
        return [
            'do-set-hidden' => 'doSetHidden',
            'do-set-open' => 'doSetOpen'
        ];
    }

    public function doSetHidden()
    {
        $this->isHidden = true;
    }

    public function doSetOpen()
    {
        $this->isHidden = false;
    }

    public function doUpload()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $aliasName = Str::random(10) . '.' . $this->file->getClientOriginalExtension();
            $this->file->storePubliclyAs('file', $aliasName, env("FILE_STORAGE"));

            $originalName = $this->fileName == '' ? $this->file->getClientOriginalName()
                : $this->fileName . '.' . $this->file->getClientOriginalExtension();

            ItemFile::create([
                'user_id' => auth()->user()->id,
                'original_name' => $originalName,
                'alias_name' => $aliasName,
                'file_extension' => $this->file->getClientOriginalExtension(),
                'file_size' => $this->file->getSize() / 1024
            ]);

            DB::commit();

            $this->file = '';
            $this->fileName = '';

            self::doSetHidden();
        } catch (\Throwable $th) {
            DB::rollBack();

            Log::error('upload file failed', [
                'user_id' => auth()->user()->id,
                'original_file_name' => $this->file->getClientOriginalName(),
                'message' => $th->getMessage()
            ]);

            return back();
        }
    }

    public function render()
    {
        return view('livewire.item.upload-file-form');
    }
}
